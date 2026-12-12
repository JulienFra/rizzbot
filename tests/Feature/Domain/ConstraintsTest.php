<?php

use App\Models\AttemptScore;
use App\Models\DatingProfile;
use App\Models\Scenario;
use App\Models\Skill;
use App\Models\Tier;
use App\Models\TrainingAttempt;
use App\Models\User;
use Illuminate\Database\QueryException;

it('refuses to delete a scenario that has attempts', function () {
    $attempt = TrainingAttempt::factory()->create();

    expect(fn () => $attempt->scenario->delete())->toThrow(QueryException::class);
});

it('lets a scenario without attempts be deleted', function () {
    $scenario = Scenario::factory()->create();

    $scenario->delete();

    expect(Scenario::count())->toBe(0);
});

it('stores one score per skill and attempt', function () {
    $attempt = TrainingAttempt::factory()->create();
    $skill = Skill::factory()->create();
    AttemptScore::factory()->for($attempt, 'attempt')->for($skill)->create();

    expect(fn () => AttemptScore::factory()->for($attempt, 'attempt')->for($skill)->create())
        ->toThrow(QueryException::class);
});

it('allows one dating profile per user', function () {
    $user = User::factory()->withProfile()->create();

    expect(fn () => DatingProfile::factory()->for($user)->create())->toThrow(QueryException::class);
});

it('refuses to delete a tier that still has users', function () {
    $tier = Tier::factory()->create();
    User::factory()->create(['tier_id' => $tier->id]);

    expect(fn () => $tier->delete())->toThrow(QueryException::class);
});

it('puts new accounts on the free tier and never mass assigns the role', function () {
    Tier::factory()->create();
    Tier::factory()->premium()->create();

    $user = User::create([
        'name' => 'new_user', 'email' => 'new@example.test', 'password' => 'password',
        'role' => 'admin', 'tier_id' => Tier::firstWhere('slug', Tier::PREMIUM)->id,
    ]);

    expect($user->fresh()->tier->slug)->toBe(Tier::FREE)
        ->and($user->fresh()->isAdmin())->toBeFalse();
});
