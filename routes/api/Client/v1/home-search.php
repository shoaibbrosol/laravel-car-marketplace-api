<?php

declare(strict_types=1);

use App\Http\Controllers\Client\v1\HomeSearch\HomeSearchController;
use Illuminate\Support\Facades\Route;

Route::middleware('api')->group(function (): void {
    // GET /api/client/v1/home-search
    Route::get('/', HomeSearchController::class)->name('home-search');
});
