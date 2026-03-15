<?php

namespace App\Http\Payloads\Admin\v1\Modules;

final readonly class UpdateModulePayload
{
    public function __construct(
        public ?string $name = null,
        public ?string $code = null,
        public ?string $category = null,
        public ?array $subscriptionProductIds = null,
        public ?string $status = null,
    ) {}
}
