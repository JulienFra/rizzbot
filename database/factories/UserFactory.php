<?php

namespace Database\Factories;

use App\Enums\Role;
use App\Models\DatingProfile;
use App\Models\Tier;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Valid username ("pseudo"): ASCII, no spaces, 3-20 chars, unique.
            'name' => fake()->unique()->bothify('user_########'),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'age_confirmed_at' => now(),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function admin(): static
    {
        return $this->state(fn () => ['role' => Role::Admin]);
    }

    public function premium(): static
    {
        return $this->state(fn () => [
            'tier_id' => Tier::firstWhere('slug', Tier::PREMIUM)?->id ?? Tier::factory()->premium(),
        ]);
    }

    /**
     * A user who finished the onboarding.
     */
    public function withProfile(array $attributes = []): static
    {
        return $this->has(DatingProfile::factory()->state($attributes));
    }
}
