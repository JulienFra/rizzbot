<?php

namespace App\Providers;

use App\Services\Ai\AiProvider;
use App\Services\Ai\FakeAiProvider;
use App\Services\Ai\OpenRouterProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Anything else than 'openrouter' never reaches the network.
        $this->app->bind(AiProvider::class, fn ($app) => $app->make(
            config('ai.driver') === 'openrouter' ? OpenRouterProvider::class : FakeAiProvider::class
        ));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Used by registration, password update and password reset.
        // Max 72: bcrypt ignores everything after 72 bytes.
        Password::defaults(fn () => Password::min(8)->max(72));

        // Put 'throttle:ai' on every route that calls the model.
        RateLimiter::for('ai', fn (Request $request) => Limit::perMinute(config('ai.rate_per_minute'))->by($request->user()?->id ?: $request->ip()));
    }
}
