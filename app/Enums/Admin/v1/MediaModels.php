<?php

declare(strict_types=1);

namespace App\Enums\Admin\v1;

final class MediaModels
{
    public const models = [
        'variant' => [
            'name' => 'variant',
            'value' => 'App\Models\Variant',
            'thumbnail' => true,
            'watermark' => false,
        ],
        'quota' => [
            'name' => 'quota',
            'value' => 'App\Models\Quota',
            'thumbnail' => false,
            'watermark' => false,
        ],
        'auction_sheet_details' => [
            'name' => 'auction_sheet_details',
            'value' => 'App\Models\AuctionSheetDetail',
            'thumbnail' => false,
            'watermark' => true,
        ],
        'model' => [
            'name' => 'model',
            'value' => 'App\Models\VehicleModel',
            'thumbnail' => true,
            'watermark' => false,
        ],
        'brand' => [
            'name' => 'brand',
            'value' => 'App\Models\Brand',
            'thumbnail' => true,
            'watermark' => false,
        ],
        'make' => [
            'name' => 'make',
            'value' => 'App\Models\Make',
            'thumbnail' => false,
            'watermark' => false,
        ],
        'user' => [
            'name' => 'user',
            'value' => 'App\Models\User',
            'thumbnail' => false,
            'watermark' => false,
        ],
        'sub_category' => [
            'name' => 'sub_category',
            'value' => 'App\Models\SubCategory',
            'thumbnail' => false,
            'watermark' => false,
        ],
        'post' => [
            'name' => 'post',
            'value' => 'App\Models\Post',
            'thumbnail' => false,
            'watermark' => true,
        ],
        'message' => [
            'name' => 'message',
            'value' => 'App\Models\Message',
            'thumbnail' => false,
            'watermark' => false,
        ],
    ];
}
