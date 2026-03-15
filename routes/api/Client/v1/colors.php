<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Client\v1\Colors\IndexController;

Route::middleware('api')->group(function () {
    Route::get('/', IndexController::class)->name('index');
});
