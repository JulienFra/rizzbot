<?php

use App\Enums\AiErrorType;
use App\Enums\AiFeature;
use App\Models\AiCall;
use App\Models\Setting;
use App\Models\User;
use App\Services\Ai\AiClient;
use App\Services\Ai\AiException;
use App\Services\Ai\AiProvider;
use App\Services\Ai\AiRequest;
use App\Services\Ai\AiResponse;
use App\Services\Ai\OpenRouterProvider;
use App\Services\Ai\QuotaExceededException;
use Database\Seeders\ReferenceDataSeeder;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

beforeEach(fn () => $this->seed(ReferenceDataSeeder::class));

function aiRequest(AiFeature $feature = AiFeature::Training): AiRequest
{
    return new AiRequest($feature, 'system', 'user', 'answer', ['type' => 'object'], [
        'scores' => ['required', 'array'],
        'scores.humour' => ['required', 'integer', 'between:0,10'],
    ]);
}

function aiFailure(User $user): AiErrorType
{
    try {
        app(AiClient::class)->call($user, aiRequest());
    } catch (AiException $e) {
        return $e->type;
    }

    throw new RuntimeException('No AI failure.');
}

function useOpenRouter(): void
{
    config(['ai.driver' => 'openrouter', 'ai.api_key' => 'test-key', 'ai.model' => 'vendor/model']);
}

it('returns the validated answer and journals the call', function () {
    $result = app(AiClient::class)->call(User::factory()->create(), aiRequest());

    expect($result->data['scores']['humour'])->toBe(7)
        ->and($result->call->success)->toBeTrue()
        ->and($result->call->prompt_tokens)->toBe(700)
        ->and(AiCall::count())->toBe(1);
});

it('blocks a free user on the second training of the day', function () {
    $user = User::factory()->create();
    app(AiClient::class)->call($user, aiRequest());

    app(AiClient::class)->call($user, aiRequest());
})->throws(QuotaExceededException::class);

it('blocks a premium user on the sixth training of the day', function () {
    $user = User::factory()->premium()->create();
    foreach (range(1, 5) as $i) {
        app(AiClient::class)->call($user, aiRequest());
    }

    expect(fn () => app(AiClient::class)->call($user, aiRequest()))->toThrow(QuotaExceededException::class);
});

it('journals each simulated failure without consuming the quota', function (AiErrorType $type) {
    $user = User::factory()->create();
    Setting::write(Setting::AI_SIMULATION, $type->value);

    expect(aiFailure($user))->toBe($type)
        ->and(AiCall::where('success', false)->where('error_type', $type)->exists())->toBeTrue();

    Setting::write(Setting::AI_SIMULATION, 'none');
    app(AiClient::class)->call($user, aiRequest());

    expect(AiCall::where('success', true)->count())->toBe(1);
})->with(AiErrorType::cases());

it('retries an unusable answer once, keeping its cost', function () {
    app()->bind(AiProvider::class, fn () => new class implements AiProvider
    {
        public function complete(AiRequest $request): AiResponse
        {
            return new AiResponse(content: '{"scores":{"humour":99}}', model: 'x/y', costUsd: 0.001);
        }
    });

    expect(aiFailure(User::factory()->create()))->toBe(AiErrorType::InvalidResponse)
        ->and(AiCall::count())->toBe(2)
        ->and((float) AiCall::sum('cost_usd'))->toBe(0.002);
});

it('stops before calling when a budget is spent', function (string $budget) {
    config([$budget => 0.01]);
    AiCall::factory()->create(['cost_usd' => 0.02]);

    expect(aiFailure(User::factory()->create()))->toBe(AiErrorType::CreditExhausted);
})->with(['ai.daily_budget_usd', 'ai.total_budget_usd']);

it('sends a private, structured request to OpenRouter and reads the real cost', function () {
    useOpenRouter();
    Http::fake(['openrouter.ai/*' => Http::response([
        'model' => 'vendor/model',
        'choices' => [['message' => ['content' => '{"scores":{"humour":4}}']]],
        'usage' => ['prompt_tokens' => 10, 'completion_tokens' => 5, 'cost' => 0.000123],
    ])]);

    $result = app(AiClient::class)->call(User::factory()->create(), aiRequest());

    expect((float) $result->call->cost_usd)->toBe(0.000123);
    Http::assertSent(fn ($request) => $request['provider'] === ['data_collection' => 'deny', 'zdr' => true]
        && $request['response_format']['type'] === 'json_schema'
        && app(AiProvider::class) instanceof OpenRouterProvider);
});

it('maps provider errors to typed failures', function (int $status, AiErrorType $type) {
    useOpenRouter();
    Http::fake(['openrouter.ai/*' => Http::response([], $status)]);

    expect(aiFailure(User::factory()->create()))->toBe($type);
})->with([
    [402, AiErrorType::CreditExhausted],
    [500, AiErrorType::ProviderDown],
    [503, AiErrorType::ProviderDown],
    [408, AiErrorType::Timeout],
]);

it('maps a connection timeout', function () {
    useOpenRouter();
    Http::fake(fn () => throw new ConnectionException('cURL error 28: Operation timed out'));

    expect(aiFailure(User::factory()->create()))->toBe(AiErrorType::Timeout);
});
