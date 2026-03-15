<?php

namespace App\Actions\Mobile\v1\AuctionSheet;

use App\Enums\Admin\v1\MediaModels;
use App\Enums\Admin\v1\PaymentMethods;
use App\Http\Payloads\Client\v1\Auctions\UpdatePaymentPayload;
use App\Models\AuctionSheetDetail;
use App\Models\Item;
use App\Models\Payment;
use App\Models\PaymentGateway;
use App\Models\Quota;
use App\Services\GenericEmail;
use App\Services\MediaService;
use App\Services\PaymentServices\AuctionSheetDetail\PaymentService;
use App\Services\QuotaService;
use App\Traits\OrderTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\PaymentServices\MCBBankService;
use Illuminate\Support\Str;
use stdClass;

final readonly class UpdatePaymentAction
{
    use OrderTrait;

    private MCBBankService $mcb;

    public function __construct(MCBBankService $mcb)
    {
        $this->mcb = $mcb;
    }

    public function handle(UpdatePaymentPayload $payload)
    {
        $paymentPayload = $payload->toArray();

        DB::beginTransaction();
        try {
            $auctionSheetDetail = AuctionSheetDetail::where(['uuid' => $paymentPayload['auction_id']])
                ->with('order_item.order.payments')
                ->first();

            $auctionSheetDetail->status = PaymentMethods::payment_status['COMPLETED'];
            $auctionSheetDetail->save();

            $auctionSheetDetail->order_item->order->status = PaymentMethods::payment_status['COMPLETED'];
            $auctionSheetDetail->order_item->order->payment_status = PaymentMethods::payment_status['PAID'];
            $auctionSheetDetail->order_item->order->save();

            $payment = $auctionSheetDetail->order_item->order->payments->sortByDesc('id')->first();
            $payment->status = PaymentMethods::payment_status['PAID'];
            $payment->save();
            DB::commit();

            if ($auctionSheetDetail->chassis_number && $auctionSheetDetail->auction_id) {
                $url = route('download-auction-report', [
                    'chassis_no' => $auctionSheetDetail->chassis_number,
                    'auction_id' => $auctionSheetDetail->auction_id,
                ]);

                $emailData = [
                    'name' => $auctionSheetDetail->name,
                    'email' => $auctionSheetDetail->email,
                    'id' => $auctionSheetDetail->auction_id,
                    'chassis_number' => $auctionSheetDetail->chassis_number,
                ];

                new GenericEmail(
                    $auctionSheetDetail->email,
                    'Payment Successful - Auction Sheet',
                    'emails.auction_sheets.auction_sheet',
                    $emailData
                );
                GenericEmail::sendEmail();
            }

            return ['data' => $auctionSheetDetail, 'success' => true, 'url' => $url];
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error('Auction payment flow failed', [
                'error' => $th->getMessage(),
                'trace' => $th->getTraceAsString()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage(),
            ], 500);
        }
    }
}
