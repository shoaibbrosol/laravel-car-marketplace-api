<?php

namespace App\Actions\Admin\v1\Payments;

use App\Http\Payloads\Admin\v1\Payments\GetOrderDetailsPayload;
use App\Models\AuctionSheetDetail;

final readonly class GetOrderDetailsAction
{
    public function handle(GetOrderDetailsPayload $payload)
    {
        switch ($payload->module_type) {
            case 'auction_payments':
                $data = AuctionSheetDetail::select('name', 'email', 'phone_number', 'order_number')->whereId($payload->order_id)->first();
                break;
            
            default:
                $data = null;
                break;
        }
        
        return [
            'status' => !empty($data) ? true : false,
            'message' => !empty($data) ? 'Data found' : 'Not found',
            'data' => $data,
            'code' => !empty($data) ? 200 : 404,
        ];
    }
}
