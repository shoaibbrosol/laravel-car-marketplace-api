<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\Wishlists;

use App\Http\Requests\Admin\v1\Wishlists\UpdateRequest;
use App\Actions\Admin\v1\Wishlists\UpdateWishlistAction;
use App\Http\Resources\Admin\v1\Wishlists\WishlistResource;
use App\Models\WishList;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final readonly class UpdateController
{
    public function __construct(
        private UpdateWishlistAction $updateWishlist,
    ) {}

    public function __invoke(UpdateRequest $request, string $id): JsonResponse
    {
        try {
            $wishlist = WishList::where('ulid', $id)->first();

            if (!$wishlist) {
                throw new NotFoundHttpException('Wishlist item not found.');
            }

            $wishlist = $this->updateWishlist->handle(
                wishlist: $wishlist,
                payload: $request->payload(),
            );

            return response()->json([
                'success' => true,
                'message' => 'Wishlist item updated successfully.',
                'data' => new WishlistResource($wishlist->load(['user', 'post'])),
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => collect($e->errors())->flatten()->first(),
                'errors' => $e->errors(),
            ], 422);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to perform this action.',
            ], 403);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'error' => config('app.debug') ? [
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                ] : null,
            ], 500);
        }
    }
}
