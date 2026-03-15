<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Variants;

use App\Models\Variant;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedInclude;
use App\Http\Resources\Admin\v1\Variants\VariantCollection;

final class IndexController
{
    public function __invoke(Request $request): JsonResponse
    {
        $query = QueryBuilder::for(Variant::class)
            ->allowedFilters([
                AllowedFilter::callback('search', function ($q, $value): void {
                    $val = is_array($value) ? (string) ($value[0] ?? '') : (string) $value;
                    if ($val !== '') {
                        $q->where('name', 'like', "%{$val}%");
                    }
                }),
                AllowedFilter::callback('activated', function ($q, $value): void {
                    if ($value === null || $value === '') return;
                    $q->where('is_active', filter_var($value, FILTER_VALIDATE_BOOLEAN));
                }),
                AllowedFilter::callback('default', function ($q, $value): void {
                    if ($value === null || $value === '') return;
                    $q->where('is_default', filter_var($value, FILTER_VALIDATE_BOOLEAN));
                }),
                AllowedFilter::callback('trashed', function ($q, $value): void {
                    $bool = $value;
                    if ($bool == 'only') {
                        $q->onlyTrashed();
                    } elseif ($bool == 'with') {
                        $q->withTrashed();
                    } else {
                        $q->withoutTrashed();
                    }
                }),
                AllowedFilter::callback('model_ids', function ($q, $value): void {
                    $ids = is_array($value) ? $value : array_filter(array_map('trim', explode(',', (string)$value)));
                    if ($ids) {
                        $q->whereIn('model_id', $ids);
                    }
                }),
                AllowedFilter::callback('make_id', function ($q, $value): void {
                    $ids = is_array($value) ? $value : array_filter(array_map('trim', explode(',', (string)$value)));
                    if ($ids) {
                        $q->whereHas('vehicleModel', function ($mq) use ($ids) {
                            $mq->whereIn('make_id', $ids);
                        });
                    }
                }),
                AllowedFilter::callback('sub_category_ids', function ($q, $value): void {
                    $ids = is_array($value) ? $value : array_filter(array_map('trim', explode(',', (string)$value)));
                    if ($ids) {
                        $q->whereIn('sub_category_id', $ids);
                    }
                }),
                AllowedFilter::callback('status', function ($q, $value): void {
                    $vals = is_array($value) ? $value : array_filter(array_map('trim', explode(',', (string)$value)));
                    if ($vals) {
                        $q->whereIn('status', $vals);
                    }
                }),
                AllowedFilter::callback('launch_year', function ($q, $value): void {
                    $vals = is_array($value) ? $value : array_filter(array_map('trim', explode(',', (string)$value)));
                    if ($vals) {
                        $q->whereIn('launch_year', $vals);
                    }
                }),
                AllowedFilter::callback('price', function ($q, $value) use ($request): void {
                    $price = $request->input('filters.price', $request->input('filter.price', []));
                    $min = $price['min'] ?? null;
                    $max = $price['max'] ?? null;
                    if ($min !== null && $min !== '') {
                        $q->where('price', '>=', (float) $min);
                    }
                    if ($max !== null && $max !== '') {
                        $q->where('price', '<=', (float) $max);
                    }
                }),
            ])
            ->allowedIncludes([
                AllowedInclude::relationship('vehicleModel'),
                AllowedInclude::relationship('vehicleModel.make'),
                AllowedInclude::relationship('subCategory'),
            ])
            ->allowedSorts([
                'name', 'price', 'sort_order', 'created_at', 'updated_at'
            ]);

        // Apply sortby/order overrides
        $sortBy = $request->get('sortby');
        $order = strtolower((string) $request->get('order', 'asc')) === 'desc' ? 'desc' : 'asc';
        if ($sortBy && in_array($sortBy, ['title','name','price','sort_order','created_at','updated_at'], true)) {
            $sortColumn = $sortBy === 'title' ? 'name' : $sortBy;
            $query->getEloquentBuilder()->getQuery()->orders = null; // clear spatie default
            $query->getEloquentBuilder()->orderBy($sortColumn, $order);
        } else {
            $query->getEloquentBuilder()->orderByDesc('updated_at');
        }

        // Select fields if requested
        $select = $request->filled('fields') ? explode(',', (string) $request->get('fields')) : ['*'];
        $paginator = $query->select($select)->getEloquentBuilder()
        ->paginate(
            request()->get('per_page', config('app.pagination.limit')),
            ['*'],
            'page',
            request()->get('page', 1)
        );
        return new JsonResponse(new VariantCollection($paginator));
    }
}
