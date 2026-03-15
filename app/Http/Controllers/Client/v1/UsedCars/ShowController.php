<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\UsedCars;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

final class ShowController extends BaseController
{
    public function __invoke(Request $request, string $slugOrId)
    {
        $post = Post::with([
            'variant.vehicleModel.make',
            'featureMedia',
            'area',
            'color',
            'user',
        ])
            ->where('status', 'active')
            ->where('is_active', true)
            ->whereNull('deleted_at')
            // ->where(function ($q) {
            //     $q->whereNull('post_expiry_date')
            //       ->orWhere('post_expiry_date', '>=', now());
            // })
            ->when(is_numeric($slugOrId), fn($q) => $q->where('id', (int) $slugOrId), fn($q) => $q->where('slug', $slugOrId))
            ->firstOrFail();

        $variant = $post->variant;
        $model = optional($variant)->vehicleModel;
        $make = optional($model)->make;
        $inWishlist = false;
        if ($request->user()) {
            $inWishlist = \App\Models\WishList::query()
                ->where('user_id', (int) $request->user()->id)
                ->where('post_id', (int) $post->id)
                ->exists();
        }

        return response()->json([
            'data' => [
                'id' => $post->id,
                'slug' => $post->slug,
                'title' => $post->name ?? trim(implode(' ', array_filter([$make->name ?? null, $model->name ?? null]))),
                'description' => $post->description,
                'price' => $post->price ? (float) $post->price : null,
                'mileage' => (int) $post->mileage,
                'engine_type' => $post->engine_type,
                'engine_capacity' => $post->engine_capacity,
                'battery_capacity' => $post->battery_capacity,
                'transmission' => $post->transmission,
                'assembly' => $post->assembly,
                'seat_capacity' => $post->seat_capacity,
                'fuel_type' => $post->fuel_type,
                'no_of_doors' => $post->no_of_doors,
                'make' => $make->name ?? null,
                'model' => $model->name ?? null,
                'variant' => $variant->name ?? null,
                'color' => $post->color ? [
                    'id' => $post->color->id,
                    'name' => $post->color->name,
                    'slug' => $post->color->slug,
                    'value' => $post->color->value,
                ] : null,
                'area_id' => $post->area_id,
                'feature_media' => optional($post->featureMedia)->path ?? null,
                'created_at' => $post->created_at,
                // Wishlist flag (only meaningful when authenticated)
                'in_wishlist' => $request->user() ? $inWishlist : null,
            ],
        ]);
    }
}
