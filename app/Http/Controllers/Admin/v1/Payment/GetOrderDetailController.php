<?php

namespace App\Http\Controllers\Admin\v1\Payment;

use App\Actions\Admin\v1\Payments\GetOrderDetailsAction;
use App\Http\Requests\Admin\v1\Payment\GetOrderDetailsRequest;

final readonly class GetOrderDetailController
{
    public function __construct(private GetOrderDetailsAction $action)
    {
    }
    public function __invoke(GetOrderDetailsRequest $request) {
        try {
            $result = $this->action->handle($request->payload());
             return response()->json([
                'status' => $result['status'],
                'message' => $result['message'],
                'data' => $result['data']
            ], $result['code']);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Payment processing failed: ' . $e->getMessage(),
            ], 500);
        }
    }
}
