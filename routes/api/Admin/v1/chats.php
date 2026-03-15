<?php


use App\Http\Controllers\Admin\v1\Chats\{
    DeleteMessageController,
    GetConversationsController,
    GetMessageDetailsController,
    GetMessagesController,
    GetOrCreateConversationController,
    GetUnreadMessagesCountController,
    MarkAsReadController,
    SearchPostsController,
    SendAttachmentController,
    SendMessageController,
    TypingController,
    TypingIndicatorController,

};

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Route;

Route::middleware('api')->group(function() {
    Route::get('/conversations', GetConversationsController::class);
    Route::post('/conversation', GetOrCreateConversationController::class);
    Route::get('/conversation/message/details/{id}', GetMessageDetailsController::class);
    Route::get('/conversation/{conversationId}/messages', GetMessagesController::class);
    Route::post('/conversation/{conversationId}/message', SendMessageController::class);
    Route::post('/conversation/{conversationId}/message/attachment', SendAttachmentController::class);
    Route::post('/message/{messageId}/read', MarkAsReadController::class);
    Route::delete('/message/{messageId}', DeleteMessageController::class);
    Route::post('/conversation/{conversationId}/typing', TypingIndicatorController::class);
    Route::get('/search-posts', SearchPostsController::class);
    Route::get('/messages/unread-count', GetUnreadMessagesCountController::class);
    Route::post('/typing', TypingController::class);
});