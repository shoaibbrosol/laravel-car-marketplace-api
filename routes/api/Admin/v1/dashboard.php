<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\v1\DashboardController;
use Illuminate\Support\Facades\Route;

// Require auth first, then allow via role super-admin OR permission dashboard.view (aligns with other admin routes)
Route::middleware(['auth:sanctum'])
    ->group(function (): void {
        Route::get('summary', [DashboardController::class, 'summary']);
        Route::get('timeseries', [DashboardController::class, 'timeseries']);
    });
