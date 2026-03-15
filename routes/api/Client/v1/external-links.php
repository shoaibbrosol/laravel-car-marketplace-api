<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Client\v1\ExternalLinks\IndexController;

Route::middleware('api')->group(function (): void {
    Route::get('/', IndexController::class);
});
