<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Wishlists;

use App\Http\Payloads\Admin\v1\Wishlists\UpdateWishlistPayload;
use App\Models\WishList;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final readonly class UpdateWishlistAction
{
    public function handle(WishList $wishlist, UpdateWishlistPayload $payload): WishList
    {
        return DB::transaction(function () use ($wishlist, $payload) {
            // Check if updating to default
            if ($payload->is_default === true && $wishlist->is_default === false) {
                // Unset any existing default for this user
                WishList::where('user_id', $wishlist->user_id)
                    ->where('is_default', true)
                    ->where('id', '!=', $wishlist->id)
                    ->update(['is_default' => false]);
            }

            // Check for duplicate product in user's wishlist if product_id is being updated
            if ($payload->product_id !== null && $payload->product_id !== $wishlist->product_id) {
                $exists = WishList::where('user_id', $wishlist->user_id)
                    ->where('product_id', $payload->product_id)
                    ->where('id', '!=', $wishlist->id)
                    ->exists();

                if ($exists) {
                    throw ValidationException::withMessages([
                        'product_id' => ['This product is already in your wishlist.'],
                    ]);
                }
            }

            $wishlist->update($payload->toArray());

            return $wishlist->fresh();
        });
    }
}
