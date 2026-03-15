<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mobile\v1\Faqs;

use App\Http\Resources\Client\v1\FaqResource;
use App\Models\Faq;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final class IndexController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        $faqs = QueryBuilder::for(Faq::class)
            ->allowedFilters([
                AllowedFilter::exact('is_active'),
                AllowedFilter::exact('is_default'),
                AllowedFilter::partial('question'),
            ])
            ->defaultSort(['-is_default','sort_order'])
            ->allowedSorts(['is_default','sort_order', 'created_at'])
            ->where('is_active', true)
            ->select(['id','question','answer','sort_order','is_active','is_default','created_at'])
            ->getEloquentBuilder()
            ->paginate(
                request()->get('per_page', config('app.pagination.limit', 10)),
                ['*'],
                'page',
                request()->get('page', 1)
            );

        return new JsonResponse([
            'data' => FaqResource::collection($faqs),
            'meta' => [
                'current_page' => $faqs->currentPage(),
                'per_page' => $faqs->perPage(),
                'total' => $faqs->total(),
            ],
        ]);
    }
}
