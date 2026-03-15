<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Promotions;

final readonly class DeletePromotionPayload
{
    public function __construct(
        public ?int $promotion_id = null,
    ) {}

    public function toArray(): array
    {
        return [
            'promotion_id' => $this->promotion_id,
        ];
    }
}
