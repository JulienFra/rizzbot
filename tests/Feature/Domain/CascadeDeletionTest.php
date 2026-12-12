<?php

use App\Models\AiCall;
use App\Models\AttemptScore;
use App\Models\DatingProfile;
use App\Models\MatchProfile;
use App\Models\Opener;
use App\Models\TrainingAttempt;
use App\Models\User;
use Illuminate\Support\Facades\DB;

// Legal page promise: deleting an account deletes all its data (O7, issue #12).
it('deletes every row tied to a user when the account is deleted', function () {
    $user = User::factory()->withProfile()->create();
    $other = User::factory()->withProfile()->create();

    foreach ([$user, $other] as $owner) {
        $call = AiCall::factory()->for($owner)->create();
        $attempt = TrainingAttempt::factory()->for($owner)->create(['ai_call_id' => $call->id]);
        AttemptScore::factory()->for($attempt, 'attempt')->create();
        $match = MatchProfile::factory()->for($owner)->create();
        Opener::factory()->for($match)->create(['ai_call_id' => $call->id]);
        DB::table('sessions')->insert([
            'id' => 'session-'.$owner->id, 'user_id' => $owner->id, 'ip_address' => '203.0.113.9',
            'user_agent' => 'test', 'payload' => '', 'last_activity' => time(),
        ]);
    }

    $user->delete();

    expect(DatingProfile::where('user_id', $user->id)->count())->toBe(0)
        ->and(AiCall::where('user_id', $user->id)->count())->toBe(0)
        ->and(TrainingAttempt::where('user_id', $user->id)->count())->toBe(0)
        ->and(MatchProfile::where('user_id', $user->id)->count())->toBe(0)
        ->and(DB::table('sessions')->where('user_id', $user->id)->count())->toBe(0)
        // Only the other user's rows are left.
        ->and(AttemptScore::count())->toBe(1)
        ->and(Opener::count())->toBe(1)
        ->and(DatingProfile::count())->toBe(1)
        ->and(AiCall::count())->toBe(1);
});
