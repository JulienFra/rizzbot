<?php

use App\Http\Controllers\ProgressController;
use App\Http\Controllers\TrainingController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'onboarded'])->prefix('entrainement')->name('training.')->group(function () {
    Route::get('/', [TrainingController::class, 'index'])->name('index');
    Route::post('/', [TrainingController::class, 'store'])->middleware('throttle:ai')->name('store');
    Route::get('{attempt}', [TrainingController::class, 'show'])->whereNumber('attempt')->name('show');
});

Route::get('evolution', ProgressController::class)->middleware(['auth', 'onboarded'])->name('progress');
