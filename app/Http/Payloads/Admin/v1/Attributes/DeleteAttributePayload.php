<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Attributes;

final readonly class DeleteAttributePayload
{
    /**
     * @param array<int>|null $attribute_id Attribute IDs from the attributes table
     */
    public function __construct(
        public ?array $attribute_id = null
    ) {}

    /**
     * Convert the payload to an array for Attribute deletion/restoration.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'attribute_id' => $this->attribute_id,
        ];
    }
}
