<?php

use App\Models\AiCall;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\ReferenceDataSeeder;

beforeEach(function () {
    $this->withoutVite();
    $this->seed(ReferenceDataSeeder::class);
});

it('hides the admin pages from users and guests', function (string $url) {
    $this->get($url)->assertRedirect('/login');
    $this->actingAs(User::factory()->create())->get($url)->assertNotFound();
})->with(['/admin/costs', '/admin/settings']);

it('does not let a user change the simulation or call the test bench', function () {
    $this->actingAs(User::factory()->create());

    $this->put('/admin/settings/simulation', ['simulation' => 'timeout'])->assertNotFound();
    $this->post('/admin/settings/test', ['message' => 'Salut'])->assertNotFound();

    expect(Setting::read(Setting::AI_SIMULATION))->toBeNull()->and(AiCall::count())->toBe(0);
});

it('shows the totals, without counting demo calls as money spent', function () {
    $admin = User::factory()->admin()->create();
    AiCall::factory()->create(['user_id' => $admin->id, 'cost_usd' => 0.5]);
    AiCall::factory()->create(['user_id' => $admin->id, 'model' => 'vendor/model', 'cost_usd' => 0.002]);

    $this->actingAs($admin)->get('/admin/costs')->assertOk()->assertInertia(fn ($page) => $page
        ->component('admin/Costs')
        ->has('days', 30)
        ->where('days.29.calls', 2)
        ->where('users.0.calls', 2)
        ->where('actions.0.average_usd', 0.002)
        ->where('credit.spent_usd', 0.002)
        ->where('hasDemoData', true));
});

it('answers on the test bench and journals the call', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->from('/admin/settings')
        ->post('/admin/settings/test', ['message' => 'Salut'])
        ->assertSessionHas('ai_reply', 'Le coach est prêt.');

    expect(AiCall::count())->toBe(1);
});

it('shows a clear message and keeps the input when a failure is simulated', function () {
    $this->actingAs(User::factory()->admin()->create());
    $this->put('/admin/settings/simulation', ['simulation' => 'provider_down'])->assertSessionHasNoErrors();

    $this->from('/admin/settings')
        ->post('/admin/settings/test', ['message' => 'Salut'])
        ->assertRedirect('/admin/settings')
        ->assertSessionHasErrors(['ai' => 'Le service IA est momentanément indisponible.'])
        ->assertSessionHasInput('message', 'Salut');
});

it('refuses an unknown simulation', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->put('/admin/settings/simulation', ['simulation' => ['x']])
        ->assertSessionHasErrors('simulation');
});

it('limits AI requests per minute', function () {
    $this->actingAs(User::factory()->admin()->create());
    foreach (range(1, 5) as $i) {
        $this->post('/admin/settings/test', ['message' => 'Salut']);
    }

    $this->post('/admin/settings/test', ['message' => 'Salut'])->assertTooManyRequests();
});
