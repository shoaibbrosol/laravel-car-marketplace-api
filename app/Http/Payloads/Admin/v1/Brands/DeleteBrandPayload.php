<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Brands;

final readonly class DeleteBrandPayload
{
    /**
     * @param array<int>|null $brand_id Brand IDs from the users table
     */
    public function __construct(
        public ?array $brand_id = null,
    ) {}

    /**
     * Convert the payload to array.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'brand_id' => $this->brand_id,
        ];
    }
}
