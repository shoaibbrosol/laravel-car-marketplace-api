<?php

namespace App\Http\Controllers\Admin\v1\Chats;

use App\Enums\Admin\v1\MediaModels;
use App\Http\Requests\Admin\v1\Chats\SendAttachmentRequest;
use App\Models\Conversation;
use App\Models\Message;
use App\Services\MediaService;

final readonly class SendAttachmentController
{
    public function __invoke(SendAttachmentRequest $request, $conversationId) {
        $conversation = Conversation::where('encrypted_id', $conversationId)->first();
        $message = Message::create([
            'conversation_id' => $conversation->id,
            'message' => '',
            'is_attachment' => 1,
            'sender_id' => auth()->user()->id
        ]);

        $files = MediaService::createFilePayload($request->attachments);
    
        $modelEnum = MediaModels::models['message'] ?? null;
        $modelClass = $modelEnum['value'];

        if (! $modelClass || !class_exists($modelClass)) {
            abort(400, "Invalid model type: message");
        }

        MediaService::createMedia($message, "message", $files, $modelClass, $modelEnum['thumbnail']);

        return response()->json([
            'status' => true,
            'message' => 'Media uploaded successfully'
        ]);
    }
}
