<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Transactions\Payments;

use App\Http\Resources\Admin\v1\Transactions\Payments\PaymentResource;
use App\Models\Payment;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

final class ShowController
{
    public function __invoke(Request $request, Payment $payment): JsonResponse
    {
        $payment->loadMissing([
            'order.customer',
            'paymentGateway',
            'medias',
            'activities' => static function ($query): void {
                $query
                    ->where('log_name', 'payment_status_changed')
                    ->latest('id');
            },
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Payment retrieved successfully.',
            'data' => new PaymentResource($payment),
        ]);
    }
}
