<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Attributes;

use Illuminate\Support\Str;

final readonly class CreateAttributePayload
{
    public function __construct(
        public string $name,
        public string $inputType,
        public ?int $fieldLength,
        public bool $isDefault,
        public ?bool $isRequired,
        public ?string $type,
        public ?string $sectionType,
        public ?string $engineTypeExcluded,
        public ?int $sortOrder,
        public ?bool $isActive = null,
        public ?string $slug = null,
        /** @var int[] */
        public array $subCategoryIds,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toAttributeArray(): array
    {
        return [
            'name' => $this->name,
            'input_type' => $this->inputType,
            'field_length' => $this->fieldLength,
            'is_default' => $this->isDefault,
            'is_required' => $this->isRequired,
            'type' => $this->type,
            'section_type' => $this->sectionType,
            'engine_type_excluded' => $this->engineTypeExcluded,
            'sort_order' => $this->sortOrder,
            'slug' => $this->slug !== null ? Str::slug($this->slug) : Str::slug($this->name),
            'is_active' => $this->isActive ?? true,
        ];
    }
}
