<?php

namespace App\Services\Admin;

use App\Enums\AiFeature;
use App\Models\AiCall;
use App\Models\User;
use App\Services\Ai\FakeAiProvider;
use Illuminate\Support\Collection;

/**
 * Figures of the cost dashboard (O4), computed in SQL.
 * "Real" calls exclude the fake provider and the demo seeder: they cost nothing.
 */
class CostStats
{
    public const DAYS = 30;

    private const TOTALS = 'count(*) as calls, sum(prompt_tokens) as prompt_tokens, sum(completion_tokens) as completion_tokens, sum(cost_usd) as cost_usd, sum(case when success then 0 else 1 end) as failures';

    /** @return Collection<int, array<string, mixed>> One row per day, days without a call included. */
    public function perDay(): Collection
    {
        $from = today()->subDays(self::DAYS - 1);

        $rows = AiCall::query()
            ->where('created_at', '>=', $from)
            ->selectRaw('date(created_at) as day, '.self::TOTALS)
            ->groupByRaw('date(created_at)')
            ->toBase()->get()->keyBy('day');

        return collect(range(0, self::DAYS - 1))->map(function (int $i) use ($from, $rows) {
            $day = $from->copy()->addDays($i)->toDateString();

            return ['day' => $day, ...$this->figures($rows->get($day))];
        });
    }

    /** @return Collection<int, array<string, mixed>> */
    public function perUser(): Collection
    {
        $totals = AiCall::query()
            ->selectRaw('user_id, '.self::TOTALS)
            ->groupBy('user_id')
            ->toBase()->get()->keyBy('user_id');

        return User::with('tier')->whereKey($totals->keys()->filter())->get()
            ->map(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
                'tier' => $user->tier?->name,
                ...$this->figures($totals->get($user->id)),
            ])
            ->sortByDesc('cost_usd')->values();
    }

    /**
     * Real cost of one successful action, failed attempts included: the base of the pricing.
     *
     * @return list<array{feature: string, label: string, actions: int, average_usd: float|null}>
     */
    public function perAction(): array
    {
        return array_map(function (AiFeature $feature) {
            $actions = $this->real()->where('feature', $feature)->where('success', true)->count();
            $cost = (float) $this->real()->where('feature', $feature)->sum('cost_usd');

            return [
                'feature' => $feature->value,
                'label' => $feature->label(),
                'actions' => $actions,
                'average_usd' => $actions > 0 ? $cost / $actions : null,
            ];
        }, [AiFeature::Training, AiFeature::Opener]);
    }

    /** @return array{spent_usd: float, spent_eur: float, cap_eur: float} */
    public function credit(): array
    {
        $spent = (float) $this->real()->sum('cost_usd');

        return [
            'spent_usd' => $spent,
            'spent_eur' => $spent * config('ai.eur_per_usd'),
            'cap_eur' => config('ai.key_cap_eur'),
        ];
    }

    public function hasDemoData(): bool
    {
        return AiCall::where('model', FakeAiProvider::MODEL)->exists();
    }

    private function real()
    {
        return AiCall::query()->where('model', '!=', FakeAiProvider::MODEL);
    }

    /** @return array<string, int|float> */
    private function figures(?object $row): array
    {
        return [
            'calls' => (int) ($row->calls ?? 0),
            'prompt_tokens' => (int) ($row->prompt_tokens ?? 0),
            'completion_tokens' => (int) ($row->completion_tokens ?? 0),
            'cost_usd' => (float) ($row->cost_usd ?? 0),
            'failures' => (int) ($row->failures ?? 0),
        ];
    }
}
