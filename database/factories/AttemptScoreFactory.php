<?php

namespace Database\Factories;

use App\Models\AttemptScore;
use App\Models\Skill;
use App\Models\TrainingAttempt;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AttemptScore>
 */
class AttemptScoreFactory extends Factory
{
    public function definition(): array
    {
        return [
            'training_attempt_id' => TrainingAttempt::factory(),
            'skill_id' => Skill::factory(),
            'score' => fake()->numberBetween(0, 10),
        ];
    }
}
