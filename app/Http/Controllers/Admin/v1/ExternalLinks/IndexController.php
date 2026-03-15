<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\ExternalLinks;

use App\Models\ExternalLink;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedFilter;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Http\Resources\Admin\v1\ExternalLinks\ExternalLinkCollection;

final class IndexController
{
    public function __invoke(Request $request): JsonResponse
    {
        $links = QueryBuilder::for(ExternalLink::class)
            ->allowedFilters([
                AllowedFilter::exact('is_active'),
                AllowedFilter::partial('title'),
                AllowedFilter::partial('source'),
                AllowedFilter::partial('channel_name'),
                AllowedFilter::partial('channel_url'),
                AllowedFilter::trashed(),
            ])
            ->allowedSorts([
                'title',
                'is_active',
                'sort_order',
                'created_at',
                'updated_at',
            ])
            ->select($request->filled('fields') ? explode(',', $request->fields) : ['*'])
            ->orderBy('sort_order')
            ->orderBy('created_at', 'desc')
            ->getEloquentBuilder()
            ->paginate(
                request()->get('per_page', config('app.pagination.limit', 10)),
                ['*'],
                'page',
                request()->get('page', 1)
            );

        return new JsonResponse(new ExternalLinkCollection($links));
    }
}
