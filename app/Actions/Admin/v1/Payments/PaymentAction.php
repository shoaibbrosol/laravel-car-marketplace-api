<?php

namespace App\Actions\Admin\v1\Payments;

use App\Classes\JazzCash;
use App\Enums\Admin\v1\MediaModels;
use App\Enums\Admin\v1\PaymentMethods;
use App\Http\Payloads\Admin\v1\Payments\PaymentPayload;
use App\Models\AuctionSheetDetail;
use App\Models\PaymentGateway;
use App\Services\GenericEmail;
use App\Services\MediaService;
use App\Services\PaymentServices\MCBBankService;
use App\Traits\OrderTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use stdClass;

final readonly class PaymentAction
{
    use OrderTrait;
    private MCBBankService $mcb;

    public function __construct(MCBBankService $mcb)
    {
        $this->mcb = $mcb;
    }

    public function handle(PaymentPayload $payload)
    {
        $paymentGateway = PaymentGateway::with('bank')->where('slug', $payload->payment_method)->first();

        if (!$paymentGateway) {
            return [
                'status' => 'error',
                'message' => 'Payment gateway not found',
                'code' => 400
            ];
        }
        DB::beginTransaction();
        $orderData = [
            'items' => [
                [
                    'item_slug' => 'auction',
                    'objectable_id' => $payload->order_id,
                    'quantity' => 1,
                ]
            ],
            'discount' => $request->discount ?? 0,
        ];

        $order = $this->create($orderData, $paymentGateway);

        if (!$order) {
            return [
                'status' => false,
                'message' => 'Something went wrong',
                'code' => 500
            ];
        }

        DB::commit();

        $data = null;
        if ($payload->module_type == 'auction_payments') {
            $data = AuctionSheetDetail::findOrFail($payload->order_id);
        }

        // Jazzcash
        if ($payload->payment_method == PaymentMethods::payment_methods['jazz-cash']['value']) {

            $jazzCash = new JazzCash($paymentGateway);
            $paymentResponse = $jazzCash->sendTransaction($payload, $order);

            if ($paymentResponse && isset($paymentResponse->pp_TxnRefNo) && isset($paymentResponse->pp_MobileNumber)) {
                // Update payment record
                $payment = $order->payments()->latest()->first();
                if ($payment) {
                    $payment->update([
                        'transaction_number' => $paymentResponse->pp_TxnRefNo,
                        'success_response' => json_encode($paymentResponse)
                    ]);
                }
            }

            // Step 6: Check payment status
            if (isset($paymentResponse->pp_ResponseCode) && $paymentResponse->pp_ResponseCode == '000') {
                $data->status = PaymentMethods::payment_status['COMPLETED'];
                $data->save();
                return $this->handleSuccessfulPayment($order, $data, $payload, $paymentResponse, $jazzCash);
                return [
                    'status' => true,
                    'message' => 'Payment Success',
                    'code' => 200
                ];
            }

            return $this->handleFailedPayment($order, $data, $paymentResponse);
        }

        // Card Payment
        if ($payload->payment_method == PaymentMethods::payment_methods['card']['value']) {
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

            return [
                'status' => true,
                'message' => 'Payment initialized',
                'code' => 200,
                'data' => $response
            ];
        }

        // DBT
        if ($payload->payment_method == PaymentMethods::payment_methods['dbt']['value']) {
            switch ($payload->module_type) {
                case 'auction_payments':
                    $data = AuctionSheetDetail::whereId($payload->order_id)
                        ->with('order_item.order.payments')
                        ->first();
                    $type = 'auction_sheet_details';
                    break;

                default:
                    $data = $type = null;
                    break;
            }

            if ($data) {
                if ($payload->files) {
                    $files = MediaService::createFilePayload($payload->files);

                    $modelEnum = MediaModels::models['auction_sheet_details'] ?? null;
                    $modelClass = $modelEnum['value'];

                    if (! $modelClass || !class_exists($modelClass)) {
                        abort(400, "Invalid model type: quota");
                    }

                    MediaService::createMedia(
                        $data, 
                        $type, 
                        $files,
                        $modelClass, 
                        $modelEnum['thumbnail'], 
                        [], 
                        $modelEnum['watermark']);
                }

                return [
                    'status' => true,
                    'message' => 'Payment received',
                    'code' => 200
                ];
            }
        }
    }

    protected function handleSuccessfulPayment($order, $auctionSheetDetail, $request, $response, $jazzCash)
    {
        try {
            // Capture payment
            $captureResponse = $jazzCash->capturePayment($response->pp_TxnRefNo);

            if (isset($captureResponse->pp_ResponseCode) && $captureResponse->pp_ResponseCode == '000') {
                // Update payment with success details
                $payment = $order->payments()->latest()->first();
                if ($payment) {
                    $payment->update([
                        'transaction_number' => $response->pp_TxnRefNo,
                        'status' => 'paid',
                        'success_response' => json_encode([
                            'payment_response' => $response,
                            'capture_response' => $captureResponse
                        ])
                    ]);
                }

                // Update order payment status
                $order->update(['payment_status' => 'paid', 'status' => 'completed']);

                // Send success email with auction sheet link
                $auctionSheetDetailFresh = $auctionSheetDetail->fresh(['auctionSheet']);
                if ($auctionSheetDetailFresh && $auctionSheetDetailFresh->auctionSheet) {
                    $auctionSheet = $auctionSheetDetailFresh->auctionSheet;
                    $emailData = [
                        'name' => $auctionSheetDetailFresh->name,
                        'email' => $auctionSheetDetailFresh->email,
                        'id' => $auctionSheet->auction_id,
                        'chassis_number' => $auctionSheet->chassis_number,
                    ];

                    new GenericEmail(
                        $auctionSheetDetailFresh->email,
                        'Payment Successful - Auction Sheet',
                        'emails.auction_sheets.auction_sheet',
                        $emailData
                    );
                    GenericEmail::sendEmail();
                }

                // Eager-load relations for response
                $order->load(['orderItems.objectable', 'paymentGateway']);

                return [
                    'status' => false,
                    'message' => 'Payment processed successfully',
                    'code' => 200
                ];
            }

            // Capture failed
            $message = isset($captureResponse->pp_ResponseMessage)
                ? $captureResponse->pp_ResponseMessage
                : 'Payment capture failed';
        } catch (\Exception $e) {
            Log::error('Payment success handler failed', ['error' => $e->getMessage()]);
        }
    }

    protected function handleFailedPayment($order, $data, $response)
    {
        if (is_string($response)) {
            $message = $response;
        } else {
            $message = (isset($response->pp_ResponseMessage) && $response->pp_ResponseMessage != "")
                ? $response->pp_ResponseMessage
                : 'Payment Failed at JazzCash payment gateway. Some error occurred.';
        }

        // Update payment status to failed
        $payment = $order->payments()->latest()->first();
        if ($payment) {
            $payment->update([
                'status' => 'failed',
                'failed_response' => is_string($response) ? $response : json_encode($response)
            ]);
        }

        // Update order status
        $order->update(['payment_status' => 'failed']);

        return [
            'status' => false,
            'message' => $message,
            'code' => 400,
        ];
    }
}
