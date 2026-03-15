<?php

declare(strict_types=1);

namespace App\Enums\Admin\v1;

final class ActivityLogModels
{
    
    public const models = [
        'variant' => [
            'name' => 'variant',
            'value' => 'App\Models\Variant',
            'thumbnail' => true,
        ],
        'quota' => [
            'name' => 'quota',
            'value' => 'App\Models\Quota',
            'thumbnail' => false,
        ],
        'auction_sheet_details' => [
            'name' => 'auction_sheet_details',
            'value' => 'App\Models\AuctionSheetDetail',
            'thumbnail' => false,
        ],
        'model' => [
            'name' => 'model',
            'value' => 'App\Models\VehicleModel',
            'thumbnail' => true,
        ],
        'brand' => [
            'name' => 'brand',
            'value' => 'App\Models\Brand',
            'thumbnail' => true,
        ],
        'make' => [
            'name' => 'make',
            'value' => 'App\Models\Make',
            'thumbnail' => false,
        ],
        'user' => [
            'name' => 'user',
            'value' => 'App\Models\User',
            'thumbnail' => false,
        ],
        'sub_category' => [
            'name' => 'sub_category',
            'value' => 'App\Models\SubCategory',
            'thumbnail' => false,
        ],
        'post' => [
            'name' => 'post',
            'value' => 'App\Models\Post',
            'thumbnail' => false,
        ],
        'attribute' => [
            'name' => 'attribute',
            'value' => 'App\Models\Attribute',
            'thumbnail' => false,
        ],
        'department' => [
            'name' => 'department',
            'value' => 'App\Models\Department',
            'thumbnail' => false,
        ],
        'category' => [
            'name' => 'category',
            'value' => 'App\Models\Category',
            'thumbnail' => false,
        ],
        'attribute_value' => [
            'name' => 'attribute_value',
            'value' => 'App\Models\AttributeValue',
            'thumbnail' => false,
        ],
        'role' => [
            'name' => 'role',
            'value' => 'App\Models\Role',
            'thumbnail' => false,
        ],
        'permission' => [
            'name' => 'permission',
            'value' => 'App\Models\Permission',
            'thumbnail' => false,
        ],
        'bank' => [
            'name' => 'bank',
            'value' => 'App\Models\Bank',
            'thumbnail' => false,
        ],  
    ];
}
