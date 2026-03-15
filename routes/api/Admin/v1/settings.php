<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\v1\Settings\GetSettingController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'api'])->group(function () {
    Route::get('/', GetSettingController::class);
});
