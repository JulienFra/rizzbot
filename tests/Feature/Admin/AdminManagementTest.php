<?php

use App\Models\Scenario;
use App\Models\Tier;
use App\Models\TrainingAttempt;
use App\Models\User;
use Database\Seeders\ReferenceDataSeeder;

beforeEach(function () {
    $this->withoutVite();
    $this->seed(ReferenceDataSeeder::class);
});

function scenarioInput(array $override = []): array
{
    return [
        'title' => 'Nouveau', 'context' => 'Un match te répond « haha ».', 'difficulty' => 2,
        'skill_focus_id' => Scenario::first()->skill_focus_id, 'match_gender' => 'any', 'is_active' => true, ...$override,
    ];
}

it('keeps users and scenarios for administrators only', function () {
    $user = User::factory()->create();
    $premium = Tier::firstWhere('slug', Tier::PREMIUM);
    $this->actingAs($user);

    $this->get('/admin/users')->assertNotFound();
    $this->patch("/admin/users/{$user->id}/tier", ['tier_id' => $premium->id])->assertNotFound();
    $this->get('/admin/scenarios')->assertNotFound();
    $this->post('/admin/scenarios', scenarioInput())->assertNotFound();

    expect($user->fresh()->tier_id)->not->toBe($premium->id);
});

it('lets the administrator change a tier', function () {
    $user = User::factory()->create();
    $premium = Tier::firstWhere('slug', Tier::PREMIUM);
    $this->actingAs(User::factory()->admin()->create());

    $this->get('/admin/users')->assertInertia(fn ($page) => $page->component('admin/Users')->has('users.data', 2));
    $this->patch("/admin/users/{$user->id}/tier", ['tier_id' => $premium->id])->assertSessionHasNoErrors();

    expect($user->fresh()->tier_id)->toBe($premium->id);
});

it('creates and edits a scenario, and validates it on the server', function () {
    $this->actingAs(User::factory()->admin()->create());

    $this->post('/admin/scenarios', scenarioInput())->assertSessionHasNoErrors();
    $scenario = Scenario::firstWhere('title', 'Nouveau');
    $this->put("/admin/scenarios/{$scenario->id}", scenarioInput(['is_active' => false]))->assertSessionHasNoErrors();
    expect($scenario->fresh()->is_active)->toBeFalse();

    $this->post('/admin/scenarios', scenarioInput(['difficulty' => 9, 'title' => ['x']]))->assertSessionHasErrors(['difficulty', 'title']);
});

it('deletes an unplayed scenario but keeps a played one', function () {
    $this->actingAs(User::factory()->admin()->create());
    $free = Scenario::first();
    $played = TrainingAttempt::factory()->create()->scenario;

    $this->delete("/admin/scenarios/{$free->id}")->assertSessionHasNoErrors();
    $this->delete("/admin/scenarios/{$played->id}")->assertSessionHasErrors('scenario');

    expect($free->fresh())->toBeNull()->and($played->fresh())->not->toBeNull();
});
