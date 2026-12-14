<?php

namespace App\Services\Ai;

use App\Enums\AiErrorType;
use App\Models\AiCall;
use App\Models\Setting;
use App\Models\User;
use App\Services\QuotaService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

/**
 * The only door to the model. Applies quota, budget, simulation, retry and output
 * validation, and journals every attempt (O4), successful or not.
 */
class AiClient
{
    public function __construct(
        private readonly AiProvider $provider,
        private readonly QuotaService $quota,
    ) {}

    /**
     * @throws AiException
     * @throws QuotaExceededException
     */
    public function call(User $user, AiRequest $request): AiResult
    {
        // One call at a time per user and feature, so parallel requests cannot pass the quota.
        $lock = Cache::lock("ai:{$user->id}:{$request->feature->value}", config('ai.timeout') * 3);

        if (! $lock->get()) {
            throw QuotaExceededException::busy();
        }

        try {
            $this->quota->ensureAvailable($user, $request->feature);

            return $this->attempt($user, $request);
        } finally {
            $lock->release();
        }
    }

    private function attempt(User $user, AiRequest $request): AiResult
    {
        $triesLeft = 1 + config('ai.max_retries');

        while (true) {
            $startedAt = microtime(true);

            try {
                $response = $this->send($request);
                $data = $this->decode($request, $response);

                return new AiResult($data, $this->journal($user, $request, $startedAt, $response));
            } catch (AiException $e) {
                $this->journal($user, $request, $startedAt, $e->response, $e->type);

                // Only an unusable answer is worth a second try.
                if ($e->type !== AiErrorType::InvalidResponse || --$triesLeft === 0) {
                    throw $e;
                }
            }
        }
    }

    private function send(AiRequest $request): AiResponse
    {
        $this->ensureBudget();

        $simulated = AiErrorType::tryFrom((string) Setting::read(Setting::AI_SIMULATION));

        return match ($simulated) {
            null => $this->provider->complete($request),
            AiErrorType::InvalidResponse => new AiResponse(content: 'ceci n’est pas du JSON', model: 'simulation'),
            default => throw new AiException($simulated),
        };
    }

    private function ensureBudget(): void
    {
        $today = now(config('ai.timezone'))->startOfDay()->setTimezone(config('app.timezone'));

        if ((float) AiCall::where('created_at', '>=', $today)->sum('cost_usd') >= config('ai.daily_budget_usd')
            || (float) AiCall::sum('cost_usd') >= config('ai.total_budget_usd')) {
            throw new AiException(AiErrorType::CreditExhausted);
        }
    }

    /**
     * The answer of the model is untrusted: decode, then validate before use.
     *
     * @return array<string, mixed>
     */
    private function decode(AiRequest $request, AiResponse $response): array
    {
        $json = preg_replace('/^```(?:json)?\s*|\s*```$/', '', trim($response->content));
        $data = json_decode((string) $json, true);

        if (! is_array($data)) {
            throw new AiException(AiErrorType::InvalidResponse, $response);
        }

        $validator = Validator::make($data, $request->rules);

        if ($validator->fails()) {
            throw new AiException(AiErrorType::InvalidResponse, $response);
        }

        return $validator->validated();
    }

    /** Never stores the prompt nor the answer (issue #9). */
    private function journal(User $user, AiRequest $request, float $startedAt, ?AiResponse $response, ?AiErrorType $error = null): AiCall
    {
        return AiCall::create([
            'user_id' => $user->id,
            'feature' => $request->feature,
            'model' => mb_substr($response?->model ?? (string) (config('ai.model') ?: 'unknown'), 0, 100),
            'prompt_tokens' => $response?->promptTokens ?? 0,
            'completion_tokens' => $response?->completionTokens ?? 0,
            'cost_usd' => $response?->costUsd ?? 0,
            'duration_ms' => (int) round((microtime(true) - $startedAt) * 1000),
            'success' => $error === null,
            'error_type' => $error,
        ]);
    }
}
