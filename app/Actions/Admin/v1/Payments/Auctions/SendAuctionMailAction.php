<?php

namespace App\Actions\Admin\v1\Payments\Auctions;

use App\Http\Payloads\Admin\v1\Payments\Auctions\AuctionMailPayload;
use App\Models\AuctionSheetDetail;
use App\Services\GenericEmail;

final readonly class SendAuctionMailAction
{
    public function handle(AuctionMailPayload $payload)
    {
        $auction = AuctionSheetDetail::findOrFail($payload->id);
        $emailData = [
            'name' => $auction->name,
            'email' => $auction->email,
            'id' => $auction->auction_id,
            'chassis_number' => $auction->chassis_number
        ];

        new GenericEmail(
            $auction->email,
            'Auction Sheet',
            'emails.auction_sheets.auction_sheet',
            $emailData
        );

        GenericEmail::sendEmail();
        activity()
                ->performedOn($auction)
                ->causedBy(auth()->user())
                ->useLog('auction_email_sent')
                ->withProperties(['method' => 'auction_email_sent', 'status' => 'success'])
                ->log(auth()->user()->name . ' sent email for auction ID ' . $auction->order_number . ' to ' . $auction->email);

    }
}
