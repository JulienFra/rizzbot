<?php

namespace App\Services\Training;

use App\Enums\LookingFor;
use App\Models\Scenario;
use App\Models\User;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * Scenario of the day (F1.1): active, fitting who the user wants to talk to, not played
 * yet, on the weakest skill first. It only changes once it is played or the next day: an
 * exercise of "S'améliorer" (Premium) never takes its place.
 */
class ScenarioPicker
{
    public function __construct(private readonly ProgressStats $stats) {}

    public function for(User $user): ?Scenario
    {
        $rank = array_flip(array_keys($this->stats->averages($user, beforeToday: true)));

        return $this->unplayed($user)->sortBy(fn (Scenario $s) => $rank[$s->skill_focus_id] ?? PHP_INT_MAX)->first()
            ?? $this->oldest($user);
    }

    /** An exercise on one skill, never the one of the day. */
    public function forSkill(User $user, string $skill): ?Scenario
    {
        $only = fn (Builder $q) => $q->whereRelation('skillFocus', 'slug', $skill)->whereKeyNot($this->for($user)?->id);

        return $this->unplayed($user, $only)->first() ?? $this->oldest($user, $only);
    }

    /** @return Collection<int, Scenario> */
    private function unplayed(User $user, ?Closure $only = null): Collection
    {
        return $this->candidates($user, $only)->whereDoesntHave('attempts', fn ($q) => $q->where('user_id', $user->id))->get();
    }

    /** Everything played: start again with the one played the longest ago. */
    private function oldest(User $user, ?Closure $only = null): ?Scenario
    {
        return $this->candidates($user, $only)
            ->withMax(['attempts as last_attempt' => fn ($q) => $q->where('user_id', $user->id)], 'id')
            ->get()->sortBy('last_attempt')->first();
    }

    /** @return Builder<Scenario> */
    private function candidates(User $user, ?Closure $only): Builder
    {
        $lookingFor = $user->datingProfile()->first()?->looking_for ?? LookingFor::Everyone;

        return Scenario::active()->forLookingFor($lookingFor)->with('skillFocus')
            ->when($only, $only)->orderBy('difficulty')->orderBy('id');
    }
}
