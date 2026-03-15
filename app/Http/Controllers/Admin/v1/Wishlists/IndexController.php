<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Wishlists;

use App\Http\Resources\Admin\v1\Wishlists\WishlistCollection;
use App\Models\WishList;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;

final readonly class IndexController
{
    public function __invoke(Request $request): JsonResponse
    {
        $perPage = $request->input('per_page', 15);
        
        $wishlists = QueryBuilder::for(WishList::class)
            ->with(['user', 'post'])
            ->allowedFilters([
                'name',
                'is_active',
                'is_default',
                'user_id',
                'post_id',
            ])
            ->allowedSorts(['name', 'created_at', 'sort_order'])
            ->defaultSort('-created_at')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => new WishlistCollection($wishlists),
        ]);
    }
}

