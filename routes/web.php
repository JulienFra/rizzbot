<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ShowcaseController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', [ShowcaseController::class, 'home'])->name('home');
Route::get('tarifs', [ShowcaseController::class, 'pricing'])->name('pricing');

// Legal page (O7): public, linked from every page. Data in config/legal.php.
Route::get('legal', function () {
    return Inertia::render('Legal', [
        'legal' => [
            'editors' => config('legal.editors'),
            'contactEmails' => config('legal.contact_emails'),
            'school' => config('legal.school'),
            'host' => config('legal.host'),
            'lastUpdate' => config('legal.last_update'),
            'aiModel' => config('ai.model'),
        ],
    ]);
})->name('legal');

Route::get('dashboard', DashboardController::class)->middleware(['auth', 'verified', 'onboarded'])->name('dashboard');

require __DIR__.'/admin.php';
require __DIR__.'/onboarding.php';
require __DIR__.'/openers.php';
require __DIR__.'/training.php';
require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
