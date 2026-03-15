<?php

declare(strict_types=1);

use App\Http\Controllers\Mobile\v1\Notifications\{
    GetNotificationsController,
    GetUnreadCountController,
    MarkNotificationsAsReadController,
    MarkNotificationsAsUnReadController,
    SoftDeleteNotificationController,
};
use Illuminate\Support\Facades\Route;

// Notification management
Route::get('/list', GetNotificationsController::class);
Route::get('/unread-count', GetUnreadCountController::class);
Route::post('/read/{notification?}', MarkNotificationsAsReadController::class);
Route::post('/unread/{notification?}', MarkNotificationsAsUnReadController::class);
Route::post('/soft-delete', SoftDeleteNotificationController::class);
