<?php

namespace App\Events\Marketing;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\User;

class LoginCompleted
{
    use Dispatchable, SerializesModels;

    /**
     * Create a new event instance.
     */
    public string $event_name;
    public string $name;
    public string $email;
    public int $user_id;

    public function __construct(string $name, string $email , int $user_id, string $event_name = 'LoginCompleted')
    {
        $this->event_name = $event_name;
        $this->name = $name;
        $this->email = $email;
        $this->user_id = $user_id;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('channel-name'),
        ];
    }
}
