<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Categories;
use App\Enums\Admin\v1\CategoryStatus;

final readonly class CreateCategoryPayload
{
    public function __construct(
        public string $name,
        public ?string $displayName = null,
        public ?string $description = null,
        public string $slug,
        public ?string $icon = null,
        public ?CategoryStatus $status = null,
        public ?bool $isDefault = false,
        public ?int $sortOrder = 0,
        public string $departmentId,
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
            'status'     => $this->status?->value,
            'is_default' => $this->isDefault,
            'sort_order' => $this->sortOrder,
            'department_id' => $this->departmentId,
        ];
    }
}
