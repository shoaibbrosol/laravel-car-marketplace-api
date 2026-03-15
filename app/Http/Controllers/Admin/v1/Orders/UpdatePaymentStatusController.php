<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Orders;

use App\Actions\Admin\v1\Orders\UpdatePaymentStatusAction;
use App\Http\Requests\Admin\v1\Orders\UpdatePaymentStatusRequest;
use App\Http\Resources\Admin\v1\Orders\OrderResource;
use Illuminate\Validation\ValidationException;
use Throwable;

final readonly class UpdatePaymentStatusController
{
    public function __construct(private UpdatePaymentStatusAction $action) {}

    public function __invoke(UpdatePaymentStatusRequest $request)
    {
        try {
            $validated = $request->validated();

            $order = $this->action->handle(
                orderId: (int) $validated['order_id'],
                status: isset($validated['status']) ? (string) $validated['status'] : null,
                paymentStatus: isset($validated['payment_status']) ? (string) $validated['payment_status'] : null,
            );

            return response()->json([
                'success' => true,
                'message' => 'Order payment status updated successfully.',
                'data' => OrderResource::make($order->load(['payments.paymentGateway', 'orderItems', 'customer'])),
            ], 201);
        } catch (Throwable $e) {
            throw ValidationException::withMessages([
                'order' => [$e->getMessage()],
            ]);
        }
    }
}
