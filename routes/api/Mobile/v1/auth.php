<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Mobile\v1\Auth\{
    RegisterUserController,
    LoginController,
    LogoutController,
};

Route::middleware(['throttle:5000,1','api'])->group(function () {
    Route::post('/login', LoginController::class);
    Route::post('/register-user', RegisterUserController::class);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', LogoutController::class);
});
