<?php

use App\Enums\AiErrorType;
use App\Enums\AiFeature;
use App\Models\AiCall;
use App\Models\User;

beforeEach(function () {
    $this->withoutVite();
    $this->admin = User::factory()->admin()->create();
});

it('is for administrators only', function () {
    $this->get('/admin/calls')->assertRedirect('/login');
    expect($this->actingAs(User::factory()->create())->get('/admin/calls')->status())->toBeIn([403, 404]);
});

it('lists each call, latest first, without any text', function () {
    $user = User::factory()->create(['name' => 'zoe_24']);
    AiCall::factory()->for($user)->create(['created_at' => now()->subHour()]);
    AiCall::factory()->for($user)->failed(AiErrorType::Timeout)->create(['model' => 'x/y', 'duration_ms' => 20000]);

    $this->actingAs($this->admin)->get('/admin/calls')->assertInertia(fn ($page) => $page
        ->component('admin/Calls')
        ->has('calls.data', 2)
        ->where('calls.data.0.user', 'zoe_24')
        ->where('calls.data.0.error', AiErrorType::Timeout->label())
        ->where('calls.data.0.fake', false)
        ->where('calls.data.1.error', null)
        ->where('calls.data.1.fake', true)
        ->missing('calls.data.0.prompt')
        ->missing('calls.data.0.answer'));
});

it('filters by person, feature and result', function (array $filter, int $expected) {
    $zoe = User::factory()->create();
    AiCall::factory()->for($zoe)->create();
    AiCall::factory()->for($zoe)->failed(AiErrorType::Timeout)->create(['feature' => AiFeature::Opener]);
    AiCall::factory()->failed(AiErrorType::ProviderDown)->create(['feature' => AiFeature::Opener]);
    if (isset($filter['user'])) {
        $filter['user'] = $zoe->id;
    }

    $this->actingAs($this->admin)->get('/admin/calls?'.http_build_query($filter))
        ->assertInertia(fn ($page) => $page->where('calls.total', $expected));
})->with([
    'no filter' => [[], 3],
    'person' => [['user' => true], 2],
    'feature' => [['feature' => 'opener'], 2],
    'success' => [['result' => 'success'], 1],
    'any failure' => [['result' => 'failed'], 2],
    'one failure' => [['result' => 'timeout'], 1],
    'combined' => [['user' => true, 'feature' => 'opener', 'result' => 'failed'], 1],
]);

it('refuses unknown filters', function (string $query, string $field) {
    $this->actingAs($this->admin)->get("/admin/calls?{$query}")->assertSessionHasErrors($field);
})->with([['user=999999', 'user'], ['feature=x', 'feature'], ['result=x', 'result'], ['result[]=x', 'result']]);

it('splits a long journal into pages and keeps the filters', function () {
    AiCall::factory()->count(30)->for($this->admin)->create();

    $this->actingAs($this->admin)->get('/admin/calls?feature=training&page=2')->assertInertia(fn ($page) => $page
        ->has('calls.data', 5)
        ->where('calls.prev_page_url', fn (string $url) => str_contains($url, 'feature=training')));
});
