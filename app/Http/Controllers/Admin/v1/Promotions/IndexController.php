<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Promotions;

use App\Models\Promotion;
use Illuminate\Http\Request;
use App\Http\Resources\Admin\v1\Promotions\PromotionCollection;
use Spatie\QueryBuilder\AllowedInclude;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;
use Symfony\Component\HttpFoundation\JsonResponse;

final readonly class IndexController
{
    public function __invoke(Request $request): JsonResponse
    {
        $promotions = QueryBuilder::for(Promotion::class)
            ->allowedFilters([
                AllowedFilter::callback('search', function ($query, $value): void {
                    $val = is_array($value) ? (string) ($value[0] ?? '') : (string) $value;
                    if ($val !== '') {
                        $query->where(function ($w) use ($val) {
                            $w->where('title', 'like', "%{$val}%")
                              ->orWhere('descriptions', 'like', "%{$val}%");
                        });
                    }
                }),
                AllowedFilter::exact('status'),
                AllowedFilter::exact('platform'),
                AllowedFilter::exact('attachment_type'),
                AllowedFilter::trashed(),
                AllowedFilter::callback('is_active', function ($query, $value): void {
                    $raw = is_array($value) ? ($value[0] ?? null) : $value;
                    $bool = filter_var($raw, FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE);
                    if ($bool !== null) {
                        $query->where('status', $bool ? 'active' : 'inactive');
                    }
                }),
                AllowedFilter::callback('valid_till', function ($query, $value): void {
                    $val = is_array($value) ? (string) ($value[0] ?? '') : (string) $value;
                    if ($val !== '') {
                        $query->whereDate('valid_till', '=', $val);
                    }
                }),
            ])
            ->allowedSorts(['title', 'created_at', 'updated_at', 'id', 'valid_till'])
            ->allowedIncludes([
                AllowedInclude::relationship('attachments'),
                AllowedInclude::relationship('platform'),
            ])
            ->defaultSort('-id')
            ->select($request->filled('fields') ? explode(',', $request->fields) : ['*'])
            ->orderBy('updated_at', 'desc')
            ->getEloquentBuilder()
            ->paginate(
                request()->get('per_page', config('app.pagination.limit', 10)),
                ['*'],
                'page',
                request()->get('page', 1)
            );

        return new JsonResponse(new PromotionCollection($promotions));
    }
}
