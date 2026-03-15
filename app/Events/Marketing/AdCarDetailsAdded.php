<?php

namespace App\Events\Marketing;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AdCarDetailsAdded
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public int $userId;
    public string $brand;
    public string $model;
    public int $year;
    public float $price;

    public function __construct(
        int $userId,
        string $brand,
        string $model,
        int $year,
        float $price
    ) 
    {
        $this->userId = $userId;
        $this->brand  = $brand;
        $this->model  = $model;
        $this->year   = $year;
        $this->price  = $price;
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
