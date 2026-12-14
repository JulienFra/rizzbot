<?php

use App\Models\AiCall;
use App\Models\User;
use App\Services\Admin\Pricing;
use Database\Seeders\ReferenceDataSeeder;

beforeEach(function () {
    $this->withoutVite();
    $this->seed(ReferenceDataSeeder::class);
});

it('shows no figure before real calls of both features', function () {
    AiCall::factory()->create(['model' => 'x/y', 'feature' => 'opener', 'success' => true, 'cost_usd' => 0.001]);

    $rows = app(Pricing::class)->perTier();

    expect($rows)->toHaveCount(2)
        ->and($rows[1]['max_cost_eur'])->toBeNull()
        ->and($rows[1]['margin_eur'])->toBeNull();
});

it('applies the formula of the specification', function () {
    config(['ai.eur_per_usd' => 1.0]);
    AiCall::factory()->create(['model' => 'x/y', 'feature' => 'training', 'success' => true, 'cost_usd' => 0.001]);
    AiCall::factory()->create(['model' => 'x/y', 'feature' => 'opener', 'success' => true, 'cost_usd' => 0.002]);

    [$free, $premium] = app(Pricing::class)->perTier();

    // Free: 30 × (1 × 0.001 + 3 × 0.002). Premium: 30 × (5 × 0.001 + 20 × 0.002).
    expect($free['max_cost_eur'])->toEqualWithDelta(0.21, 0.0001)
        ->and($free['margin_eur'])->toBeNull()
        ->and($premium['max_cost_eur'])->toEqualWithDelta(1.35, 0.0001)
        ->and($premium['margin_eur'])->toEqualWithDelta(4.99 / 1.21 - 1.35 - 4.99 * 0.03, 0.0001);
});

it('is on the cost dashboard', function () {
    $this->actingAs(User::factory()->admin()->create())->get('/admin/costs')
        ->assertInertia(fn ($page) => $page->has('pricing', 2));
});
