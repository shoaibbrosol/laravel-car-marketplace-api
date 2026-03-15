<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Posts;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Carbon;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedInclude;
use Spatie\QueryBuilder\QueryBuilder;
use Symfony\Component\HttpFoundation\JsonResponse;

final class IndexController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        $dateFrom = $request->date_from ? Carbon::parse((string) $request->date_from)->startOfDay() : Carbon::now()->subDays(30)->startOfDay();
        $dateTo   = $request->date_to ? Carbon::parse((string) $request->date_to)->endOfDay() : Carbon::now()->endOfDay();

        $posts = QueryBuilder::for(Post::class)
            ->allowedFilters([
                AllowedFilter::partial('name'),
                AllowedFilter::exact('is_active'),
                AllowedFilter::exact('year'),
                AllowedFilter::exact('area_id'),
                AllowedFilter::exact('color'),
                AllowedFilter::exact('status'),
                AllowedFilter::exact('ad_type'),
                AllowedFilter::exact('seller_type'),
                AllowedFilter::callback('make_id', function ($q, $value): void {
                    $id = is_array($value) ? ($value[0] ?? null) : $value;
                    if ($id) {
                        $q->whereHas('variant.vehicleModel.make', fn($qq) => $qq->where('id', (int) $id));
                    }
                }),
                AllowedFilter::callback('model_id', function ($q, $value): void {
                    $id = is_array($value) ? ($value[0] ?? null) : $value;
                    if ($id) {
                        $q->whereHas('variant.vehicleModel', fn($qq) => $qq->where('id', (int) $id));
                    }
                }),
                AllowedFilter::callback('sale_agent', function ($query, $value) {
                    $query->whereHas('behalf.sale_agent', function ($q) use ($value) {
                        $q->where('id', $value);
                    });
                }),
                AllowedFilter::exact('variant_id'),
                AllowedFilter::callback('search', function ($q, $value): void {
                    $v = is_array($value) ? ($value[0] ?? '') : (string) $value;
                    if ('' !== $v) {
                        $like = '%' . str_replace('%', '\\%', $v) . '%';
                        $q->where(function ($qq) use ($like): void {
                            $qq->where('name', 'like', $like)
                                ->orWhere('description', 'like', $like)
                                ->orWhere('reference_id', 'like', $like)
                                ->orWhere('phone_number', 'like', $like)
                                ->orWhere('whatsapp_no', 'like', $like)
                                ->orWhereHas('user', fn($u) => $u->where('name', 'like', $like)->orWhere('email', 'like', $like))
                                ->orWhereHas('variant', fn($v) => $v->where('name', 'like', $like))
                                ->orWhereHas('variant.vehicleModel', fn($m) => $m->where('name', 'like', $like))
                                ->orWhereHas('variant.vehicleModel.make', fn($mk) => $mk->where('name', 'like', $like));
                        });
                    }
                }),
                AllowedFilter::trashed(),
            ])
            ->allowedIncludes([
                AllowedInclude::relationship('variant'),
                AllowedInclude::relationship('variant.vehicleModel'),
                AllowedInclude::relationship('variant.vehicleModel.make'),
                AllowedInclude::relationship('variant.variantAttributeValues'),
                AllowedInclude::relationship('featureMedia'),
                AllowedInclude::relationship('area'),
                AllowedInclude::relationship('user'),
            ])
            // Always include area and its city details
            ->with(['area.city', 'behalf.sale_agent'])
            ->allowedSorts(['reference_id','created_at','updated_at','price','status','ad_type','name'])
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->select((function () use ($request): array {
                if (! $request->filled('fields')) {
                    return ['*'];
                }

                $fields = array_values(array_filter(array_map('trim', explode(',', (string) $request->fields))));
                if (in_array('*', $fields, true)) {
                    return ['*'];
                }

                foreach (['auction_url', 'inspection_url'] as $col) {
                    if (! in_array($col, $fields, true)) {
                        $fields[] = $col;
                    }
                }

                return $fields;
            })())
            ->orderByDesc('created_at')
            ->paginate(
                (int) $request->get('per_page', config('app.pagination.limit', 10)),
                ['*'],
                'page',
                (int) $request->get('page', 1),
            );

        return new JsonResponse([
            'data' => $posts->items(),
            'meta' => [
                'current_page' => $posts->currentPage(),
                'per_page' => $posts->perPage(),
                'total' => $posts->total(),
                'last_page' => $posts->lastPage(),
            ],
        ]);
    }
}
