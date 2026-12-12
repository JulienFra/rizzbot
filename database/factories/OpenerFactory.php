<?php

namespace Database\Factories;

use App\Enums\OpenerStatus;
use App\Enums\OpenerTone;
use App\Models\MatchProfile;
use App\Models\Opener;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Opener>
 */
class OpenerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'match_profile_id' => MatchProfile::factory(),
            'message' => fake()->sentence(12),
            'tone' => fake()->randomElement(OpenerTone::cases()),
            'angle' => fake()->sentence(4),
            'status' => OpenerStatus::Proposed,
            'ai_call_id' => null,
        ];
    }
}
