<?php

namespace App\Http\Controllers\Payment\v1\AuctionSheetDetail\JazzCashController;

use App\Http\Requests\Client\v1\Payments\AuctionSheetDetailPaymentRequest;
use App\Services\PaymentServices\AuctionSheetDetail\JazzCashService;

final readonly class CreateOrderController
{
    public function __construct(private readonly JazzCashService $auctionService)
    {
        
    }

    public function __invoke(AuctionSheetDetailPaymentRequest $request)
    {
        try {
            return $this->auctionService->processPayment($request);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Payment processing failed: ' . $e->getMessage(),
            ], 500);
        }
    }
}
