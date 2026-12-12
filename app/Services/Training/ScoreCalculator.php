<?php

namespace App\Services\Training;

use App\Models\Skill;
use InvalidArgumentException;

/**
 * Total score of a training attempt: weighted mean of the skill scores (0-10) x 10,
 * so 0-100. Computed in code, never by the model (spec F1.4).
 */
class ScoreCalculator
{
    /**
     * @param  array<string, int>  $scores  skill slug => score (0-10)
     * @param  array<string, int>  $weights  skill slug => weight
     */
    public function total(array $scores, array $weights): int
    {
        $weighted = 0;
        $totalWeight = 0;

        foreach ($weights as $slug => $weight) {
            if (! array_key_exists($slug, $scores)) {
                throw new InvalidArgumentException("Missing score for skill [{$slug}].");
            }
            $score = max(0, min(10, $scores[$slug]));
            $weighted += $score * $weight;
            $totalWeight += $weight;
        }

        if ($totalWeight === 0) {
            throw new InvalidArgumentException('No skill weights given.');
        }

        return (int) round($weighted / $totalWeight * 10);
    }

    /**
     * Weights of the skills in the database, by slug.
     *
     * @return array<string, int>
     */
    public function weights(): array
    {
        return Skill::pluck('weight', 'slug')->map(fn ($w) => (int) $w)->all();
    }
}
