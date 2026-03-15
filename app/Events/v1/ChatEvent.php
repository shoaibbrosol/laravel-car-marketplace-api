<?php

namespace App\Events\v1;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ChatEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public $message, public $id)
    {
    }

    public function broadcastOn(): array
    {
        return ['chat_'.$this->id];
    }

    public function broadcastAs()
    {
        return 'message';
    }
}
