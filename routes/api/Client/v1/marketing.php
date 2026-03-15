<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Marketing\ReceiveEventController;


// Public endpoint: accept frontend tracking events (POST)
Route::post('/track/events', [ReceiveEventController::class, 'store'])->middleware(['api', 'throttle:100,1']);
