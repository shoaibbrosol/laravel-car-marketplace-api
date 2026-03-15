<?php

declare(strict_types=1);

namespace App\Enums\Admin\v1;

enum CacheKey: string
{
    case Department = 'department'; //this is for cache variable
    case Category = 'category';
    case SubCategory = 'sub_category';
    case Brand = 'brand';
}
