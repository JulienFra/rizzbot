<?php

namespace App\Services\Admin;

use App\Enums\AiFeature;
use App\Models\Tier;

/**
 * Worst monthly AI cost of each tier and resulting margin (§8), from the observed
 * average costs. Hosting is not included in the margin.
 */
class Pricing
{
    public function __construct(private readonly CostStats $costs) {}

    /** @return list<array{name: string, price_eur: float, max_cost_eur: float|null, margin_eur: float|null, margin_rate: int|null}> */
    public function perTier(): array
    {
        $averages = collect($this->costs->perAction())->pluck('average_usd', 'feature');
        $training = $averages[AiFeature::Training->value];
        $opener = $averages[AiFeature::Opener->value];

        return Tier::orderBy('price_cents')->get()->map(function (Tier $tier) use ($training, $opener) {
            $price = $tier->price_cents / 100;
            $cost = $training === null || $opener === null ? null : config('pricing.days_per_month')
                * ($tier->daily_training_quota * $training + $tier->daily_opener_quota * $opener)
                * config('ai.eur_per_usd');

            $net = $price / (1 + config('pricing.vat_rate'));
            $margin = $cost === null || $price <= 0 ? null : $net - $cost - $price * config('pricing.payment_fee_rate');

            return [
                'name' => $tier->name,
                'price_eur' => $price,
                'max_cost_eur' => $cost,
                'margin_eur' => $margin,
                'margin_rate' => $margin === null ? null : (int) round(100 * $margin / $net),
            ];
        })->all();
    }
}
