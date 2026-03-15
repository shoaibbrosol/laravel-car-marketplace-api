<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Models;

final readonly class BulkUpdateModelsPayload
{
    /** @param array<int> $modelIds */
    public function __construct(
        public array $modelIds,
        /** @var array<string,mixed> */
        public array $data,
    ) {}
}
