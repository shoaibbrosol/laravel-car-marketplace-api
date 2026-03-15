<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\v1\Newsletter\IndexController;

Route::middleware(['auth:sanctum','api'])->group(function () {
    Route::get('/', IndexController::class)->name('index');
});
