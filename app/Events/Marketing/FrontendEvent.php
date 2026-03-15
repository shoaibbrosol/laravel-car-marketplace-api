<?php

namespace App\Events\Marketing;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class FrontendEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Event name for marketing (e.g. "login_started")
     */
    public string $event_name;

    /**
     * Arbitrary payload sent from frontend (must be array)
     */
    public array $payload;
    public string $page_url;

    public function __construct(string $event_name, array $payload = [], string $page_url = '')
    {
        $this->event_name = $event_name;
        $this->payload = $payload;
        $this->page_url = $page_url;
    }

    /**
     * Broadcast channels (not used currently)
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('marketing'),
        ];
    }
}
