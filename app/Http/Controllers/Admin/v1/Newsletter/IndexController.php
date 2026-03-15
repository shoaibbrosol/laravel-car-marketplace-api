<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Newsletter;

use App\Models\NewsletterSubscription;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final class IndexController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        $perPage = (int) ($request->integer('per_page') ?: 15);

        $data = QueryBuilder::for(NewsletterSubscription::class)
            ->allowedFilters([
                AllowedFilter::partial('email'),
                AllowedFilter::exact('source'),
                AllowedFilter::exact('is_active'),
                AllowedFilter::exact('user_id'),
                AllowedFilter::callback('from', function ($query, $value): void {
                    if ( ! empty($value)) {
                        $query->whereDate('subscribed_at', '>=', $value);
                    }
                }),
                AllowedFilter::callback('to', function ($query, $value): void {
                    if ( ! empty($value)) {
                        $query->whereDate('subscribed_at', '<=', $value);
                    }
                }),
            ])
            ->allowedSorts(['id', 'email', 'subscribed_at'])
            ->defaultSort('-id')
            ->paginate($perPage)
            ->appends($request->query());

        return response()->json($data);
    }
}
