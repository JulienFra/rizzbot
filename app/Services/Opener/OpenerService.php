<?php

namespace App\Services\Opener;

use App\Enums\OpenerTone;
use App\Models\MatchProfile;
use App\Models\User;
use App\Services\Ai\AiClient;
use Illuminate\Support\Facades\DB;

class OpenerService
{
    public function __construct(
        private readonly AiClient $ai,
        private readonly OpenerPrompt $prompt,
    ) {}

    /**
     * Saves the match and its openers only once the model has answered.
     * Null when the model refuses: nothing is stored (issue #15).
     *
     * @param  array<string, mixed>  $match
     */
    public function generate(User $user, array $match, ?OpenerTone $tone = null): ?MatchProfile
    {
        $result = $this->ai->call($user, $this->prompt->build($user->datingProfile, $match, $tone));

        if ($result->data['refused']) {
            return null;
        }

        return DB::transaction(function () use ($user, $match, $result) {
            $profile = $user->matchProfiles()->create([...$match, 'interests' => $match['interests'] ?? []]);

            foreach ($result->data['openers'] as $opener) {
                $profile->openers()->create([...$opener, 'ai_call_id' => $result->call->id]);
            }

            return $profile;
        });
    }
}
