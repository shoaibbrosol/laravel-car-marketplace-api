<?php

namespace App\Traits;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\PaymentGateway;
use App\Models\SubscriptionProduct;
use App\Services\MediaService;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

trait OrderTrait
{
    public function create($data, $paymentGateway)
    {
        DB::beginTransaction();
        try {
            $customer = $this->getAuthenticatedCustomer();

            [$subTotal, $totalQuantity] = $this->calculateItemsTotals($data['items']);

            $processingFee = (float) ($paymentGateway->bank->processing_fee ?? 0);
            $discount = (float) ($data['discount'] ?? 0);
            $totalAmount = $this->calculateTotalAmount($subTotal, $discount, $processingFee);

            $this->validateTotals($subTotal, $discount, $totalAmount);

            $order = $this->createOrder(
                $customer->id,
                $this->generateOrderNumber(),
                $totalQuantity,
                $subTotal,
                $processingFee,
                $discount,
                $totalAmount,
            );

            $this->createOrderItems($order->id, $data['items'], $discount, $totalQuantity);

            $payment = $this->createPayment($order, $totalAmount, $paymentGateway->id, $data['transaction_number'] ?? null);

            if (!empty($data['images']) && $payment) {
                $files = MediaService::createFilePayload($data['images']);
                MediaService::createMedia($payment, 'payments', $files, Payment::class, false, [], false);
            }

            DB::commit();
            return $order;
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    private function getAuthenticatedCustomer()
    {
        $customer = Auth::user();
        if (! $customer) {
            throw new Exception('Customer not authenticated');
        }

        return $customer;
    }

    private function findProductBySlug(string $slug): SubscriptionProduct
    {
        $item = SubscriptionProduct::where('slug', $slug)->first();

        if (! $item) {
            throw new Exception("Item with slug '{$slug}' not found");
        }

        return $item;
    }

    private function calculateItemsTotals(array $items): array
    {
        $subTotal = 0;
        $totalQuantity = 0;

        foreach ($items as $itemData) {
            $item = $this->findProductBySlug((string) ($itemData['item_slug'] ?? ''));
            $quantity = $itemData['quantity'] ?? $item->quantity ?? 1;

            $subTotal += $item->price * $quantity;
            $totalQuantity += $quantity;
        }

        return [$subTotal, $totalQuantity];
    }

    private function calculateTotalAmount(float $subTotal, float $discount, float $processingFee): float
    {
        return ($subTotal - $discount) * (1 + $processingFee / 100);
    }

    private function validateTotals(float $subTotal, float $discount, float $totalAmount): void
    {
        if ($totalAmount < 0) {
            throw new Exception('Total amount cannot be less than 0. Please check discount and item prices');
        }

        if (0.0 === $totalAmount && $subTotal > 0.0) {
            throw new Exception('Total amount must be greater than 0. Please check discount and item prices');
        }

        if ($discount > $subTotal) {
            throw new Exception('Discount cannot be greater than subtotal');
        }
    }

    private function createOrder(
        int $customerId,
        string $orderNumber,
        int $quantity,
        float $subTotal,
        float $processingFee,
        float $discount,
        float $totalAmount,
    ): Order {
        return Order::create([
            'customer_id' => $customerId,
            'order_number' => $orderNumber,
            'quantity' => $quantity,
            'sub_total' => $subTotal,
            'processing_fee' => $processingFee,
            'discount' => $discount,
            'total_amount' => $totalAmount,
            'status' => 'pending',
        ]);
    }

    private function createOrderItems(int $orderId, array $items, float $discount, int $totalQuantity): void
    {
        foreach ($items as $itemData) {
            $item = $this->findProductBySlug((string) ($itemData['item_slug'] ?? ''));

            $objectableType = (string) ($itemData['objectable_type'] ?? $item->objectable_type ?? '');
            if ('' === $objectableType) {
                throw new Exception("Item '{$item->slug}' does not have an objectable type defined");
            }

            $quantity = $itemData['quantity'] ?? $item->quantity ?? 1;
            $price = $item->price;
            $itemSubTotal = $price * $quantity;
            $itemDiscount = ($discount / $totalQuantity) * $quantity;
            $itemTotal = $itemSubTotal - $itemDiscount;

            $metaData = [
                'subscription_product' => $item->toArray(),
                'objectable' => [
                    'id' => $itemData['objectable_id'] ?? null,
                    'type' => $objectableType,
                ],
            ];

            OrderItem::create([
                'order_id' => $orderId,
                'subscription_product_id' => $item->id,
                'objectable_id' => $itemData['objectable_id'],
                'objectable_type' => $objectableType,
                'quantity' => $quantity,
                'price' => $price,
                'sub_total' => $itemSubTotal,
                'discount' => $itemDiscount,
                'total_amount' => $itemTotal,
                'meta_data' => $metaData,
            ]);
        }
    }

    private function createPayment(Order $order, float $totalAmount, int $paymentGatewayId, $transactionNumber): Payment
    {
        return $order->payments()->create([
            'amount' => $totalAmount,
            'status' => 'pending',
            'transaction_number' => ! empty($transactionNumber) ? $transactionNumber : null,
            'payment_gateway_id' => $paymentGatewayId,
            'order_id' => $order->id,
        ]);
    }

    private function generateOrderNumber()
    {
        return 'ORD-' . strtoupper(uniqid());
    }
}
