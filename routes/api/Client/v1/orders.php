<?php

declare(strict_types=1);

use App\Http\Controllers\Client\v1\Orders\CheckoutSummaryController;
use App\Http\Controllers\Client\v1\Orders\PlaceOrderController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'api'])->group(function (): void {
    Route::get('/summary', CheckoutSummaryController::class)->name('summary');
    Route::post('/', PlaceOrderController::class)->name('store');
});
