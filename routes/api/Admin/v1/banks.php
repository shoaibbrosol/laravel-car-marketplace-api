<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\v1\Banks;

Route::middleware('auth:sanctum', 'api')->group(function () {
    Route::middleware('permission:banks.read')->get('/', Banks\IndexController::class)->name('index');
    Route::middleware('permission:banks.create')->post('/', Banks\StoreController::class)->name('store');
    Route::middleware('permission:banks.read')->get('/{bank}', Banks\ShowController::class)->name('show');
    Route::middleware('permission:banks.update')->put('/{bank}', Banks\UpdateController::class)->name('update');
    Route::middleware('permission:banks.soft_delete')->delete('/', Banks\DeleteController::class)->name('delete');
});
