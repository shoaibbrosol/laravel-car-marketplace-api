<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Faqs;

use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Http\Resources\Admin\v1\Faqs\FaqCollection;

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
            ->allowedSorts(['is_default','sort_order', 'created_at'])
            ->defaultSort(['-is_default','sort_order'])
            ->select($request->filled('fields') ? explode(',', (string) $request->fields) : ['*'])
            ->getEloquentBuilder()
            ->paginate(
                request()->get('per_page', config('app.pagination.limit', 10)),
                ['*'],
                'page',
                request()->get('page', 1)
            );

        return new JsonResponse(new FaqCollection($faqs));
    }
}
