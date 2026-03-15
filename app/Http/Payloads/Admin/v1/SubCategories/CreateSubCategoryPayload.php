<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\SubCategories;

final readonly class CreateSubCategoryPayload
{
    public function __construct(
        public string $name,
        public ?string $displayName = null,
        public ?string $description = null,
        public string $slug,
        public ?string $icon = null,
        public ?bool $is_active = true,
        public ?bool $isDefault = false,
        public ?int $sortOrder = 0,
        public string $categoryId,
    ) {}

    /**
     * Convert the payload to an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'display_name' => $this->displayName,
            'description' => $this->description,
            'slug' => $this->slug,
            'icon' => $this->icon,
            'is_active' => $this->is_active,
            'is_default' => $this->isDefault,
            'sort_order' => $this->sortOrder,
            'category_id' => $this->categoryId,
        ];
    }
}
