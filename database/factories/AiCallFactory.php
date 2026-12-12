<?php

namespace Database\Factories;

use App\Enums\AiErrorType;
use App\Enums\AiFeature;
use App\Models\AiCall;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AiCall>
 */
class AiCallFactory extends Factory
{
    public function definition(): array
    {
        $prompt = fake()->numberBetween(600, 900);
        $completion = fake()->numberBetween(250, 400);

        return [
            'user_id' => User::factory(),
            'feature' => AiFeature::Training,
            'model' => 'fake/rizzbot-coach',
            'prompt_tokens' => $prompt,
            'completion_tokens' => $completion,
            // Order of magnitude of a cheap model: ~0.10 $ / 1M in, ~0.40 $ / 1M out.
            'cost_usd' => round($prompt * 0.10 / 1e6 + $completion * 0.40 / 1e6, 6),
            'duration_ms' => fake()->numberBetween(1200, 6000),
            'success' => true,
            'error_type' => null,
            'created_at' => now(),
        ];
    }

    public function failed(?AiErrorType $type = null): static
    {
        return $this->state(fn () => [
            'success' => false,
            'error_type' => $type ?? fake()->randomElement(AiErrorType::cases()),
            'completion_tokens' => 0,
            'cost_usd' => 0,
        ]);
    }
}
