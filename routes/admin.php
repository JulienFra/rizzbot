<?php

use App\Http\Controllers\Admin\AiSettingsController;
use App\Http\Controllers\Admin\CostController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('costs', [CostController::class, 'index'])->name('costs');
    Route::get('settings', [AiSettingsController::class, 'edit'])->name('settings');
    Route::put('settings/simulation', [AiSettingsController::class, 'update'])->name('simulation');
    Route::post('settings/test', [AiSettingsController::class, 'test'])->middleware('throttle:ai')->name('test');
});
