<?php

namespace App\Services\Training;

use App\Models\AttemptScore;
use App\Models\Skill;
use App\Models\TrainingAttempt;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Figures of F2, "Mon évolution". Everything is computed here from stored scores:
 * no call to the model.
 */
class ProgressStats
{
    public const DAYS = 30;

    private const WEEK = 7;

    /** Number of latest attempts whose average gives the level. */
    private const LEVEL_WINDOW = 10;

    /** @return array{attempts: int, streak: int, best: int|null, average: int|null, level: string|null} */
    public function summary(User $user): array
    {
        $latest = $user->trainingAttempts()->latest('id')->limit(self::LEVEL_WINDOW)->pluck('total_score');
        $average = $latest->isEmpty() ? null : (int) round($latest->avg());
        $best = $user->trainingAttempts()->max('total_score');

        return [
            'attempts' => $user->trainingAttempts()->count(),
            'streak' => $this->streak($user),
            'best' => $best === null ? null : (int) $best,
            'average' => $average,
            'level' => $average === null ? null : $this->level($average),
        ];
    }

    public function level(int $score): string
    {
        return match (true) {
            $score < 40 => 'Débutant',
            $score < 70 => 'Confirmé',
            default => 'Rizz Master',
        };
    }

    /** Consecutive days played, up to today, or yesterday when today is not played yet. */
    public function streak(User $user): int
    {
        $played = $user->trainingAttempts()->distinct()->pluck('played_on')
            ->mapWithKeys(fn ($day) => [CarbonImmutable::parse($day)->toDateString() => true]);
        $day = $this->today();

        if (! $played->has($day->toDateString())) {
            $day = $day->subDay();
        }

        for ($streak = 0; $played->has($day->toDateString()); $streak++) {
            $day = $day->subDay();
        }

        return $streak;
    }

    /**
     * One entry per skill: the daily averages of the last 30 days, and the average of the
     * last 7 days next to the 7 days before.
     *
     * @return Collection<int, array{name: string, points: list<array{day: string, score: float}>, week: float|null, previous: float|null}>
     */
    public function skills(User $user): Collection
    {
        $attempts = $user->trainingAttempts()
            ->where('played_on', '>=', $this->today()->subDays(self::DAYS - 1)->toDateString())
            ->with('scores')->orderBy('played_on')->get();
        $scores = $attempts->flatMap(fn (TrainingAttempt $a) => $a->scores->map(fn (AttemptScore $s) => [
            'skill' => $s->skill_id,
            'day' => $a->played_on->toDateString(),
            'score' => $s->score,
        ]))->groupBy('skill');

        $week = $this->today()->subDays(self::WEEK - 1)->toDateString();
        $previous = $this->today()->subDays(2 * self::WEEK - 1)->toDateString();

        return Skill::orderBy('id')->get()->map(function (Skill $skill) use ($scores, $week, $previous) {
            $rows = $scores->get($skill->id, collect());

            return [
                'name' => $skill->name,
                'points' => $rows->groupBy('day')->map(fn ($r, $day) => ['day' => $day, 'score' => round($r->avg('score'), 1)])->values()->all(),
                'week' => $this->average($rows->where('day', '>=', $week)),
                'previous' => $this->average($rows->where('day', '>=', $previous)->where('day', '<', $week)),
            ];
        });
    }

    /**
     * Average of each skill over the last 30 days, weakest first. The scenario picker leaves
     * out today, so that the Rizz du jour does not move during the day.
     *
     * @return array<int, float> by skill id
     */
    public function averages(User $user, bool $beforeToday = false): array
    {
        return AttemptScore::query()
            ->whereHas('attempt', fn ($q) => $q->where('user_id', $user->id)
                ->where('played_on', '>=', $this->today()->subDays(self::DAYS - 1)->toDateString())
                ->when($beforeToday, fn ($q) => $q->where('played_on', '<', $this->today()->toDateString())))
            ->groupBy('skill_id')
            ->orderByRaw('avg(score), skill_id')
            ->selectRaw('skill_id, avg(score) as average')
            ->toBase()->pluck('average', 'skill_id')
            ->map(fn ($average) => (float) $average)
            ->all();
    }

    public function weakestSkill(User $user): ?string
    {
        $id = array_key_first($this->averages($user));

        return $id === null ? null : Skill::find($id)?->name;
    }

    /** @param  Collection<int, array{score: int}>  $rows */
    private function average(Collection $rows): ?float
    {
        return $rows->isEmpty() ? null : round($rows->avg('score'), 1);
    }

    /** Attempts are dated in the time zone of the quotas. */
    private function today(): CarbonImmutable
    {
        return CarbonImmutable::now(config('ai.timezone'))->startOfDay();
    }
}
