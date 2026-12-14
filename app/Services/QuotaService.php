<?php

namespace App\Services;

use App\Enums\AiFeature;
use App\Models\User;
use App\Services\Ai\QuotaExceededException;

/**
 * Daily quota of the user's tier. Only successful calls count.
 */
class QuotaService
{
    /** Null means no quota (admin diagnostic). */
    public function limit(User $user, AiFeature $feature): ?int
    {
        return match ($feature) {
            AiFeature::Training => (int) $user->tier?->daily_training_quota,
            AiFeature::Opener => (int) $user->tier?->daily_opener_quota,
            AiFeature::Diagnostic => null,
        };
    }

    public function used(User $user, AiFeature $feature): int
    {
        $today = now(config('ai.timezone'))->startOfDay()->setTimezone(config('app.timezone'));

        return $user->aiCalls()
            ->where('feature', $feature)
            ->where('success', true)
            ->where('created_at', '>=', $today)
            ->count();
    }

    public function remaining(User $user, AiFeature $feature): ?int
    {
        $limit = $this->limit($user, $feature);

        return $limit === null ? null : max(0, $limit - $this->used($user, $feature));
    }

    /** @throws QuotaExceededException */
    public function ensureAvailable(User $user, AiFeature $feature): void
    {
        if ($this->remaining($user, $feature) === 0) {
            throw QuotaExceededException::daily();
        }
    }
}
