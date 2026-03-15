<?php

declare(strict_types=1);

use App\Http\Controllers\Webhook\McbWebhookController;
use Illuminate\Support\Facades\Route;

Route::middleware(['api'])->group(function (): void {
    Route::get('/success', [McbWebhookController::class, 'success'])->name('success');
    Route::post('/webhook', [McbWebhookController::class, 'handle'])->name('webhook');
});
