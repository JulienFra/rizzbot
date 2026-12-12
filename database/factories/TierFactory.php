<?php

namespace Database\Factories;

use App\Models\Tier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tier>
 */
class TierFactory extends Factory
{
    public function definition(): array
    {
        return [
            'slug' => Tier::FREE,
            'name' => 'Free',
            'price_cents' => 0,
            'daily_training_quota' => 1,
            'daily_opener_quota' => 3,
        ];
    }

    public function premium(): static
    {
        return $this->state(fn () => [
            'slug' => Tier::PREMIUM,
            'name' => 'Premium',
            'price_cents' => 499,
            'daily_training_quota' => 5,
            'daily_opener_quota' => 20,
        ]);
    }
}
