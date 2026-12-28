<?php

use App\Http\Controllers\OpenerController;
use App\Http\Controllers\OpenerStatsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'onboarded'])->prefix('openers')->name('openers.')->group(function () {
    Route::get('/', [OpenerController::class, 'index'])->name('index');
    Route::post('/', [OpenerController::class, 'store'])->middleware('throttle:ai')->name('store');
    Route::get('stats', OpenerStatsController::class)->name('stats');
    Route::get('{matchProfile}', [OpenerController::class, 'show'])->whereNumber('matchProfile')->name('show');
    Route::delete('{matchProfile}', [OpenerController::class, 'destroy'])->whereNumber('matchProfile')->name('destroy');
    Route::patch('message/{opener}', [OpenerController::class, 'update'])->whereNumber('opener')->name('update');
});
