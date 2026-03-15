<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Models;

final readonly class UpdateModelPayload
{
    public function __construct(
        public int $id,
        public ?string $name = null,
        public ?string $displayName = null,
        public ?string $description = null,
        public ?string $detailDescription = null,
        public ?string $slug = null,
        public ?string $icon = null,
        public ?bool $isDefault = null,
        public ?bool $isActive = null,
        public ?int $sortOrder = null,
        public ?string $yearId = null,
        public ?int $makeId = null,
        /** @var int[]|null */
        public ?array $subCategoryIds = null,
    ) {}

    /**
     * Return only base attributes for the model (exclude relation arrays)
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $base = [
            'id'       => $this->id,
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

        // Filter out nulls so we only update provided fields
        return array_filter($base, static fn($v) => !is_null($v));
    }
}
