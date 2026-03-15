<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\Wishlists;

use App\Http\Resources\Admin\v1\Wishlists\WishlistResource;
use App\Models\WishList;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final readonly class ShowController
{
    public function __invoke(Request $request, string $id): JsonResponse
    {
        $wishlist = WishList::where('ulid', $id)
            ->with(['user', 'post'])
            ->first();

        if (!$wishlist) {
            throw new NotFoundHttpException('Wishlist item not found.');
        }

        return response()->json([
            'success' => true,
            'data' => new WishlistResource($wishlist),
        ]);
    }
}
