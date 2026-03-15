<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Promotions;

use App\Models\Promotion;

final readonly class CreatePromotionAction
{
    public function handle(array $payload): ?Promotion
    {
        return Promotion::create($payload);
    }
}
