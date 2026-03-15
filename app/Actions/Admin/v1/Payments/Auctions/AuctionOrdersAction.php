<?php

namespace App\Actions\Admin\v1\Payments\Auctions;

use App\Models\AuctionSheetDetail;
use Carbon\Carbon;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedInclude;
use Spatie\QueryBuilder\QueryBuilder;

final readonly class AuctionOrdersAction
{
    public function handle($payload)
    {
        $start = $end = null;
        if (!empty($payload['dates'])) {
            [$start, $end] = explode(',', $payload['dates']);

            $start = Carbon::parse(trim($start))->startOfDay();
            $end   = Carbon::parse(trim($end))->endOfDay();
        } else {
            if ($payload['duration'] == 'today') {
                $start = Carbon::now()->startOfDay();
                $end = Carbon::now()->endOfDay();
            } else if ($payload['duration'] == 'week') {
                $start = Carbon::now()->startOfWeek();
                $end = Carbon::now()->endOfWeek();
            } else if ($payload['duration'] == 'month') {
                $start = Carbon::now()->startOfMonth();
                $end = Carbon::now()->endOfMonth();
            }
        }

        $orders = QueryBuilder::for(AuctionSheetDetail::class)
            ->allowedFilters([
                AllowedFilter::callback('name', function ($query, $value) {
                    $query->where(function ($q) use ($value) {
                        $q->where('name', 'like', "%{$value}%")
                            ->orWhere('chassis_number', 'like', "%{$value}%");
                    });
                }),
                AllowedFilter::callback('order_status', function ($query, $value) {
                    // $query->whereHas('order_item.order', function ($q) use ($value) {
                        // $q->where('status', $value);
                    // })
                    $query->Where('status', $value);
                }),
                AllowedFilter::callback('payment_method', function ($query, $value) {
                    $query->whereHas('order_item.order.paymentGateway', function ($q) use ($value) {
                        $q->where('slug', $value);
                    });
                }),
                AllowedFilter::callback('payment_status', function ($query, $value) {
                    $query->whereHas('order_item.order', function ($q) use ($value) {
                        $q->where('payment_status', $value);
                    });
                }),
                AllowedFilter::callback('sale_agent', function ($query, $value) {
                    $query->whereHas('behalf.sale_agent', function ($q) use ($value) {
                        $q->where('id', $value);
                    });
                }),
            ])
            ->allowedIncludes([
                AllowedInclude::relationship('order_item.order.payments'),
                AllowedInclude::relationship('order_item.order.paymentGateway'),
            ])
            ->allowedSorts([
                'order_number',
                'created_at',
                'name'
            ])
            ->select('*')
            ->with(['auctionSheet', 'behalf.sale_agent'])
            ->whereNotNull('auction_id')
            ->whereNotNull('chassis_number')
            ->when($start && $end, function ($q) use ($start, $end) {
                return $q->whereBetween('created_at', [$start, $end]);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(
                !empty($payload['per_page']) ? $payload['per_page'] : config('app.pagination.limit', 10),
                ['*'],
                'page',
                !empty($payload['page']) ? $payload['page'] : 1
            );

        return $orders;
    }
}
