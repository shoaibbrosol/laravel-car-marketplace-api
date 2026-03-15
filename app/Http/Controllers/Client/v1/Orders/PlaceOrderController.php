<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\Orders;

use App\Actions\Client\v1\Orders\PlaceOrderAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Client\v1\Orders\PlaceOrderRequest;
use App\Services\PaymentServices\JazzCashService;
use App\Services\PaymentServices\MCBBankService;
use Illuminate\Validation\ValidationException;
use stdClass;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

final class PlaceOrderController extends Controller
{
    public function __construct(
        private readonly PlaceOrderAction $placeOrder,
        private readonly JazzCashService $jazzCash,
        private readonly MCBBankService $mcb,
    ) {}

    public function __invoke(PlaceOrderRequest $request)
    {
        try {
            if ('jazz-cash' === $request->input('payment_method')) {
                return $this->jazzCash->storeOrder($request);
            }

            if ('mcb' === $request->input('payment_method')) {
                $order = $this->placeOrder->handle(
                    userId: (int) auth()->id(),
                    payload: $request->validated(),
                );

                $mcbOrder = new stdClass();
                $mcbOrder->order_number = $order->order_number;
                $mcbOrder->total = (float) $order->total_amount;

                $gatewayResponse = $this->mcb->sendTransaction($mcbOrder);

                $payment = $order->payments()->latest()->first();
                if ($payment) {
                    $payment->update([
                        'transaction_number' => $gatewayResponse->transactionId ?? null,
                        'success_response' => json_encode($gatewayResponse),
                    ]);
                }

                $sessionId = $gatewayResponse->response->session['id'] ?? null;
                $sessionVersion = $gatewayResponse->response->session['version'] ?? null;

                return response()->json([
                    'success' => true,
                    'message' => 'Payment initialized',
                    'data' => [
                        'order' => $order->load(['orderItems', 'payments.paymentGateway']),
                        'mcb' => [
                            'session_id' => $sessionId,
                            'version' => $sessionVersion,
                            'order_number' => $order->order_number,
                            'url' => route('mcb-payment-endpoint', [
                                'session_id' => $sessionId,
                                'order_number' => $order->order_number,
                                'version' => $sessionVersion,
                            ]),
                        ],
                    ],
                ], Response::HTTP_OK);
            }

            $order = $this->placeOrder->handle(
                userId: (int) auth()->id(),
                payload: $request->validated(),
            );

            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully',
                'data' => $order,
            ], Response::HTTP_CREATED);
        } catch (Throwable $e) {
            throw ValidationException::withMessages([
                'items' => [$e->getMessage()],
            ]);
        }
    }
}
