<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Models;

final readonly class CreateModelPayload
{
    public function __construct(
        public string $name,
        public ?string $displayName = null,
        public ?string $description = null,
        public ?string $detailDescription = null,
        public string $slug,
        public ?string $icon = null,
        public ?bool $isDefault = false,
        public ?bool $isActive = true,
        public ?int $sortOrder = 0,
        public ?string $yearId,
        public int $makeId,
        /** @var int[] */
        public array $subCategoryIds = [],
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'display_name' => $this->displayName,
            'description' => $this->description,
            'detail_description' => $this->detailDescription,
            'slug' => $this->slug,
            'icon' => $this->icon,
            'is_default' => $this->isDefault,
            'is_active' => $this->isActive,
            'sort_order' => $this->sortOrder,
            'year' => $this->yearId,
            'make_id' => $this->makeId,
        ];
    }
}
