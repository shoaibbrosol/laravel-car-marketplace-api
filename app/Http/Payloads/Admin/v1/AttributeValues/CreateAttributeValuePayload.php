<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\AttributeValues;

final readonly class CreateAttributeValuePayload
{
    public function __construct(
        public int $attributeId,
        public string $name,
        public string $slug,
        public ?string $value,
        public ?int $sortOrder = null,
        public bool $isActive = true,
        public bool $isDefault = false,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'attribute_id' => $this->attributeId,
            'name' => $this->name,
            'slug' => $this->slug,
            'value' => $this->value,
            'sort_order' => $this->sortOrder,
            'is_active' => $this->isActive,
            'is_default' => $this->isDefault,
        ];
    }
}
