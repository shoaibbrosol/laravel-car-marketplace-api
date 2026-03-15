<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Variants;

final readonly class CreateVariantPayload
{
    public function __construct(
        public string $title,
        public ?string $slug,
        public int $modelId,
        public int $subCategoryId,
        public float $price,
        public string $currency,
        public string $status,
        public ?int $launchYear,
        public bool $isActive,
        public bool $isDefault,
        public ?int $sortOrder, // null means auto max+1 within model
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'name' => $this->title,
            'slug' => $this->slug,
            'price' => $this->price,
            'currency' => $this->currency,
            'status' => $this->status,
            'launch_year' => $this->launchYear,
            'is_active' => $this->isActive,
            'is_default' => $this->isDefault,
            'sort_order' => $this->sortOrder,
            'model_id' => $this->modelId,
            'sub_category_id' => $this->subCategoryId,
        ];
    }
}
