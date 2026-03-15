<?php

namespace App\Events\Marketing;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AuctionSheetVerificationCheckoutStarted
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public string $event_name;
    public string $auction_sheet_id;
    public string $user_name;
    public int $user_id;
    public ?string $car_name;

    public function __construct(
        string $auction_sheet_id,
        string $user_name,
        int $user_id,
        ?string $car_name = null,
        string $event_name = 'auction_sheet_verification_checkout_started'
    ) {
        $this->event_name = $event_name;
        $this->auction_sheet_id = $auction_sheet_id;
        $this->user_name = $user_name;
        $this->user_id = $user_id;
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
