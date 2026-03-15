<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\v1\ExternalLinks;

Route::middleware('auth:sanctum', 'api')->group(function () {
    Route::get('/', ExternalLinks\IndexController::class)->name('index');
    Route::post('/', ExternalLinks\StoreController::class)->name('store');
    Route::get('/{externalLink}', ExternalLinks\ShowController::class)->name('show');
    Route::put('/{externalLink}', ExternalLinks\UpdateController::class)->name('update');
    Route::delete('/', ExternalLinks\DeleteController::class)->name('delete');
});
