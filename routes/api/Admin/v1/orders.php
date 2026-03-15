<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\v1\Orders\IndexController;
use App\Http\Controllers\Admin\v1\Orders\ShowController;
use App\Http\Controllers\Admin\v1\Orders\UpdatePaymentStatusController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'api'])->group(function (): void {
    Route::get('/', IndexController::class)->name('index');
    Route::get('/{order}', ShowController::class)->name('show');
    Route::post('/payment/update-payment', UpdatePaymentStatusController::class)->name('payment.update');
});
