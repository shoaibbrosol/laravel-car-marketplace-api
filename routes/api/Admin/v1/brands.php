<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\v1\Brands;

Route::middleware('auth:sanctum', 'api')->group(function () {
    // List all brands
    Route::middleware('permission:brands.read')->get('/', Brands\IndexController::class)->name('index');
    
    // Create a new brand
    Route::middleware('permission:brands.create')->post('/', Brands\StoreController::class)->name('store');
    
    // Show a specific brand
    Route::middleware('permission:brands.read')->get('/{brand}', Brands\ShowController::class)->name('show');
    
    // Update a specific brand
    Route::middleware('permission:brands.update')->put('/{brand}', Brands\UpdateController::class)->name('update');
    
    // Delete one or multiple brands
    Route::middleware('permission:brands.soft_delete')->delete('/', Brands\DeleteController::class)->name('delete');
    // Force delete one or multiple brands
    Route::middleware('permission:brands.force_delete')->delete('/force', Brands\ForceDeleteController::class)->name('force-delete');

    Route::middleware('permission:brands.soft_restore')->post('/restore', Brands\RestoreController::class)->name('restore');

     Route::middleware('permission:brands.set_default|brands.activation')->patch('/active-default', Brands\PatchActiveDefaultController::class)->name('active-default');
});
