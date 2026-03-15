<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Promotions;

use App\Models\Promotion;

final readonly class UpdatePromotionAction
{
    public function handle(Promotion $promotion, array $payload): bool
    {
        return $promotion->update($payload);
    }
}
