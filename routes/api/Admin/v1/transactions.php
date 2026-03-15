<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\v1\Transactions\Payments\IndexController as PaymentsIndexController;
use App\Http\Controllers\Admin\v1\Transactions\Payments\ShowController as PaymentsShowController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'api'])->group(static function (): void {
    Route::prefix('payments')->as('payments:')->group(static function (): void {
        Route::get('/', PaymentsIndexController::class)->name('index');
        Route::get('/{payment}', PaymentsShowController::class)->name('show');
    });
});
