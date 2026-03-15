<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\v1\Modules;

Route::middleware('auth:sanctum', 'api')->group(function () {
    Route::post('/', Modules\StoreController::class)->name('store');
    Route::get('/', Modules\IndexController::class)->name('index');
    Route::get('/{module}', Modules\ShowController::class)->name('show');
    Route::put('/{module}', Modules\UpdateController::class)->name('update');
    Route::patch('/{module}/toggle-status', Modules\ToggleStatusController::class)->name('toggle-status');
    Route::delete('/{module}', Modules\DeleteController::class)->name('delete');
});
