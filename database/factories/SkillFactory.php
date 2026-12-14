<?php

namespace Database\Factories;

use App\Models\Skill;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Skill>
 */
class SkillFactory extends Factory
{
    public function definition(): array
    {
        return [
            // The column holds 30 characters: PostgreSQL rejects longer values, SQLite does not.
            'slug' => fake()->unique()->bothify('skill-????####'),
            'name' => fake()->word(),
            'description' => fake()->sentence(),
            'weight' => 1,
        ];
    }
}
