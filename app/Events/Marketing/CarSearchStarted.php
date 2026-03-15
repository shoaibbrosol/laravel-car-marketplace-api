<?php

namespace App\Events\Marketing;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CarSearchStarted
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public string $event_name;
    public string $car_name;

    public function __construct(
        string $car_name,
        string $event_name = 'car_search_started'
    ) {
        $this->event_name = $event_name;
        $this->car_name = $car_name;
    }

    /**
     * Get the channels the event should broadcast on.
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
