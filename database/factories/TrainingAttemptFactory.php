<?php

namespace Database\Factories;

use App\Models\Scenario;
use App\Models\TrainingAttempt;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TrainingAttempt>
 */
class TrainingAttemptFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'scenario_id' => Scenario::factory(),
            'answer' => fake()->sentence(15),
            'total_score' => fake()->numberBetween(20, 95),
            'strengths' => [fake()->sentence(6)],
            'improvements' => [fake()->sentence(6)],
            'improved_example' => fake()->sentence(12),
            'ai_call_id' => null,
            'played_on' => today(),
        ];
    }
}
