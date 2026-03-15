<?php

namespace App\Http\Controllers\Admin\v1\Payments\Auctions;

use App\Actions\Admin\v1\Payments\Auctions\ChangePaymentStatusAction;
use App\Http\Requests\Admin\v1\Payments\Auctions\PaymentStatusRequest;

final readonly class ChangePaymentStatusController
{
    public function __construct(private readonly ChangePaymentStatusAction $action)
    {
        
    }
    public function __invoke(PaymentStatusRequest $request)
    {
        try {
            $payment = $this->action->handle(
                payload: $request->payload()
            );

            return response()->json([
                'success' => true,
                'message' => 'Payment status changed successfully.',
                'data' => null,
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to perform this action.',
            ], 403);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
