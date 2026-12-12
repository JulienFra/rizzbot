<?php

namespace Database\Factories;

use App\Enums\MatchGender;
use App\Models\Scenario;
use App\Models\Skill;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Scenario>
 */
class ScenarioFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'context' => fake()->paragraph(),
            'difficulty' => fake()->numberBetween(1, 3),
            'skill_focus_id' => Skill::factory(),
            'match_gender' => MatchGender::Any,
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}
