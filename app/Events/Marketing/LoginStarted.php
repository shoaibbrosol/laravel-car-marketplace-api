<?php

namespace App\Events\Marketing;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;


class LoginStarted
{
    use Dispatchable, SerializesModels;

    /**
     * Create a new event instance.
     */
    public string $event_name;
    public string $pageUrl;

    public function __construct(string $pageUrl = 'https://wisewheels.com.pk/login', string $event_name = 'login_started')
    {
        //add debug log to verify event is firing and payload is correct
        Log::info('LoginStarted Event Created', [
            'event_name' => $event_name,
            'pageUrl' => $pageUrl
        ]);
        $this->event_name = $event_name;
        $this->pageUrl = $pageUrl;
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
