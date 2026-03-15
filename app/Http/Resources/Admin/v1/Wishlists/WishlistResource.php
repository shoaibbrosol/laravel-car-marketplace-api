<?php

namespace App\Http\Resources\Admin\v1\Wishlists;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WishlistResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => 'wishlists',
            'attributes' => [
                'name' => $this->name,
                'display_name' => $this->display_name,
                'description' => $this->description,
                'slug' => $this->slug,
                'icon' => $this->icon,
                'is_active' => $this->is_active,
                'is_default' => $this->is_default,
                'uuid' => $this->ulid,
                'sort_order' => $this->sort_order,
                'created_at' => $this->created_at?->toDateTimeString(),
                'updated_at' => $this->updated_at?->toDateTimeString(),
                'deleted_at' => $this->deleted_at?->toDateTimeString(),
            ],
            'relationships' => [
                'user' => [
                    'data' => [
                        'id' => $this->user?->id,
                        'name' => $this->user?->name,
                        'email' => $this->user?->email,
                    ],
                ],

                // return complete post object

                'post' => [
                    'data' => [
                        'id' => $this->post?->id,
                        'reference_id' => $this->post?->reference_id,
                        'url' => "/used-cars/{$this->post?->slug}-{$this->post?->reference_id}",
                        'name' => $this->post?->name,
                        'slug' => $this->post?->slug,
                        'year' => $this->post?->year,
                        'description' => $this->post?->description,
                        'price' => (float) $this->post?->price,
                        'mileage' => $this->post?->mileage,
                        'status' => $this->post?->status,
                        'ad_type' => $this->post?->ad_type,

                        'title' => $this->post?->title,
                        'content' => $this->post?->content,
                        'media' => $this->post?->media,
                        'medias' => $this->post?->medias,
                        'variant' => $this->post?->variant,
                        'model' => $this->post?->model,
                        'created_at' => $this->post?->created_at?->toDateTimeString(),
                        'updated_at' => $this->post?->updated_at?->toDateTimeString(),
                    ],
                ],
            ],
            'links' => [
                'self' => route('admin-v1:wishlists:show', $this->ulid),
            ],
        ];
    }
}
