<?php

namespace App\Enums\Admin\v1;

enum SortOrderModels: string
{
    case CATEGORY = 'categories';
    case USER    = 'users';
    case MODEL    = 'models';
    case MAKE    = 'makes';
    case BRAND    = 'brands';
    case SUBCATEGORY    = 'sub_categories';
    case ATTRIBUTE    = 'attributes';
    case ATTRIBUTE_VALUES    = 'attribute_values';
    case ROLES    = 'roles';
    case PERMISSIONS    = 'permissions';

    // Add more models as needed
    
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
