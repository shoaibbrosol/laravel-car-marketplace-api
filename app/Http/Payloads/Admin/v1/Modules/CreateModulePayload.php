<?php

namespace App\Http\Payloads\Admin\v1\Modules;

final readonly class CreateModulePayload
{
    public function __construct(
        public string $name,
        public string $code,
        public string $category,
        public array $subscriptionProductIds = [],
        public string $status = 'active',
    ) {}
}
