<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\{
    AgentLoginController,
    CheckSessionController,
    DealerLoginController,
    RegisterUserController,
    LoginController,
    LogoutController,
    ForgotPasswordController,
    SocialLoginController,
    ResetPasswordController
};

Route::middleware(['throttle:5000,1','api'])->group(function () {
    Route::post('/login', LoginController::class);
    Route::post('/social/login', SocialLoginController::class);
    Route::post('/check-session', CheckSessionController::class);
    Route::post('/forgot-password', ForgotPasswordController::class);
    Route::post('/reset-password', ResetPasswordController::class);
    Route::post('/register-user', RegisterUserController::class);
    Route::post('/dealer-login', DealerLoginController::class)->middleware('auth:sanctum');
    Route::post('/agent-login', AgentLoginController::class)->middleware('auth:sanctum');
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', LogoutController::class);
});
