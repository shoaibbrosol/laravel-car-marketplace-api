<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Variants;

final readonly class BulkUpdateVariantsPayload
{
    /**
     * @param string[] $ids ULIDs of variants to update
     * @param array<string,mixed> $fields
     */
    public function __construct(
        public array $ids,
        public array $fields,
    ) {}
}
