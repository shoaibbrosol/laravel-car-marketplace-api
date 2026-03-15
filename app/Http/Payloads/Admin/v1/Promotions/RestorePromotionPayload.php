<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Promotions;

final readonly class RestorePromotionPayload
{
    public function __construct(
        public array $promotion_id
    ) {}

    public function toArray(): array
    {
        return [
            'promotion_id' => $this->promotion_id,
        ];
    }
}
