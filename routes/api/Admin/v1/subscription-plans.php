<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\v1\SubscriptionPlans;

Route::middleware('auth:sanctum', 'api')->group(function () {
    Route::post('/', SubscriptionPlans\StoreController::class)->name('store');
    Route::get('/', SubscriptionPlans\IndexController::class)->name('index');
    Route::get('/{subscriptionPlan}', SubscriptionPlans\ShowController::class)->name('show');
    Route::put('/{subscriptionPlan}', SubscriptionPlans\UpdateController::class)->name('update');
    Route::post('/{subscriptionPlan}/toggle-status', SubscriptionPlans\ToggleStatusController::class)->name('toggle-status-post');
    Route::patch('/{subscriptionPlan}/toggle-status', SubscriptionPlans\ToggleStatusController::class)->name('toggle-status');
    Route::delete('/{subscriptionPlan}', SubscriptionPlans\DeleteController::class)->name('delete');
});
