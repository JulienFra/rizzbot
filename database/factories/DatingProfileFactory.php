<?php

namespace Database\Factories;

use App\Enums\Goal;
use App\Enums\HumorStyle;
use App\Enums\LookingFor;
use App\Models\DatingProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DatingProfile>
 */
class DatingProfileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'display_name' => fake()->firstName(),
            'age' => fake()->numberBetween(18, 30),
            'looking_for' => LookingFor::Everyone,
            'looking_for_consent_at' => now(),
            'interests' => fake()->randomElements(['escalade', 'cuisine', 'cinéma', 'jeux vidéo', 'voyages', 'musique', 'lecture', 'running'], 4),
            'humor_style' => fake()->randomElement(HumorStyle::cases()),
            'bio' => fake()->sentence(12),
            'goal' => fake()->randomElement(Goal::cases()),
        ];
    }
}
