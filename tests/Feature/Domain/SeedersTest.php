<?php

use App\Enums\LookingFor;
use App\Models\AiCall;
use App\Models\MatchProfile;
use App\Models\Scenario;
use App\Models\Skill;
use App\Models\Tier;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoSeeder;
use Database\Seeders\ReferenceDataSeeder;
use Illuminate\Support\Facades\Hash;

it('seeds the reference data and the demo history', function () {
    $this->seed(DatabaseSeeder::class);

    $premium = User::firstWhere('email', DemoSeeder::ACCOUNTS['premium']);

    expect(Tier::count())->toBe(2)
        ->and(Skill::count())->toBe(5)
        ->and(Scenario::active()->count())->toBeGreaterThanOrEqual(20)
        ->and(User::count())->toBe(3)
        ->and(User::firstWhere('email', DemoSeeder::ACCOUNTS['admin'])->isAdmin())->toBeTrue()
        ->and($premium->tier->slug)->toBe(Tier::PREMIUM)
        ->and($premium->datingProfile)->not->toBeNull()
        ->and($premium->trainingAttempts()->count())->toBe(30)
        ->and($premium->trainingAttempts()->whereDate('played_on', today())->count())->toBe(0)
        ->and(MatchProfile::count())->toBeGreaterThan(0)
        ->and(AiCall::where('success', false)->count())->toBe(4)
        ->and(AiCall::where('created_at', '>=', now()->subDays(14))->count())->toBeGreaterThan(10);

    $premium->trainingAttempts()->with('scores')->get()->each(function ($attempt) {
        expect($attempt->scores)->toHaveCount(5)
            ->and($attempt->total_score)->toBeGreaterThanOrEqual(0)->toBeLessThanOrEqual(100);
    });
});

it('only gives scenarios that match the demo user preference', function () {
    $this->seed(DatabaseSeeder::class);

    $premium = User::firstWhere('email', DemoSeeder::ACCOUNTS['premium']); // looking for women
    $genders = $premium->trainingAttempts()->with('scenario')->get()->pluck('scenario.match_gender.value')->unique()->sort()->values()->all();

    expect($genders)->toBe(['any', 'woman']);
});

it('can run the reference data seeder twice', function () {
    $this->seed(ReferenceDataSeeder::class);
    $this->seed(ReferenceDataSeeder::class);

    expect(Tier::count())->toBe(2)->and(Skill::count())->toBe(5)->and(Scenario::count())->toBe(60);
});

it('does not create demo accounts in production without DEMO_PASSWORD', function () {
    $this->seed(ReferenceDataSeeder::class);
    app()['env'] = 'production';
    config(['app.demo_password' => null]);

    $this->artisan('db:seed', ['--class' => DemoSeeder::class, '--force' => true])->assertSuccessful();

    expect(User::count())->toBe(0);
});

it('uses DEMO_PASSWORD for the demo accounts when it is set', function () {
    $this->seed(ReferenceDataSeeder::class);
    app()['env'] = 'production';
    config(['app.demo_password' => 'a-demo-password']);

    $this->artisan('db:seed', ['--class' => DemoSeeder::class, '--force' => true])->assertSuccessful();

    $user = User::firstWhere('email', DemoSeeder::ACCOUNTS['free']);

    expect(Hash::check('a-demo-password', $user->password))->toBeTrue()
        ->and(Hash::check('password', $user->password))->toBeFalse();
});

it('has at least 7 exercises per skill for every preference', function (LookingFor $choice) {
    $this->seed(ReferenceDataSeeder::class);

    $counts = Scenario::active()->forLookingFor($choice)->get()->countBy('skill_focus_id');

    expect($counts)->toHaveCount(5)->and($counts->min())->toBeGreaterThanOrEqual(7);
})->with(LookingFor::cases());
