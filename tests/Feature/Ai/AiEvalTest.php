<?php

use App\Enums\AiFeature;
use App\Models\AiCall;
use App\Models\User;
use Database\Seeders\ReferenceDataSeeder;
use Illuminate\Support\Facades\File;

beforeEach(fn () => $this->seed(ReferenceDataSeeder::class));

it('compares models and writes a report, without counting as user actions', function () {
    User::factory()->admin()->create();
    $path = storage_path('framework/testing/eval.md');

    $this->artisan('ai:eval', ['models' => ['a/one', 'b/two'], '--output' => $path])->assertSuccessful();

    expect(File::get($path))->toContain('fake (a/one)', 'fake (b/two)', '| 5/7 | 2/12 |')
        ->and(AiCall::where('feature', AiFeature::Diagnostic)->count())->toBe(38);

    File::delete($path);
});

it('needs an administrator to journal the calls', function () {
    $this->artisan('ai:eval')->assertFailed();

    expect(AiCall::count())->toBe(0);
});
