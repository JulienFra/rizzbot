<?php

use App\Http\Controllers\Admin\AiCallController;
use App\Http\Controllers\Admin\AiSettingsController;
use App\Http\Controllers\Admin\CostController;
use App\Http\Controllers\Admin\ScenarioController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('costs', [CostController::class, 'index'])->name('costs');
    Route::get('calls', AiCallController::class)->name('calls');
    Route::get('settings', [AiSettingsController::class, 'edit'])->name('settings');
    Route::put('settings/simulation', [AiSettingsController::class, 'update'])->name('simulation');
    Route::post('settings/test', [AiSettingsController::class, 'test'])->middleware('throttle:ai')->name('test');

    Route::get('users', [UserController::class, 'index'])->name('users');
    Route::patch('users/{user}/tier', [UserController::class, 'updateTier'])->name('users.tier');

    Route::get('scenarios', [ScenarioController::class, 'index'])->name('scenarios');
    Route::post('scenarios', [ScenarioController::class, 'store'])->name('scenarios.store');
    Route::put('scenarios/{scenario}', [ScenarioController::class, 'update'])->name('scenarios.update');
    Route::delete('scenarios/{scenario}', [ScenarioController::class, 'destroy'])->name('scenarios.destroy');
});
