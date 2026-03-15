<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\v1\BannerMedia as BannerMedia;

Route::middleware('auth:sanctum', 'api')->group(function () {
    Route::get('/{banner}', BannerMedia\IndexController::class)->name('index');
    Route::post('/', BannerMedia\StoreController::class)->name('store');
    Route::post('/bulk-update', BannerMedia\BulkUpdateController::class)->name('bulk-update');
    Route::delete('/', BannerMedia\DeleteController::class)->name('delete');
    Route::post('/restore', BannerMedia\RestoreController::class)->name('restore');
    Route::delete('/force', BannerMedia\ForceDeleteController::class)->name('force-delete');
});
