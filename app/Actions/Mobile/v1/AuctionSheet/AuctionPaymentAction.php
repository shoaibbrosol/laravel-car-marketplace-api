<?php

namespace App\Actions\Mobile\v1\AuctionSheet;

use App\Enums\Admin\v1\MediaModels;
use App\Enums\Admin\v1\PaymentMethods;
use App\Http\Payloads\Client\v1\Auctions\AuctionPaymentPayload;
use App\Models\AuctionSheetDetail;
use App\Models\SubscriptionProduct;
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
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use stdClass;

final readonly class AuctionPaymentAction
{
    use OrderTrait;

    private MCBBankService $mcb;

    public function __construct(MCBBankService $mcb)
    {
        $this->mcb = $mcb;
    }

    public function handle(AuctionPaymentPayload $payload)
    {
        // Load payment gateway
        $paymentPayload = $payload->toArray();
        $paymentGatewayResponse = null;
        $url = null;

        DB::beginTransaction();
        try {
            $auctionSheetDetail = AuctionSheetDetail::where(['uuid' => $paymentPayload['order_id']])->first();

            $auctionPaymentService = new PaymentService();
            $order_id = config('constants.auction_order_number_prefix') . $auctionSheetDetail->id;
            if ($paymentPayload['is_quota']) {
                $paymentPayload['transaction_id'] = $order_id;
                $quota = self::processQuota($paymentPayload, $auctionSheetDetail);
                if (!$quota) {
                    return [
                        'success' => false,
                        'message' => 'No quota available for this user.',
                        'code' => 400
                    ];
                }
                $auctionPaymentService->fetchAndAttachAuctionSheet($auctionSheetDetail, $payload->auction_id, $auctionSheetDetail->chassis_number);
                DB::commit();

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
                $url = route('download-auction-report', ['chassis_no' => $auctionSheetDetail->chassis_number, 'auction_id' => $auctionSheetDetail->auction_id]);
                return ['data' => $auctionSheetDetail, 'paymentGateway' => $paymentGatewayResponse, 'success' => true, 'url' => $url];
            } else {
                $paymentGateway = PaymentGateway::with('bank')->where('slug', $paymentPayload['payment_method'])->first();

                if (!$paymentGateway) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Payment gateway not found',
                    ], 400);
                }

                $auctionItem = SubscriptionProduct::where('slug', 'auction')->first();
                if (!$auctionItem) {
                    throw new \Exception('Auction item not found in items table');
                }

                $orderData = [
                    'items' => [
                        [
                            'item_slug' => 'auction',
                            'objectable_id' => $auctionSheetDetail->id,
                            'quantity' => 1,
                        ]
                    ],
                    'discount' => $payload->discount ?? 0,
                    'transaction_number' => $payload->transaction_number
                ];

                // if ($paymentPayload['payment_method'] == PaymentMethods::payment_methods['mcb']['value']) {
                if ($paymentPayload['payment_method'] == 'card') {
                    $order = new stdClass();
                    $transactionId = 'TXN_' . Str::random(12);
                    $order->order_number = $transactionId;
                    $order->total = 999;
                    $response = $this->mcb->sendTransaction($order);
                    if ($response->status === 'ERROR') {
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Something went wrong with the payment gateway.',
                        ], 500);
                    }

                    if (!isset($response->response->session['id'])) {
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Session ID not returned from payment gateway.',
                        ], 500);
                    }

                    $orderData['transaction_number'] = $transactionId;

                    $paymentGatewayResponse = $response;
                    $url = route('mcb-payment-endpoint', [
                        'session_id' => $response->response->session['id'],
                        'order_number' => $transactionId,
                        'version' => $response->response->session['version'],
                    ]);
                }

                $order = $this->create($orderData, $paymentGateway);
                if ($paymentPayload['files']) {
                    $files = MediaService::createFilePayload($paymentPayload['files']);

                    $modelEnum = MediaModels::models['auction_sheet_details'] ?? null;
                    $modelClass = $modelEnum['value'];

                    if (! $modelClass || !class_exists($modelClass)) {
                        abort(400, "Invalid model type: quota");
                    }

                    MediaService::createMedia($auctionSheetDetail, "auction_sheet_details", $files, $modelClass, $modelEnum['thumbnail'], [], $modelEnum['watermark']);
                }

                if (!$order) {
                    throw new \Exception('Failed to create order');
                }
            }

            DB::commit();
            if ($paymentPayload['payment_method'] != 'card') {
                $url = route('download-auction-report', ['chassis_no' => $auctionSheetDetail->chassis_number, 'auction_id' => $auctionSheetDetail->auction_id]);
            } 
            $auctionPaymentService->processPayment($payload, $paymentPayload['payment_method'], $order, $auctionSheetDetail);

            return ['data' => $auctionSheetDetail, 'paymentGateway' => $paymentGatewayResponse, 'success' => true, 'url' => $url];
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

    private static function processQuota($payload, $auctionSheetDetail)
    {
        $quota = Quota::where('user_id', auth()->id())
        ->where('validity', '>=', Carbon::now())
        ->where('credit', '>', 0)
        ->first();

        if (!empty($quota)) {
            $auctionSheetDetail->is_quota = 1;
            $auctionSheetDetail->status = PaymentMethods::payment_status['COMPLETED'];
            $old_quota = $quota->credit;
            $quota->decrement('credit', 1);
            $quota->refresh();
            $quota->save();

            $historyPayload = [
                "quota_id" => $quota->id,
                "status" => "spent",
                "payment_method" => null,
                "payment_status" => "paid",
                "transaction_number" => $payload['transaction_id'],
                "old_credit" => $old_quota,
                "new_credit" => $quota->credit,
                "price" => null,
                "plan_id" => null,
                "is_quota" => $payload['is_quota']
            ];

            
            QuotaService::createQuotaHistory($historyPayload);
        }
        return $quota;
    }
}
