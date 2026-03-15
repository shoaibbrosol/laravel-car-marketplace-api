<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Wishlists;

final readonly class CreateWishlistPayload
{
    public function __construct(
        public ?string $name = '',
        public ?string $display_name = null,
        public ?string $description = null,
        public ?string $icon = null,
        public bool $is_active = true,
        public bool $is_default = false,
        public int $sort_order = 0,
        public int $post_id,
        public int $user_id,
    ) {}

    public function toArray(): array
    {
        $nameForSlug = $this->name ?: $this->display_name ?: 'wishlist';
    
        return [
            'name' => $this->name,
            'display_name' => $this->display_name,
            'description' => $this->description,
            'slug' => \Illuminate\Support\Str::slug($nameForSlug) . '-' . uniqid(),
            'icon' => $this->icon,
            'is_active' => $this->is_active,
            'is_default' => $this->is_default,
            'sort_order' => $this->sort_order,
            'post_id' => $this->post_id,
            'user_id' => $this->user_id,
        ];
    }
}
