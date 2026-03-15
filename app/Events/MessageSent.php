<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $conversationId;
    public $shouldBroadcastToOthers = true;
    public $isDirect = false;
    public $recipientId = null;

    /**
     * @param Message $message
     * @param bool $shouldBroadcastToOthers
     * @param bool $isDirect If true, broadcast as a direct (single) message
     * @param int|null $recipientId The recipient user ID for direct messages
     */
    public function __construct(Message $message, $shouldBroadcastToOthers = true, $isDirect = false, $recipientId = null)
    {
        $this->message = $message->load(['sender', 'medias']);
        $this->conversationId = $message->conversation_id;
        $this->shouldBroadcastToOthers = $shouldBroadcastToOthers;
        $this->isDirect = $isDirect;
        $this->recipientId = $recipientId;
    }

    public function broadcastOn()
    {
        if ($this->isDirect && $this->recipientId) {
            // For single/direct messages, use a private channel for the recipient
            return [
                new PrivateChannel('user.' . $this->recipientId),
                new PrivateChannel('user.' . $this->message->sender_id), // Optionally, also notify sender
            ];
        }
        // For group messages, use presence channel
        return new PresenceChannel('chat.' . $this->conversationId);
    }

    public function broadcastAs()
    {
        return 'message.sent';
    }

    public function broadcastWith()
    {
        return [
            'message' => [
                'id' => $this->message->id,
                'conversation_id' => $this->message->conversation_id,
                'sender_id' => $this->message->sender_id,
                'message' => $this->message->message,
                'is_read' => $this->message->is_read,
                'read_at' => $this->message->read_at,
                'created_at' => $this->message->created_at->toISOString(),
                'updated_at' => $this->message->updated_at->toISOString(),
                'sender' => [
                    'id' => $this->message->sender->id,
                    'name' => $this->message->sender->name,
                    'email' => $this->message->sender->email,
                    'profile_picture' => $this->message->sender->profile_picture
                ],
                'attachments' => optional($this->message->attachments)->map(function ($attachment) {
                    return [
                        'id'        => $attachment->id,
                        'file_name' => $attachment->file_name,
                        'file_path' => $attachment->file_path,
                        'mime_type' => $attachment->mime_type,
                        'file_size' => $attachment->file_size,
                        'url'       => asset('storage/' . $attachment->file_path),
                    ];
                }) ?? [],

            ],
            'conversation_id' => $this->conversationId,
            'timestamp' => now()->toISOString(),
            'is_direct' => $this->isDirect,
            'recipient_id' => $this->recipientId,
        ];
    }

    public function broadcastWhen()
    {
        return true;
    }
}
