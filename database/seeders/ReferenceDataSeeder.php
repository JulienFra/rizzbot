<?php

namespace Database\Seeders;

use App\Models\Skill;
use App\Models\Tier;
use Illuminate\Database\Seeder;

/**
 * Data the application needs to run, in every environment (production included).
 * Idempotent: safe to run on every deployment.
 */
class ReferenceDataSeeder extends Seeder
{
    public function run(): void
    {
        $tiers = [
            ['slug' => Tier::FREE, 'name' => 'Free', 'price_cents' => 0, 'daily_training_quota' => 1, 'daily_opener_quota' => 3],
            ['slug' => Tier::PREMIUM, 'name' => 'Premium', 'price_cents' => 499, 'daily_training_quota' => 5, 'daily_opener_quota' => 20],
        ];
        foreach ($tiers as $tier) {
            Tier::updateOrCreate(['slug' => $tier['slug']], $tier);
        }

        // Respect counts double: a disrespectful answer gets a low total, however funny (§6.4).
        $skills = [
            ['slug' => 'humour', 'name' => 'Humour', 'description' => 'Faire sourire sans forcer ni rabaisser.', 'weight' => 1],
            ['slug' => 'originalite', 'name' => 'Originalité', 'description' => 'Sortir du « salut ça va ».', 'weight' => 1],
            ['slug' => 'personnalisation', 'name' => 'Personnalisation', 'description' => 'Rebondir sur ce que la personne a écrit.', 'weight' => 1],
            ['slug' => 'confiance', 'name' => 'Confiance', 'description' => 'Être direct et assumé, sans arrogance.', 'weight' => 1],
            ['slug' => 'respect', 'name' => 'Respect', 'description' => 'Pas de pression, pas de remarque sur le physique, pas de negging.', 'weight' => 2],
        ];
        foreach ($skills as $skill) {
            Skill::updateOrCreate(['slug' => $skill['slug']], $skill);
        }

        $this->call(ScenarioSeeder::class);
    }
}
