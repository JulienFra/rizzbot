<?php

namespace App\Services\Ai;

use App\Enums\AiErrorType;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

/**
 * The only class that talks to the network. Server side only.
 */
class OpenRouterProvider implements AiProvider
{
    public function complete(AiRequest $request): AiResponse
    {
        $key = config('ai.api_key');
        $model = config('ai.model');

        if (blank($key) || blank($model)) {
            throw new AiException(AiErrorType::ProviderDown);
        }

        try {
            $response = Http::withToken($key)
                ->timeout(config('ai.timeout'))
                ->acceptJson()
                ->post(config('ai.url'), $this->body($model, $request));
        } catch (ConnectionException $e) {
            $timedOut = str_contains($e->getMessage(), 'cURL error 28') || str_contains($e->getMessage(), 'timed out');

            throw new AiException($timedOut ? AiErrorType::Timeout : AiErrorType::ProviderDown);
        }

        // OpenRouter can also report an error inside a 200 response.
        $status = $response->successful() ? (int) $response->json('error.code', 200) : $response->status();

        if ($status !== 200) {
            throw new AiException(match ($status) {
                402 => AiErrorType::CreditExhausted,
                408 => AiErrorType::Timeout,
                default => AiErrorType::ProviderDown,
            });
        }

        $promptTokens = (int) $response->json('usage.prompt_tokens', 0);
        $completionTokens = (int) $response->json('usage.completion_tokens', 0);

        return new AiResponse(
            content: (string) $response->json('choices.0.message.content', ''),
            model: (string) $response->json('model', $model),
            promptTokens: $promptTokens,
            completionTokens: $completionTokens,
            costUsd: (float) ($response->json('usage.cost') ?? $this->estimate($promptTokens, $completionTokens)),
        );
    }

    /** @return array<string, mixed> */
    private function body(string $model, AiRequest $request): array
    {
        return [
            'model' => $model,
            'messages' => [
                ['role' => 'system', 'content' => $request->system],
                ['role' => 'user', 'content' => $request->user],
            ],
            'response_format' => [
                'type' => 'json_schema',
                'json_schema' => ['name' => $request->schemaName, 'strict' => true, 'schema' => $request->schema],
            ],
            'temperature' => $request->temperature,
            'max_tokens' => $request->maxTokens,
            // No retention and no training on the data (legal page, issue #11).
            'provider' => ['data_collection' => 'deny', 'zdr' => true],
            'usage' => ['include' => true],
        ];
    }

    private function estimate(int $promptTokens, int $completionTokens): float
    {
        return ($promptTokens * config('ai.price_input_per_m') + $completionTokens * config('ai.price_output_per_m')) / 1_000_000;
    }
}
