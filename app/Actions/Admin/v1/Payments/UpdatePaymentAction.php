<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Payments;

use App\Enums\Admin\v1\PaymentMethods;
use App\Http\Payloads\Admin\v1\Payments\GetOrderDetailsPayload;
use App\Models\AuctionSheetDetail;
use App\Services\GenericEmail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

final readonly class UpdatePaymentAction
{
    public function handle(GetOrderDetailsPayload $payload)
    {
        switch ($payload->module_type) {
            case 'auction_payments':
                $data = AuctionSheetDetail::whereId($payload->order_id)
                    ->with('order_item.order.payments')->first();
                break;

            default:
                $data = null;
                break;
        }

        DB::beginTransaction();
        try {
            $data->status = PaymentMethods::payment_status['COMPLETED'];
            $data->save();

            $data->order_item->order->status = PaymentMethods::payment_status['COMPLETED'];
            $data->order_item->order->payment_status = PaymentMethods::payment_status['PAID'];
            $data->order_item->order->save();

            $payment = $data->order_item->order->payments->sortByDesc('id')->first();
            $payment->status = PaymentMethods::payment_status['PAID'];
            $payment->save();
            DB::commit();

            if ($data->chassis_number && $data->auction_id) {
                $emailData = [
                    'name' => $data->name,
                    'email' => $data->email,
                    'id' => $data->auction_id,
                    'chassis_number' => $data->chassis_number,
                ];

                new GenericEmail(
                    $data->email,
                    'Payment Successful - Auction Sheet',
                    'emails.auction_sheets.auction_sheet',
                    $emailData,
                );
                GenericEmail::sendEmail();
            }

            activity()
                ->performedOn($data)
                ->causedBy(auth()->user())
                ->useLog('auction_payment_status_changed')
                ->withProperties(['method' => 'auction_payment_status_changed', 'status' => 'success'])
                ->log(auth()->user()->name . ' changed payment status for ID ' . $data->order_number . ' to ' . PaymentMethods::payment_status['COMPLETED']);

            return [
                'status' => true,
                'message' => 'Payment status updated',
                'code' => 200,
            ];
        } catch (Throwable $th) {
            DB::rollBack();
            Log::error('Auction payment flow failed', [
                'error' => $th->getMessage(),
                'trace' => $th->getTraceAsString(),
            ]);

            return [
                'status' => false,
                'message' => $th->getMessage(),
                'code' => 500,
            ];
        }

        return [
            'status' => ! empty($data) ? true : false,
            'message' => ! empty($data) ? 'Data found' : 'Not found',
            'data' => $data,
            'code' => ! empty($data) ? 200 : 404,
        ];
    }
}
