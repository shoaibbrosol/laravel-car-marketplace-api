<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\v1\ActivityLog\GetActivityLogController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'api'])->group(function () {
    Route::post('/get', GetActivityLogController::class);
});