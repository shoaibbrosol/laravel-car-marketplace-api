<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Variants;

final readonly class UpdateVariantPayload
{
    public function __construct(
        public ?string $title,
        public ?string $slug,
        public ?int $modelId,
        public ?int $subCategoryId,
        public ?float $price,
        public ?string $currency,
        public ?string $status,
        public ?int $launchYear,
        public ?bool $isActive,
        public ?bool $isDefault,
        public ?int $sortOrder,
    ) {}
}
