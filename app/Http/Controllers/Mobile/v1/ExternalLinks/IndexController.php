<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mobile\v1\ExternalLinks;

use App\Http\Resources\Mobile\v1\ExternalLinks\ExternalLinkCollection;
use App\Models\ExternalLink;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final class IndexController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        $links = QueryBuilder::for(ExternalLink::class)
            ->allowedFilters([
                AllowedFilter::exact('is_active'),
                AllowedFilter::exact('is_default'),
                AllowedFilter::partial('title'),
                AllowedFilter::partial('source'),
                AllowedFilter::partial('channel_name'),
            ])
            ->where('is_active', true)
            ->defaultSort(['sort_order', '-created_at'])
            ->allowedSorts(['sort_order', 'created_at'])
            ->select(['id','title','link','source','channel_name','channel_url','is_default','sort_order','is_active','created_at','media_url','description','updated_at','author'])
            ->getEloquentBuilder()
            ->paginate(
                request()->get('per_page', config('app.pagination.limit', 10)),
                ['*'],
                'page',
                request()->get('page', 1),
            );

        return new JsonResponse(new ExternalLinkCollection($links));
    }
}
