<?php

namespace App\Enums\Admin\v1;

enum DepartmentStatus: string
{
    case ACTIVE = 'active';
    case INACTIVE    = 'inactive';
}