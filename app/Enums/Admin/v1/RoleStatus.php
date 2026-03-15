<?php 

namespace App\Enums\Admin\v1;

enum RoleStatus: string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
}