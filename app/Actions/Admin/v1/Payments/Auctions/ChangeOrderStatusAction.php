<?php

namespace App\Actions\Admin\v1\Payments\Auctions;

use App\Enums\Admin\v1\PaymentMethods;
use App\Http\Payloads\Admin\v1\Payments\Auctions\OrderStatusPayload;
use App\Models\AuctionSheet;
use App\Models\AuctionSheetDetail;
use App\Models\Order;
use App\Services\AuctionSheetService;
use App\Services\GenericEmail;

final readonly class ChangeOrderStatusAction
{
    public function handle(OrderStatusPayload $payload)
    {
        $order = null;
        if ($payload->id) {
            $detail = AuctionSheetDetail::whereId($payload->id)
                ->with('order_item.order.payments')->first();
            if ($payload->status == 'approved' || $payload->status == 'completed') {
                if (!empty($detail->order_item)) {

                    $payment = $detail->order_item->order->payments->first();
                    $payment->status = PaymentMethods::payment_status['PAID'];
                    $payment->save();
                }
                $apiResponse = AuctionSheetService::checkAuctionRecord($detail->auction_id, $detail->chassis_number, $detail->lot_id);

                if ($apiResponse && isset($apiResponse['data'])) {
                    $lotData = $apiResponse['data'];

                    // Create new auction sheet
                    $auctionSheet = AuctionSheet::UpdateOrCreate([
                        'chassis_number' => $lotData[0]['chassis_number'],
                        'lot_id' => $detail->lot_id
                    ], [
                        'auction_id' => $detail->auction_id,
                        'chassis_number' => $detail->chassis_number,
                        'lot_id' => $detail->lot_id,
                        'report_data' => json_encode($apiResponse),
                        'lot_data' => $lotData,
                    ]);


                    // Attach to detail
                    $detail->auction_sheet_id = $auctionSheet->id;
                }
                $emailData = [
                    'name' => $detail->name,
                    'email' => $detail->email,
                    'id' => $detail->auction_id,
                    'chassis_number' => $detail->chassis_number
                ];

                new GenericEmail(
                    $detail->email,
                    'Auction Sheet',
                    'emails.auction_sheets.auction_sheet',
                    $emailData
                );

                GenericEmail::sendEmail();
            }

            if ($payload->status == 'canceled' || $payload->status == 'rejected') {
                if (!empty($detail->order_item)) {
                    $payment = $detail->order_item->order->payments->first();
                    $payment->status = PaymentMethods::payment_status['FAILED'];
                    $payment->save();
                }

                $emailData = [
                    'name' => $detail->name,
                    'email' => $detail->email,
                    'id' => $detail->auction_id,
                    'chassis_number' => $detail->chassis_number
                ];

                new GenericEmail(
                    $detail->email,
                    'Auction Sheet',
                    'emails.auction_sheets.auction_sheet_failed',
                    $emailData
                );

                GenericEmail::sendEmail();
            }
            $detail->status = $payload->status;
            $detail->save();
            activity()
                ->performedOn($detail)
                ->causedBy(auth()->user())
                ->useLog('auction_order_status_changed')
                ->withProperties(['method' => 'auction_order_status_changed', 'status' => 'success'])
                ->log(auth()->user()->name . ' changed order status for auction ID ' . $detail->order_number . ' to ' . $payload->status);
        }

        if ($payload->order_id) {
            $order = Order::findOrFail($payload->order_id);
            $order->status = $payload->status;
            $order->save();
        }

        return $order;
    }
}
