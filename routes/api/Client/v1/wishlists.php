<?php

use App\Http\Controllers\Client\v1\Wishlists\IndexController;
use App\Http\Controllers\Client\v1\Wishlists\StoreController;
use App\Http\Controllers\Client\v1\Wishlists\ShowController;
use App\Http\Controllers\Client\v1\Wishlists\UpdateController;
use App\Http\Controllers\Client\v1\Wishlists\DeleteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Wishlists Routes
|--------------------------------------------------------------------------
|
| Here is where you can register wishlist related routes for the admin panel.
| These routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
//Route::middleware(['auth:sanctum', 'verified', 'role:admin'])->group(function () {
Route::middleware(['auth:sanctum','api'])->group(function () {
    // List all wishlists with pagination and filters
    Route::get('/', IndexController::class)->name('index');
    
    // Create a new wishlist item
    Route::post('/', StoreController::class)->name('store');
    
    // Show a specific wishlist item
    Route::get('/{wishlist}', ShowController::class)->name('show');
    
    // Update a wishlist item
    Route::put('/{wishlist}', UpdateController::class)->name('update');
    
    // Delete a wishlist item
    Route::delete('/{wishlist}', DeleteController::class)->name('delete');
});
