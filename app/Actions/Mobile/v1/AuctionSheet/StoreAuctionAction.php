<?php

namespace App\Actions\Mobile\v1\AuctionSheet;

use App\Http\Payloads\Client\v1\Auctions\StoreAuctionPayload;
use App\Models\AuctionSheetDetail;

final readonly class StoreAuctionAction
{
    public function handle(StoreAuctionPayload $payload)
    {
        $detail_payload = $payload->toArray();
        $detail_payload['status'] = 'pending';
        $detail_payload['order_number'] = config('constants.auction_order_number_prefix') . AuctionSheetDetail::getLastId();
        $asDetail = AuctionSheetDetail::where([
            'chassis_number' => $detail_payload['chassis_number'],
            'status' => 'pending',
            'user_id' => auth()->id()
        ])->first();

        if (empty($asDetail)) {
            $asDetail = AuctionSheetDetail::create($detail_payload);
        }

        return $asDetail;
    }
}
