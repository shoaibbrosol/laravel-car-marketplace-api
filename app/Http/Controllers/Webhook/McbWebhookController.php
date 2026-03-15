<?php

declare(strict_types=1);

namespace App\Http\Controllers\Webhook;

use App\Actions\Admin\v1\Orders\UpdatePaymentStatusAction;
use App\Models\Order;
use App\Models\Payment;
use App\Services\PaymentServices\MCBBankService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

final class McbWebhookController
{
    public function __construct(
        private readonly UpdatePaymentStatusAction $updatePaymentStatus,
        private readonly MCBBankService $mcbService,
    ) {}

    /**
     * Handle MCB webhook notifications
     */
    public function handle(Request $request): JsonResponse
    {
        try {
            $payload = $request->all();
            Log::info('MCB Webhook Received', [
                'payload' => $payload,
                'headers' => $request->headers->all(),
            ]);

            // Extract transaction info
            $transactionId = $payload['transaction']['id'] ?? null;
            $orderNumber = $payload['order']['id'] ?? null;
            $result = $payload['result'] ?? 'UNKNOWN';

            if ( ! $transactionId || ! $orderNumber) {
                Log::error('MCB Webhook: Missing transaction or order ID', [
                    'payload' => $payload,
                ]);
                return response()->json(['status' => 'error', 'message' => 'Invalid payload'], 400);
            }

            // Find the order
            $order = Order::where('order_number', $orderNumber)->first();
            if ( ! $order) {
                Log::error('MCB Webhook: Order not found', [
                    'order_number' => $orderNumber,
                ]);
                return response()->json(['status' => 'error', 'message' => 'Order not found'], 404);
            }

            // Check transaction status
            $status = $this->mcbService->checkStatus($transactionId);

            if ('SUCCESS' === $status->status || 'SUCCESS' === $result) {
                $this->markOrderAsPaid($order, $transactionId, $payload);

                Log::info('MCB Payment Success', [
                    'order_number' => $orderNumber,
                    'transaction_id' => $transactionId,
                ]);

                return response()->json(['status' => 'success']);
            }

            return response()->json(['status' => 'received']);

        } catch (Throwable $e) {
            Log::error('MCB Webhook Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json(['status' => 'error', 'message' => 'Internal error'], 500);
        }
    }

    /**
     * Success page redirect handler
     */
    public function success(Request $request): JsonResponse
    {

        $sessionId = $request->get('session_id');
        $orderNumber = $request->get('order_number');
        $transactionId = (string) ($request->get('transaction_id') ?? $request->get('transactionId') ?? '');

        if ( ! $sessionId || ! $orderNumber) {
            return response()->json([
                'success' => false,
                'message' => 'Missing session_id or order_number',
                'data' => [
                    'session_id' => $sessionId,
                    'order_number' => $orderNumber,
                ],
            ], 400);
        }

        // Find order and check payment status
        $order = Order::where('order_number', $orderNumber)->first();
        if ( ! $order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found',
                'data' => ['order_number' => $orderNumber],
            ], 404);
        }

        // Check if payment is already processed
        $payment = $order->payments()->where('status', 'paid')->first();
        if ($payment) {
            return response()->json([
                'success' => true,
                'message' => 'Payment already completed',
                'data' => [
                    'order_number' => $orderNumber,
                    'status' => 'completed',
                    'payment_id' => $payment->id,
                ],
            ]);
        }
        // Try to verify with MCB (only if we have an actual MCB transaction id)
        try {
            $payment = $order->payments()->latest()->first();
            $verifyTransactionId = $transactionId;
            if ('' === $verifyTransactionId && $payment && $payment->transaction_number && false === str_starts_with((string) $payment->transaction_number, 'TXN_')) {
                $verifyTransactionId = (string) $payment->transaction_number;
            }

            if ('' !== $verifyTransactionId) {
                $status = $this->mcbService->checkStatus($verifyTransactionId);
                if ('SUCCESS' === $status?->status) {
                    $this->markOrderAsPaid($order, $verifyTransactionId, (array) $status?->response);

                    return response()->json([
                        'success' => true,
                        'message' => 'Payment completed successfully',
                        'data' => [
                            'order_number' => $orderNumber,
                            'status' => 'completed',
                            'transaction_id' => $verifyTransactionId,
                            'payment_id' => $payment->id,
                        ],
                    ]);
                }
            }
        } catch (Throwable $e) {
            Log::error('MCB Status Check Failed', [
                'error' => $e->getMessage(),
                'order_number' => $orderNumber,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Payment pending or failed',
            'data' => [
                'order_number' => $orderNumber,
                'status' => 'pending',
            ],
        ]);
    }

    private function markOrderAsPaid(Order $order, string $transactionId, array $mcbResponse): void
    {
        // Update payment record
        $payment = $order->payments()->latest()->first();
        if ($payment) {
            $payment->update([
                'transaction_number' => $transactionId,
                'success_response' => json_encode($mcbResponse),
                'paid_at' => now(),
            ]);
        }

        $this->updatePaymentStatus->handle(
            orderId: (int) $order->id,
            status: 'paid',
        );

        // Trigger any post-payment actions
        // (e.g., send confirmation email, update inventory, etc.)
    }
}
