<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\Wishlists;

use App\Http\Resources\Admin\v1\Wishlists\WishlistCollection;
use App\Models\WishList;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedInclude;
use Spatie\QueryBuilder\QueryBuilder;

final readonly class IndexController
{
    public function __invoke(Request $request): JsonResponse
    {
        $perPage = $request->input('per_page', 10);
        
        $wishlists = QueryBuilder::for(WishList::class)
            ->with(['user', 'post'])
            ->allowedFilters([
                AllowedFilter::callback('search', function ($query, $value) {
                    $query->whereHas('post.variant', function ($q) use ($value) {
                        $q->where('name', 'like', "%{$value}%");
                    });
                }),
            ])
            ->whereHas('post')
            ->allowedIncludes(['user','post.media', 'post.variant' , 'post.medias'])
            ->allowedSorts(['name', 'created_at', 'sort_order'])
            ->defaultSort('-created_at')
            ->where('user_id', auth()->user()->id)
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => new WishlistCollection($wishlists),
        ]);
    }
}

