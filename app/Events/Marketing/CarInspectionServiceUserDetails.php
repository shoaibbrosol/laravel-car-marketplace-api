<?php

namespace App\Events\Marketing;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CarInspectionServiceUserDetails
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public string $event_name;
    public string $user_name;
    public ?string $location;
    public string $number;

    public function __construct(
        string $user_name,
        ?string $location,
        string $number,
        string $event_name = 'car_inspection_service_user_details'
    ) {
        $this->event_name = $event_name;
        $this->user_name = $user_name;
        $this->location = $location;
        $this->number = $number;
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
