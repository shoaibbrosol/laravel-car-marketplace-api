<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\v1\Years;

Route::middleware('auth:sanctum', 'api')->group(function () {
    Route::get('/', Years\IndexController::class)->name('index');
});
