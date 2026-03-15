<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\AttributeValues;

/**
 * Payload for bulk updating AttributeValue models
 */
final readonly class BulkUpdateAttributeValuesPayload
{
    /**
     * @param array<int> $attributeValuesIds
     * @param array<string,mixed> $data
     */
    public function __construct(
        public array $attributeValuesIds,
        public array $data,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'attribute_values_ids' => $this->attributeValuesIds,
            'data' => $this->data,
        ];
    }
}
