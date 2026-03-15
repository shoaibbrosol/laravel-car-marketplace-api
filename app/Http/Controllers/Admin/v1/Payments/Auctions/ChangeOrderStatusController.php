<?php

namespace App\Http\Controllers\Admin\v1\Payments\Auctions;

use App\Actions\Admin\v1\Payments\Auctions\ChangeOrderStatusAction;
use App\Http\Requests\Admin\v1\Payments\Auctions\OrderStatusRequest;

final readonly class ChangeOrderStatusController
{
    public function __construct(private readonly ChangeOrderStatusAction $action)
    {
        
    }
    public function __invoke(OrderStatusRequest $request)
    {
        try {
            $payment = $this->action->handle(
                payload: $request->payload()
            );

            return response()->json([
                'success' => true,
                'message' => 'Order status changed successfully.',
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
