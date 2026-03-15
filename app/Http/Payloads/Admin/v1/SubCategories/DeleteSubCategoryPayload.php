<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\SubCategories;

final readonly class DeleteSubCategoryPayload
{
    /**
     * @param array<int>|null $subcat_id Sub Category IDs from the sub_categories table
     */
    public function __construct(
        public ?array $subcat_id = null,
    ) {}

    /**
     * Convert the payload to array.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'subcat_id' => $this->subcat_id,
        ];
    }
}
