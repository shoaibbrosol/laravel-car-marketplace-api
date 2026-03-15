<?php

declare(strict_types=1);

namespace App\Enums\Admin\v1;

final class BeHalfEnum
{
    public const models = [
        'post' => [
            'model' => 'App\Models\Post'
        ],
        'auction_sheet' => [
            'model' => 'App\Models\AuctionSheetDetail'
        ]
    ];
}