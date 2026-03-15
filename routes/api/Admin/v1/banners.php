<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\v1\Banners as Banners;

Route::middleware('auth:sanctum', 'api')->group(function () {
    Route::get('/', Banners\IndexController::class)->name('index');
    Route::post('/', Banners\StoreController::class)->name('store');
    Route::get('/{banner}', Banners\ShowController::class)->name('show');
    Route::put('/{banner}', Banners\UpdateController::class)->name('update');
    Route::post('/bulk-update', Banners\BulkUpdateController::class)->name('bulk-update');
    Route::delete('/', Banners\DeleteController::class)->name('delete');
    Route::post('/restore', Banners\RestoreController::class)->name('restore');
    Route::delete('/force', Banners\ForceDeleteController::class)->name('force-delete');
});
