<?php

declare(strict_types=1);

use App\Http\Controllers\Otp\ResendOtpController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Otp\VerifyOtpController;

Route::middleware(['throttle:5000,1','api'])->group(function () {
    Route::post('/verify-otp', VerifyOtpController::class);
    Route::post('/resend-otp', ResendOtpController::class);
});
