<?php

declare(strict_types=1);

use App\Http\Controllers\Otp\WhatsappOtpController;
use Illuminate\Support\Facades\Route;

Route::prefix('otp/whatsapp')
    ->middleware('api')
    ->group(static function (): void {
        //Route::post('send', [WhatsappOtpController::class, 'send']);
       // Route::post('resend', [WhatsappOtpController::class, 'resend']);
       // Route::post('verify', [WhatsappOtpController::class, 'verify']);
    });
