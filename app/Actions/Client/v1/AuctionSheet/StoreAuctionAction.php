<?php

namespace App\Actions\Client\v1\AuctionSheet;

use App\Http\Payloads\Client\v1\Auctions\StoreAuctionPayload;
use App\Models\AuctionSheetDetail;

final readonly class StoreAuctionAction
{
    public function handle(StoreAuctionPayload $payload)
    {
        $detail_payload = $payload->toArray();
        $detail_payload['status'] = 'opened';
        $detail_payload['order_number'] = config('constants.auction_order_number_prefix') . AuctionSheetDetail::getLastId();
        $asDetail = AuctionSheetDetail::where([
            'chassis_number' => $detail_payload['chassis_number'],
            'lot_id' => $detail_payload['lot_id'],
            'status' => 'opened',
            'user_id' => auth()->id()
        ])
        ->with('order_item')
        ->first();

        if (empty($asDetail) || !empty($asDetail->order_item)) {
            $asDetail = AuctionSheetDetail::create($detail_payload);

            activity()
                ->performedOn($asDetail)
                ->causedBy(auth()->user())
                ->useLog('auction_sheet_detail_created')
                ->withProperties(['method' => 'auction_sheet_detail_created', 'status' => 'success'])
                ->log(auth()->user()->name . ' has created an order for the auction sheet detail ' . $asDetail->name);
        }

        return $asDetail;
    }
}
