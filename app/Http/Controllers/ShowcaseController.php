<?php

namespace App\Http\Controllers;

use App\Models\Tier;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Public pages (O6). Nothing is sold: Premium is given by an administrator.
 */
class ShowcaseController extends Controller
{
    public function home(): Response
    {
        return Inertia::render('Welcome', ['tiers' => $this->tiers()]);
    }

    public function pricing(): Response
    {
        return Inertia::render('Pricing', ['tiers' => $this->tiers()]);
    }

    /** @return list<array{slug: string, name: string, price: float, training: int, opener: int}> */
    private function tiers(): array
    {
        return Tier::orderBy('price_cents')->get()->map(fn (Tier $tier) => [
            'slug' => $tier->slug,
            'name' => $tier->name,
            'price' => $tier->price_cents / 100,
            'training' => $tier->daily_training_quota,
            'opener' => $tier->daily_opener_quota,
        ])->all();
    }
}
