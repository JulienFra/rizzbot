<?php

use App\Models\AiCall;
use App\Models\AttemptScore;
use App\Models\Scenario;
use App\Models\Skill;
use App\Models\Tier;
use App\Models\TrainingAttempt;
use App\Models\User;
use App\Services\Training\ScenarioPicker;
use Database\Seeders\ReferenceDataSeeder;

beforeEach(function () {
    $this->withoutVite();
    $this->seed(ReferenceDataSeeder::class);
    $this->picker = app(ScenarioPicker::class);
    $this->premium = User::factory()->withProfile()->create(['tier_id' => Tier::firstWhere('slug', Tier::PREMIUM)->id]);
});

function improve(User $user, string $skill, array $override = [])
{
    return test()->actingAs($user)->from('/ameliorer')->post('/ameliorer', [
        'skill' => $skill,
        'scenario_id' => app(ScenarioPicker::class)->forSkill($user, $skill)?->id,
        'answer' => 'Tonkotsu sans hésiter. Et toi, tu juges aussi les gens à leur ramen ?',
        ...$override,
    ]);
}

it('trains the chosen skill without changing the Rizz du jour', function (string $skill) {
    $daily = $this->picker->for($this->premium)->id;

    $this->actingAs($this->premium)->get("/ameliorer?skill={$skill}")->assertInertia(fn ($page) => $page
        ->component('training/Improve')->where('chosenSkill', $skill)->has('skills', 5)
        ->where('scenario.id', $this->picker->forSkill($this->premium, $skill)->id));

    foreach (range(1, 3) as $i) {
        improve($this->premium, $skill)->assertSessionHasNoErrors();
    }

    $played = TrainingAttempt::with('scenario.skillFocus')->get();
    expect($played)->toHaveCount(3)
        ->and($played->pluck('scenario.skillFocus.slug')->unique()->all())->toBe([$skill])
        ->and($played->pluck('scenario_id'))->not->toContain($daily)
        ->and($this->picker->for($this->premium)->id)->toBe($daily);
    $this->get('/entrainement')->assertInertia(fn ($page) => $page->where('scenario.id', $daily)->where('remaining', 2));
})->with(Skill::SLUGS);

it('keeps the Rizz du jour even when the whole skill has been played', function () {
    $daily = $this->picker->for($this->premium);
    $skill = $daily->skillFocus->slug;
    Scenario::where('skill_focus_id', $daily->skill_focus_id)->whereKeyNot($daily->id)->get()
        ->each(fn (Scenario $s) => TrainingAttempt::factory()->for($this->premium)->create(['scenario_id' => $s->id]));

    expect($this->picker->forSkill($this->premium, $skill)->id)->not->toBe($daily->id)
        ->and($this->picker->for($this->premium)->id)->toBe($daily->id);
});

it('opens on the weakest skill and shows the averages', function () {
    $attempt = TrainingAttempt::factory()->for($this->premium)->create(['scenario_id' => Scenario::first()->id]);
    foreach (Skill::all() as $skill) {
        AttemptScore::factory()->create(['training_attempt_id' => $attempt->id, 'skill_id' => $skill->id, 'score' => $skill->slug === 'confiance' ? 3 : 8]);
    }

    foreach (['/ameliorer', '/ameliorer?skill=charme', '/ameliorer?skill[]=x'] as $url) {
        $this->actingAs($this->premium)->get($url)->assertInertia(fn ($page) => $page->where('chosenSkill', 'confiance')
            ->where('skills', fn ($skills) => (float) collect($skills)->firstWhere('slug', 'confiance')['average'] === 3.0));
    }
});

it('is closed to free users, page and form', function () {
    $free = User::factory()->withProfile()->create();

    $this->actingAs($free)->get('/ameliorer')->assertRedirect('/tarifs');
    improve($free, 'respect')->assertForbidden();
    $this->get('/entrainement')->assertInertia(fn ($page) => $page->where('premium', false));

    expect(AiCall::count())->toBe(0)->and(TrainingAttempt::count())->toBe(0);
});

it('refuses an unknown skill and an exercise of another skill', function () {
    improve($this->premium, 'respect', ['skill' => 'charme'])->assertSessionHasErrors('skill');
    improve($this->premium, 'respect', ['skill' => 'humour'])->assertSessionHasErrors('ai');

    expect(AiCall::count())->toBe(0);
});

it('shares the daily quota with the Rizz du jour', function () {
    $this->travelTo(now()->setTime(12, 0));
    foreach (range(1, 5) as $i) {
        improve($this->premium, 'humour')->assertSessionHasNoErrors();
    }
    // Past the limit per minute: only the daily quota is left to block.
    $this->travelTo(now()->addMinutes(2));
    improve($this->premium, 'humour')->assertSessionHasErrors('ai');

    expect(TrainingAttempt::count())->toBe(5);
});
