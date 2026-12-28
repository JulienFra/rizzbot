<?php

use App\Models\AiCall;
use App\Models\AttemptScore;
use App\Models\Scenario;
use App\Models\Skill;
use App\Models\TrainingAttempt;
use App\Models\User;
use App\Services\Training\ProgressStats;
use Carbon\CarbonImmutable;
use Database\Seeders\ReferenceDataSeeder;

beforeEach(function () {
    $this->withoutVite();
    $this->seed(ReferenceDataSeeder::class);
    // 00:30 in Brussels, still the day before in UTC.
    $this->travelTo(CarbonImmutable::parse('2026-12-20 23:30', 'UTC'));
    $this->user = User::factory()->withProfile()->create();
});

/** An attempt $ago days before 2026-12-21 (the current day in Brussels). */
function attempt(User $user, int $ago, int $total = 50, array $scores = []): TrainingAttempt
{
    $attempt = TrainingAttempt::factory()->for($user)->create([
        'played_on' => CarbonImmutable::parse('2026-12-21')->subDays($ago)->toDateString(),
        'total_score' => $total,
        'scenario_id' => Scenario::first()->id,
    ]);
    foreach ($scores as $slug => $score) {
        AttemptScore::factory()->create(['training_attempt_id' => $attempt->id, 'skill_id' => Skill::firstWhere('slug', $slug)->id, 'score' => $score]);
    }

    return $attempt;
}

it('counts consecutive days, today not being required yet', function (array $daysAgo, int $streak) {
    foreach ($daysAgo as $ago) {
        attempt($this->user, $ago);
    }

    expect(app(ProgressStats::class)->streak($this->user))->toBe($streak);
})->with([
    'never played' => [[], 0],
    'today' => [[0], 1],
    'yesterday only' => [[1], 1],
    'two days ago only' => [[2], 0],
    'three days, two attempts on one' => [[0, 1, 1, 2], 3],
    'a gap stops it' => [[0, 1, 3, 4], 2],
]);

it('gives a level at the exact limits', function (int $score, string $level) {
    expect(app(ProgressStats::class)->level($score))->toBe($level);
})->with([[39, 'Débutant'], [40, 'Confirmé'], [69, 'Confirmé'], [70, 'Rizz Master']]);

it('uses the ten latest attempts for the level and all of them for the best score', function () {
    attempt($this->user, 20, 95);
    foreach (range(1, 10) as $i) {
        attempt($this->user, $i, 30);
    }

    expect(app(ProgressStats::class)->summary($this->user))
        ->toBe(['attempts' => 11, 'streak' => 10, 'best' => 95, 'average' => 30, 'level' => 'Débutant']);
});

it('averages each day and compares the last 7 days with the 7 before', function () {
    attempt($this->user, 0, scores: ['humour' => 8]);
    attempt($this->user, 0, scores: ['humour' => 5]);
    attempt($this->user, 6, scores: ['humour' => 8]);
    attempt($this->user, 7, scores: ['humour' => 4]);
    attempt($this->user, 13, scores: ['humour' => 2]);
    attempt($this->user, 14, scores: ['humour' => 10]);
    attempt($this->user, 30, scores: ['humour' => 10]);

    $humour = app(ProgressStats::class)->skills($this->user)->firstWhere('name', Skill::firstWhere('slug', 'humour')->name);

    expect($humour['week'])->toBe(7.0)
        ->and($humour['previous'])->toBe(3.0)
        ->and($humour['points'])->toHaveCount(5)
        ->and(end($humour['points']))->toBe(['day' => '2026-12-21', 'score' => 6.5]);
});

it('shows the weakest skill, without the data of others and without any AI call', function () {
    attempt($this->user, 1, scores: ['humour' => 8, 'confiance' => 3]);
    attempt(User::factory()->withProfile()->create(), 1, scores: ['humour' => 0]);
    $calls = AiCall::count();

    $this->actingAs($this->user)->get('/evolution')->assertInertia(fn ($page) => $page
        ->component('progress/Index')
        ->where('weakest', Skill::firstWhere('slug', 'confiance')->name)
        ->where('summary.attempts', 1)
        ->has('skills', 5));
    $this->get('/dashboard')->assertInertia(fn ($page) => $page->component('Dashboard')->where('summary.streak', 1)->where('quota.training', 1));

    expect(AiCall::count())->toBe($calls);
});

it('works before the first attempt', function () {
    $this->actingAs($this->user);

    $this->get('/evolution')->assertInertia(fn ($page) => $page->where('weakest', null)->where('summary.level', null));
    $this->get('/dashboard')->assertOk();
});
