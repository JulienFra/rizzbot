<?php

use App\Models\AiCall;
use App\Models\MatchProfile;
use App\Models\Opener;
use Illuminate\Console\Scheduling\Schedule;

// Legal page promises: match profiles 30 days, AI call log 12 months (issues #9, #10).
it('sets a 30 day expiry on new match profiles', function () {
    $this->freezeSecond();

    $match = MatchProfile::factory()->create();

    expect($match->expires_at->equalTo(now()->addDays(30)))->toBeTrue();
});

it('prunes expired match profiles with their openers and keeps the others', function () {
    $expired = MatchProfile::factory()->expired()->has(Opener::factory()->count(3))->create();
    $fresh = MatchProfile::factory()->has(Opener::factory()->count(3))->create();

    $this->artisan('model:prune', ['--model' => [MatchProfile::class]])->assertSuccessful();

    expect(MatchProfile::pluck('id')->all())->toBe([$fresh->id])
        ->and(Opener::where('match_profile_id', $expired->id)->count())->toBe(0)
        ->and(Opener::count())->toBe(3);
});

it('prunes AI call logs older than 12 months', function () {
    AiCall::factory()->create(['created_at' => now()->subMonths(13)]);
    $recent = AiCall::factory()->create(['created_at' => now()->subMonths(11)]);

    $this->artisan('model:prune', ['--model' => [AiCall::class]])->assertSuccessful();

    expect(AiCall::pluck('id')->all())->toBe([$recent->id]);
});

it('schedules the pruning every day', function () {
    $events = collect(app(Schedule::class)->events());

    expect($events->contains(fn ($e) => str_contains($e->command, 'model:prune')))->toBeTrue();
});
