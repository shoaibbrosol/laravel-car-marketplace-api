<?php

namespace App\Services\PaymentServices\AuctionSheetDetail;

use App\Classes\JazzCash;
use App\Jobs\Admin\v1\SaveImagesFromReportData;
use App\Models\AuctionSheet;
use App\Models\AuctionSheetDetail;
use App\Models\Item;
use App\Models\PaymentGateway;
use App\Services\AuctionSheetService;
use App\Traits\OrderTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    use OrderTrait;

    protected $jazzCash;
    protected $paymentGateway;

    public function __construct() {}

    /**
     * Process auction sheet detail payment flow
     * 1. Create AuctionSheetDetail
     * 2. Create Order with objectable_id = AuctionSheetDetail.id
     * 3. Process payment
     * 4. On success: fetch auction sheet and attach to AuctionSheetDetail
     */
    public function processPayment($request, $gateway = 'jazz-cash', $order, $auctionSheetDetail)
    {
        if ($gateway == 'jazz-cash') {
            $this->jazzCash = new JazzCash($this->paymentGateway);
            $paymentResponse = $this->jazzCash->sendTransaction($request, $order);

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
                return $this->handleSuccessfulPayment($order, $auctionSheetDetail, $request, $paymentResponse);
            }

            return $this->handleFailedPayment($order, $auctionSheetDetail, $paymentResponse);
        }
    }

    /**
     * Handle successful payment
     */
    protected function handleSuccessfulPayment($order, $auctionSheetDetail, $request, $response)
    {
        try {
            // Capture payment
            $captureResponse = $this->jazzCash->capturePayment($response->pp_TxnRefNo);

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

                // Update order status
                $order->update(['status' => 'completed']);

                // Fetch and attach auction sheet
                $this->fetchAndAttachAuctionSheet($auctionSheetDetail, $request->auction_id, $request->chassis_number);

                // Eager-load relations for response
                $order->load(['orderItems.objectable', 'payments.paymentGateway']);

                return response()->json([
                    'status' => 'success',
                    'message' => 'Payment processed successfully',
                    'data' => [
                        'order' => $order,
                        'auction_sheet_detail' => $auctionSheetDetail->fresh(['auctionSheet']),
                    ],
                ], 200);
            }

            // Capture failed
            $message = isset($captureResponse->pp_ResponseMessage)
                ? $captureResponse->pp_ResponseMessage
                : 'Payment capture failed';

            return $this->handleFailedPayment($order, $auctionSheetDetail, $message);
        } catch (\Exception $e) {
            Log::error('Payment success handler failed', ['error' => $e->getMessage()]);
            return $this->handleFailedPayment($order, $auctionSheetDetail, $e->getMessage());
        }
    }

    /**
     * Handle failed payment
     */
    protected function handleFailedPayment($order, $auctionSheetDetail, $response)
    {
        // Handle both string message and response object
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
        $order->update(['status' => 'pending']);

        return response()->json([
            'status' => 'error',
            'message' => $message,
            'data' => [
                'order' => $order,
                'auction_sheet_detail' => $auctionSheetDetail,
            ],
        ], 400);
    }

    /**
     * Fetch auction sheet from API and attach to AuctionSheetDetail
     */
    public function fetchAndAttachAuctionSheet($auctionSheetDetail, $auctionId, $chassisNumber)
    {
        try {
            // Check if auction sheet already exists in database
            $existingSheet = AuctionSheet::where('auction_id', $auctionId)
                ->where('chassis_number', $chassisNumber)
                ->first();

            if ($existingSheet) {
                // Attach existing sheet
                $auctionSheetDetail->update(['auction_sheet_id' => $existingSheet->id, 'status' => 'completed']);
                Log::info('Existing auction sheet attached', [
                    'auction_sheet_id' => $existingSheet->id,
                    'detail_id' => $auctionSheetDetail->id
                ]);
                return $existingSheet;
            }

            // Fetch from Aleado API using existing service
            $apiResponse = AuctionSheetService::checkAuctionRecord($auctionId, $auctionSheetDetail->chassis_number, $auctionSheetDetail->lot_id);

            if ($apiResponse && isset($apiResponse['data'])) {
                $lotData = $apiResponse['data'];

                // Create new auction sheet
                $auctionSheet = AuctionSheet::create([
                    'auction_id' => $auctionId,
                    'chassis_number' => $lotData[0]['chassis_number'],
                    'report_data' => json_encode($apiResponse),
                    'lot_data' => $lotData,
                ]);

                SaveImagesFromReportData::dispatch($apiResponse['data'][0]['images'], $auctionSheet, $auctionSheet->chassis_number);

                // Attach to detail
                $auctionSheetDetail->update(['auction_sheet_id' => $auctionSheet->id, 'status' => 'completed']);

                Log::info('New auction sheet fetched and attached', [
                    'auction_sheet_id' => $auctionSheet->id,
                    'detail_id' => $auctionSheetDetail->id,
                    'auction_id' => $auctionId
                ]);

                return $auctionSheet;
            } else {
                Log::warning('Auction sheet not found in external API', [
                    'auction_id' => $auctionId,
                    'chassis_number' => $chassisNumber,
                    'detail_id' => $auctionSheetDetail->id
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Failed to fetch/attach auction sheet', [
                'error' => $e->getMessage(),
                'auction_id' => $auctionId,
                'detail_id' => $auctionSheetDetail->id
            ]);
        }

        return null;
    }
}
