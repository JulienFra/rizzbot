<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Used by registration, password update and password reset.
        // Max 72: bcrypt ignores everything after 72 bytes.
        Password::defaults(fn () => Password::min(8)->max(72));
    }
}
