<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Mobile\v1\Banners\IndexController;

Route::middleware('api')->group(function () {
    Route::get('/', IndexController::class);
});
