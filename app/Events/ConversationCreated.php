<?php

namespace App\Events;

use App\Models\Conversation;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ConversationCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $conversation;
    public $userId;
    
    public function __construct(Conversation $conversation, $userId)
    {
        $this->conversation = $conversation->load(['participantOne', 'participantTwo']);
        $this->userId = $userId;
    }

    public function broadcastOn()
    {
        return new PrivateChannel('private-chat.' . $this->userId);
    }

    public function broadcastAs()
    {
        return 'conversation.created';
    }

    public function broadcastWith()
    {
        $otherUser = $this->conversation->participant_one_id == $this->userId 
            ? $this->conversation->participantTwo 
            : $this->conversation->participantOne;

        return [
            'conversation' => [
                'id' => $this->conversation->id,
                'participant_one_id' => $this->conversation->participant_one_id,
                'participant_two_id' => $this->conversation->participant_two_id,
                'last_message_at' => $this->conversation->last_message_at?->toISOString(),
                'created_at' => $this->conversation->created_at->toISOString(),
                'other_user' => [
                    'id' => $otherUser->id,
                    'name' => $otherUser->name,
                    'email' => $otherUser->email,
                    'profile_picture' => $otherUser->profile_picture
                ]
            ],
            'timestamp' => now()->toISOString()
        ];
    }
}
