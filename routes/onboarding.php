<?php

use App\Http\Controllers\OnboardingController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('onboarding')->name('onboarding.')->group(function () {
    Route::get('/', [OnboardingController::class, 'edit'])->name('edit');
    Route::put('/', [OnboardingController::class, 'update'])->name('update');
});
