<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\v1\OrderItems\IndexController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'api'])->group(static function (): void {
    Route::get('/', IndexController::class)->name('index');
});
