<?php

namespace App\Events\Marketing;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CarInpesctionServiceBookedSuccess
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public string $event_name;
    public string $user_name;
    public ?string $car_name;
    public ?string $location;
    public string $number;
    public ?string $car_model;

    public function __construct(
        string $user_name,
        ?string $car_name,
        ?string $location,
        string $number,
        ?string $car_model,
        string $event_name = 'car_inpesction_service_booked_success'
    ) {
        $this->event_name = $event_name;
        $this->user_name = $user_name;
        $this->car_name = $car_name;
        $this->location = $location;
        $this->number = $number;
        $this->car_model = $car_model;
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
