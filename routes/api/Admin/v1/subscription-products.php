<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\v1\SubscriptionProducts;

Route::middleware('auth:sanctum', 'api')->group(function () {
    Route::post('/', SubscriptionProducts\StoreController::class)->name('store');
    Route::get('/', SubscriptionProducts\IndexController::class)->name('index');
    Route::get('/{subscriptionProduct}', SubscriptionProducts\ShowController::class)->name('show');
    Route::put('/{subscriptionProduct}', SubscriptionProducts\UpdateController::class)->name('update');
    Route::patch('/{subscriptionProduct}/toggle-status', SubscriptionProducts\ToggleStatusController::class)->name('toggle-status');
    Route::delete('/{subscriptionProduct}', SubscriptionProducts\DeleteController::class)->name('delete');
});
