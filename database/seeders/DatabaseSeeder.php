<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Reference data (tiers, skills, scenarios) then demo accounts and history.
     * In production, run only ReferenceDataSeeder, or DemoSeeder with DEMO_PASSWORD set.
     */
    public function run(): void
    {
        $this->call([
            ReferenceDataSeeder::class,
            DemoSeeder::class,
        ]);
    }
}
