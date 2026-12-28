<?php

namespace App\Services\Training;

use App\Enums\LookingFor;
use App\Models\AttemptScore;
use App\Models\Scenario;
use App\Models\User;

/**
 * Scenario of the day (F1.1): active, fitting who the user wants to talk to, not played
 * yet, on the weakest skill first. Same answer until the user plays, so that reloading
 * the page never changes the exercise.
 */
class ScenarioPicker
{
    public function for(User $user): ?Scenario
    {
        $lookingFor = $user->datingProfile()->first()?->looking_for ?? LookingFor::Everyone;
        $candidates = fn () => Scenario::active()->forLookingFor($lookingFor)->with('skillFocus')->orderBy('difficulty')->orderBy('id');

        $new = $candidates()->whereDoesntHave('attempts', fn ($q) => $q->where('user_id', $user->id))->get();

        if ($new->isEmpty()) {
            // Everything played: start again with the one played the longest ago.
            return $candidates()
                ->withMax(['attempts as last_attempt' => fn ($q) => $q->where('user_id', $user->id)], 'id')
                ->get()->sortBy('last_attempt')->first();
        }

        $rank = array_flip($this->skillsFromWeakest($user));

        return $new->sortBy(fn (Scenario $s) => $rank[$s->skill_focus_id] ?? PHP_INT_MAX)->first();
    }

    /** @return list<int> */
    private function skillsFromWeakest(User $user): array
    {
        return AttemptScore::query()
            ->whereHas('attempt', fn ($q) => $q->where('user_id', $user->id))
            ->groupBy('skill_id')
            ->orderByRaw('avg(score), skill_id')
            ->pluck('skill_id')
            ->all();
    }
}
