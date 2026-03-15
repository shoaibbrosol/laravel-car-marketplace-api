<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Chats;

use App\Events\v1\ChatEvent;
use App\Http\Resources\Admin\v1\Chat\MessageObjectResource;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Collection;

final readonly class SendMessageAction
{
    /**
     * Send a message in a conversation, optionally with attachments and reply-to reference.
     *
     * @param int $conversationId
     * @param string|null $messageText
     * @param Collection|array|null $attachments
     * @param int|null $replyToMessageId
     * @return array
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function handle(
        string $conversationId,
        ?string $messageText = null,
        array|Collection $attachments = null,
        ?int $replyToMessageId = null
    ): array {
        $user = Auth::user();
        $conversation = Conversation::where('encrypted_id', $conversationId)->first();

        // Ensure user is part of the conversation
        if ($conversation->participant_one_id !== $user->id && $conversation->participant_two_id !== $user->id) {
            return [
                'status' => 'error',
                'message' => 'Unauthorized',
                'code' => 403
            ];
        }

        // Create the message
        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $user->id,
            'message' => $messageText ?? '',
            'reply_to_message_id' => $replyToMessageId
        ]);

        // Handle attachments
        if ($attachments) {
            foreach ($attachments as $file) {
                /** @var UploadedFile $file */
                $path = $file->store('chat/attachments', 'public');

                $message->attachments()->create([
                    'file_path' => $path,
                    'file_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize()
                ]);
            }
        }

        $message->load(['sender', 'medias']);

        // Broadcast event to other participants
        // broadcast(new MessageSent($message))->toOthers();
        $message_resource = new MessageObjectResource($message);
        // dd($message_resource);
        event(new ChatEvent($message_resource, $conversation->encrypted_id));

        return [
            'status' => 'success',
            'message' => 'Message sent successfully',
            'data' => [
                'message' => $message,
                'conversation' => $conversation
            ]
        ];
    }
}
