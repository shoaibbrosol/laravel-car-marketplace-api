<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Wishlists;

final readonly class UpdateWishlistPayload
{
    public function __construct(
        public ?string $name = null,
        public ?string $display_name = null,
        public ?string $description = null,
        public ?string $icon = null,
        public ?bool $is_active = null,
        public ?bool $is_default = null,
        public ?int $sort_order = null,
        public ?int $product_id = null,
    ) {}

    public function toArray(): array
    {
        $data = [];
        
        if ($this->name !== null) {
            $data['name'] = $this->name;
            $data['slug'] = \Illuminate\Support\Str::slug($this->name);
        }
        
        if ($this->display_name !== null) {
            $data['display_name'] = $this->display_name;
        }
        
        if ($this->description !== null) {
            $data['description'] = $this->description;
        }
        
        if ($this->icon !== null) {
            $data['icon'] = $this->icon;
        }
        
        if ($this->is_active !== null) {
            $data['is_active'] = $this->is_active;
        }
        
        if ($this->is_default !== null) {
            $data['is_default'] = $this->is_default;
        }
        
        if ($this->sort_order !== null) {
            $data['sort_order'] = $this->sort_order;
        }
        
        if ($this->product_id !== null) {
            $data['product_id'] = $this->product_id;
        }
        
        return $data;
    }
}
