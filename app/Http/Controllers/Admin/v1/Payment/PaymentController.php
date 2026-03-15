<?php

namespace App\Http\Controllers\Admin\v1\Payment;

use App\Actions\Admin\v1\Payments\PaymentAction;
use App\Http\Requests\Admin\v1\Payment\PaymentRequest;

final readonly class PaymentController
{
    public function __construct(private PaymentAction $action)
    {
    }
    public function __invoke(PaymentRequest $request) {
        try {
            $result = $this->action->handle($request->payload());
             return response()->json([
                'status' => $result['status'],
                'message' => $result['message'],
                'data' => !empty($result['data']) ? $result['data'] : null
            ], $result['code']);
        } catch (\Exception $e) {
            dd($e);
            return response()->json([
                'status' => 'error',
                'message' => 'Payment processing failed: ' . $e->getMessage(),
            ], 500);
        }
    }
}
