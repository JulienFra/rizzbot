<?php

use App\Models\Tier;
use Database\Seeders\ReferenceDataSeeder;

beforeEach(fn () => $this->withoutVite());

it('shows the real tiers on the landing and pricing pages, to everyone', function (string $url, string $component) {
    $this->seed(ReferenceDataSeeder::class);
    Tier::where('slug', Tier::PREMIUM)->update(['price_cents' => 599, 'daily_training_quota' => 7]);

    $this->get($url)->assertOk()->assertInertia(fn ($page) => $page
        ->component($component)
        ->has('tiers', 2)
        ->where('tiers.0.price', 0)
        ->where('tiers.1.price', 5.99)
        ->where('tiers.1.training', 7));
})->with([['/', 'Welcome'], ['/tarifs', 'Pricing']]);

// Issue #14: nothing is sold, and the page says so.
it('says that nothing can be paid', function () {
    $source = file_get_contents(resource_path('js/components/PricingTable.vue'));

    expect($source)->toContain('Démo, aucun paiement')->toContain('Contacte l\'administrateur (démo)')
        ->not->toMatch('/acheter|payer maintenant|carte bancaire/i');
});
