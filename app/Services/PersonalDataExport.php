<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Everything stored about a user (GDPR art. 15 and 20, issue #16). The password hash and
 * the session tokens are secrets, not data to hand over: they are left out.
 */
class PersonalDataExport
{
    /** @return array<string, mixed> */
    public function for(User $user): array
    {
        return [
            'compte' => [
                ...$user->only(['name', 'email', 'created_at', 'age_confirmed_at']),
                'role' => $user->role->value,
                'palier' => $user->tier?->name,
            ],
            'profil' => $user->datingProfile()->first()?->makeHidden(['id', 'user_id']),
            'rizz_du_jour' => $user->trainingAttempts()->with(['scenario', 'scores.skill'])->orderBy('id')->get()->map(fn ($a) => [
                'jour' => $a->played_on->toDateString(),
                'situation' => $a->scenario->context,
                ...$a->only(['answer', 'total_score', 'strengths', 'improvements', 'improved_example']),
                'scores' => $a->scores->mapWithKeys(fn ($s) => [$s->skill->slug => $s->score]),
            ]),
            'matchs' => $user->matchProfiles()->with('openers')->orderBy('id')->get()->map(fn ($m) => [
                ...$m->only(['nickname', 'platform', 'bio', 'interests', 'prompts', 'created_at', 'expires_at']),
                'accroches' => $m->openers->map->only(['message', 'tone', 'angle', 'status']),
            ]),
            'appels_ia' => $user->aiCalls()->orderBy('id')->get()
                ->map->only(['feature', 'model', 'prompt_tokens', 'completion_tokens', 'cost_usd', 'duration_ms', 'success', 'error_type', 'created_at']),
            'sessions' => DB::table('sessions')->where('user_id', $user->id)->get(['ip_address', 'user_agent', 'last_activity']),
        ];
    }
}
