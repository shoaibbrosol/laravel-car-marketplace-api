<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mobile\v1\Wishlists;

use App\Http\Requests\Admin\v1\Wishlists\StoreRequest;
use App\Actions\Admin\v1\Wishlists\CreateWishlistAction;
use App\Http\Resources\Admin\v1\Wishlists\WishlistResource;
use Illuminate\Http\JsonResponse;

final readonly class StoreController
{
    public function __construct(
        private CreateWishlistAction $createWishlist,
    ) {}

    public function __invoke(StoreRequest $request): JsonResponse
    {
        try {
            $wishlist = $this->createWishlist->handle(
                payload: $request->payload(),
            );

            return response()->json([
                'success' => true,
                'message' => 'Wishlist item created successfully.',
                'data' => new WishlistResource($wishlist->load(['user', 'post'])),
            ], 201);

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
                    'trace' => $e->getTrace(),
                ] : null,
            ], 500);
        }
    }
}
