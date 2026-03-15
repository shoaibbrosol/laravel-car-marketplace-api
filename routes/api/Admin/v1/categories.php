<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\v1\Categories;


Route::middleware('auth:sanctum', 'api')->group(function () {
    Route::middleware('permission:categories.create')->post('/', Categories\StoreController::class)->name('store');
    Route::middleware('permission:categories.read')->get('/', Categories\IndexController::class)->name('index');
    Route::middleware('permission:categories.read')->get('/{category}', Categories\ShowController::class)->name('show');
    Route::middleware('permission:categories.set_default|categories.activation')->patch('/active-default', Categories\PatchActiveDefaultController::class)->name('active-default');
});
