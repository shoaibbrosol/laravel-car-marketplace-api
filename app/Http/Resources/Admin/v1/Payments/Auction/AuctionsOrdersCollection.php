<?php

namespace App\Http\Resources\Admin\v1\Payments\Auction;

use App\Models\AuctionSheetDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class AuctionsOrdersCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
   public function toArray(Request $request): array
{
    $data = [];
    $start = $end = $prev_start = $prev_end = null;

    if ($request->dates) {
        [$start, $end] = explode(',', $request->dates);
        $start = Carbon::parse(trim($start))->startOfDay();
        $end   = Carbon::parse(trim($end))->endOfDay();

        $diff = $start->diffInDays($end) + 1;
        $prev_end = (clone $start)->subDay()->endOfDay();
        $prev_start = (clone $prev_end)->subDays($diff - 1)->startOfDay();

    } else {
        switch ($request->duration) {
            case 'today':
                $start = Carbon::today();
                $end   = Carbon::today()->endOfDay();
                $prev_start = Carbon::yesterday()->startOfDay();
                $prev_end   = Carbon::yesterday()->endOfDay();
                break;

            case 'week':
                $start = Carbon::now()->startOfWeek();
                $end   = Carbon::now()->endOfWeek();
                $prev_start = Carbon::now()->subWeek()->startOfWeek();
                $prev_end   = Carbon::now()->subWeek()->endOfWeek();
                break;

            case 'month':
                $start = Carbon::now()->startOfMonth();
                $end   = Carbon::now()->endOfMonth();
                $prev_start = Carbon::now()->subMonth()->startOfMonth();
                $prev_end   = Carbon::now()->subMonth()->endOfMonth();
                break;
        }
    }

    $base = AuctionSheetDetail::query()
        ->whereNotNull('chassis_number')
        ->whereNotNull('auction_id');

    $current = (clone $base);
    if ($start && $end) {
        $current->whereBetween('created_at', [$start, $end]);
    }

    $previous = (clone $base);
    if ($prev_start && $prev_end) {
        $previous->whereBetween('created_at', [$prev_start, $prev_end]);
    }

    $total_orders = (clone $current)->count();
    $approved_orders = (clone $current)->whereIn('status', ['completed','approved'])->count();
    $pending_orders = (clone $current)->whereIn('status', ['pending', 'opened'])->count();
    $cancelled_orders = (clone $current)->whereIn('status', ['cancelled','rejected'])->count();

    $prev_total_orders = (clone $previous)->count();
    $prev_approved_orders = (clone $previous)->whereIn('status', ['completed','approved'])->count();
    $prev_pending_orders = (clone $previous)->whereIn('status', ['pending', 'opened'])->count();
    $prev_cancelled_orders = (clone $previous)->whereIn('status', ['cancelled','rejected'])->count();

    foreach ($this->collection as $key => $object) {

        $order_id =
        $transaction_number =
        $payment_status =
        $amount =
        $payment_method =
        $order_status =
        $payment_id = null;

        if ($object->order_item && $object->order_item->order) {

            $order = $object->order_item->order;

            $order_id = $order->id;
            $amount = $order->total_amount;
            $order_status = $order->status;

            if ($order->payments?->count()) {
                $payment = $order->payments->sortByDesc('id')->first();
                $transaction_number = $payment->transaction_number;
                $payment_status = $payment->status;
                $payment_id = $payment->id;
            }

            if ($order->paymentGateway) {
                $payment_method = $order->paymentGateway->name;
            }
        }

        $data[$key] = [
            'id' => $object->id,
            'auction_sheet_id' => $object->auction_sheet_id,
            'name' => $object->name,
            'email' => $object->email,
            'phone_number' => $object->phone_number,
            'chassis_number' => $object->chassis_number,
            'status' => $order_status ?? $object->status,
            'order_time' => Carbon::parse($object->created_at)->format('d M Y, h:iA'),
            'created_at' => Carbon::parse($object->created_at)->format('d M Y, h:iA'),
            'order_id' => $order_id,
            'is_quota' => $object->is_quota,
            'payment_id' => $payment_id,
            'order_number' => $object->order_number,
            'transaction_number' => $transaction_number,
            'payment_status' => $payment_status,
            'amount' => $amount ?? 'N/A',
            'seller_type' => $object->seller_type,
            'on_behalf' => !empty($object->behalf) ? $object->behalf->sale_agent->name : 'N/A',
            'payment_method' => $payment_method ?? 'N/A',
            'download_url' => ($payment_status === 'paid' || $object->is_quota) && $object->auction_id
                ? route('download-auction-report', [
                    'chassis_no' => $object->chassis_number,
                    'auction_id' => $object->auction_id
                ])
                : null
        ];
    }

    return [
        'data' => $data,

        'total_orders' => $total_orders,
        'approved_orders' => $approved_orders,
        'pending_orders' => $pending_orders,
        'cancelled_orders' => $cancelled_orders,

        'prev_total_orders' => $prev_total_orders,
        'prev_approved_orders' => $prev_approved_orders,
        'prev_pending_orders' => $prev_pending_orders,
        'prev_cancelled_orders' => $prev_cancelled_orders,

        'links' => [
            'next' => $this->nextPageUrl(),
            'prev' => $this->previousPageUrl(),
        ],
        'meta' => [
            'current_page' => $this->currentPage(),
            'per_page' => $this->perPage(),
            'has_more_pages' => $this->hasMorePages(),
            'last_page' => $this->lastPage(),
            'total' => $this->total(),
        ],
    ];
}

}
