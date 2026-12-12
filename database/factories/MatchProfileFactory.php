<?php

namespace Database\Factories;

use App\Enums\Platform;
use App\Models\MatchProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MatchProfile>
 */
class MatchProfileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nickname' => fake()->firstName(),
            'platform' => fake()->randomElement(Platform::cases()),
            'bio' => fake()->sentence(15),
            'interests' => fake()->randomElements(['randonnée', 'jazz', 'pâtisserie', 'séries', 'yoga', 'photo', 'brunch'], 3),
            'prompts' => fake()->sentence(10),
        ];
    }

    public function expired(): static
    {
        return $this->state(fn () => ['expires_at' => now()->subDay()]);
    }
}
