<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Client\v1\Newsletter\SubscribeController;

Route::middleware('api')->group(function () {
    Route::post('subscribe', SubscribeController::class)->name('subscribe');
});
