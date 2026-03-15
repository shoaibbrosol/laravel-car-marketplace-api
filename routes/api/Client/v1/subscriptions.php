<?php

declare(strict_types=1);

use App\Http\Controllers\Client\v1\Subscriptions;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'api'])->group(function (): void {
    Route::get('/', Subscriptions\IndexController::class)->name('index');
    Route::get('/{subscription}', Subscriptions\ShowController::class)->name('show');
    Route::post('/purchase', Subscriptions\PurchaseController::class)->name('purchase');
    Route::post('/consume', Subscriptions\ConsumeController::class)->name('consume');
});
