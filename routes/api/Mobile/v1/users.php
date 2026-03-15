<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Mobile\v1\Users\{
    DeleteUserController,
    GetAllUsersController as UsersGetAllUsersController,
    UpdateUserController,
    UserShowController,
    GetDealersController,
    GetPublicDealersController
};

Route::middleware('auth:sanctum', 'api')->group(function () {
    Route::get('/', UserShowController::class)->name('show');
    Route::post('/', UpdateUserController::class);
    Route::delete('/', DeleteUserController::class);
    Route::get('/all', UsersGetAllUsersController::class)->withoutMiddleware('auth:sanctum');
    Route::get('/dealers/get', GetDealersController::class)->name('dealers.list');
});

// Public API routes
Route::get('/dealers/mobile/get', GetPublicDealersController::class)->name('dealers.MobileList');






