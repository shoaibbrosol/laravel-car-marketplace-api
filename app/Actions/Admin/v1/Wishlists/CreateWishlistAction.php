<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Wishlists;

use App\Http\Payloads\Admin\v1\Wishlists\CreateWishlistPayload;
use App\Models\WishList;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final readonly class CreateWishlistAction
{
    public function handle(CreateWishlistPayload $payload): WishList
    {
        return DB::transaction(function () use ($payload) {
            // Check if the post/product is already in the user's wishlist
            $existingWishlist = WishList::where('user_id', $payload->user_id)
                ->where('post_id', $payload->post_id)
                ->first();

            if ($existingWishlist) {
                $existingWishlist->delete();
                return $existingWishlist;
            }

            // If this is set as default, unset any existing default
            if ($payload->is_default) {
                WishList::where('user_id', $payload->user_id)
                    ->where('is_default', true)
                    ->update(['is_default' => false]);
            }

            $data = $payload->toArray();
            //\Log::debug('Creating wishlist with data:', $data);

            return WishList::create($data);
        });
    }
}
