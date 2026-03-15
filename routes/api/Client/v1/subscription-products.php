<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Client\v1\SubscriptionProducts;

Route::middleware('api')->group(function () {
    Route::get('/', SubscriptionProducts\IndexController::class)->name('index');
    Route::get('/{subscriptionProduct:slug}', SubscriptionProducts\ShowController::class)->name('show');
});
