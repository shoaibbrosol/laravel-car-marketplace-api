<?php

declare(strict_types=1);

namespace App\Http\Controllers\Mobile\v1\Wishlists;

use App\Models\WishList;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final readonly class DeleteController
{
    public function __invoke(string $id): JsonResponse
    {
        try {
            $wishlist = WishList::withTrashed()->where('ulid', $id)->first();

            if (!$wishlist) {
                return response()->json([
                    'message' => 'Wishlist item not found.'
                ], 404);
            }

            DB::transaction(function () use ($wishlist) {
                // If the wishlist item is default and we're deleting it,
                // we might want to set another item as default if needed
                if ($wishlist->is_default) {
                    // Optionally, you could set another item as default here
                    // For example, the most recently added item
                    $newDefault = WishList::where('user_id', $wishlist->user_id)
                        ->where('id', '!=', $wishlist->id)
                        ->latest()
                        ->first();

                    if ($newDefault) {
                        $newDefault->update(['is_default' => true]);
                    }
                }

                // Force delete if already soft-deleted, otherwise soft delete
                $wishlist->trashed() ? $wishlist->forceDelete() : $wishlist->delete();
            });

            return response()->json([
                'success' => true,
                'message' => 'Wishlist item deleted successfully.',
            ]);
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
