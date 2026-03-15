<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Client\v1\SubscriptionPlans;

Route::middleware('api')->group(function () {
    Route::get('/', SubscriptionPlans\IndexController::class)->name('index');
    Route::get('/{subscriptionPlan}', SubscriptionPlans\ShowController::class)->name('show');
});
