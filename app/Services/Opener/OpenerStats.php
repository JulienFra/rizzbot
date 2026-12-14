<?php

namespace App\Services\Opener;

use App\Enums\OpenerStatus;
use App\Enums\OpenerTone;
use App\Enums\Platform;
use App\Models\Opener;
use App\Models\User;

/**
 * Reply rate of the user's sent openers, computed in SQL, without any AI call.
 */
class OpenerStats
{
    /** @return list<array{label: string, sent: int, replied: int, rate: int|null}> */
    public function byTone(User $user): array
    {
        return $this->grouped($user, 'openers.tone', OpenerTone::cases());
    }

    /** @return list<array{label: string, sent: int, replied: int, rate: int|null}> */
    public function byPlatform(User $user): array
    {
        return $this->grouped($user, 'match_profiles.platform', Platform::cases());
    }

    /**
     * @param  list<OpenerTone|Platform>  $cases
     * @return list<array{label: string, sent: int, replied: int, rate: int|null}>
     */
    private function grouped(User $user, string $column, array $cases): array
    {
        $rows = Opener::query()
            ->join('match_profiles', 'match_profiles.id', '=', 'openers.match_profile_id')
            ->where('match_profiles.user_id', $user->id)
            ->where('openers.status', '!=', OpenerStatus::Proposed->value)
            ->selectRaw("{$column} as bucket, count(*) as sent, sum(case when openers.status = ? then 1 else 0 end) as replied", [OpenerStatus::Replied->value])
            ->groupBy($column)
            ->toBase()->get()->keyBy('bucket');

        return array_map(function (OpenerTone|Platform $case) use ($rows) {
            $sent = (int) ($rows->get($case->value)->sent ?? 0);
            $replied = (int) ($rows->get($case->value)->replied ?? 0);

            return [
                'label' => $case->label(),
                'sent' => $sent,
                'replied' => $replied,
                'rate' => $sent > 0 ? (int) round(100 * $replied / $sent) : null,
            ];
        }, $cases);
    }
}
