<?php

namespace App\Events\Marketing;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Post;

class AdSubmitted
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public string $event_name;
    public string $name;
    public string $email;
    public int $ad_id;
    public string $ad_name;
    public string $car_model;
    public float $price;
    public int $year;

    public function __construct(
        string $name,
        string $email,
        int $ad_id,
        string $ad_name,
        string $car_model,
        float $price,
        int $year,
        string $event_name = 'ad_submitted_success'
    ) {
        $this->event_name = $event_name;
        $this->name = $name;
        $this->email = $email;
        $this->ad_id = $ad_id;
        $this->ad_name = $ad_name;
        $this->car_model = $car_model;
        $this->price = $price;
        $this->year = $year;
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
