<?php

namespace App\Enums\Admin\v1;

enum CategoryStatus: string
{
    case ACTIVE = 'active';
    case INACTIVE    = 'inactive';
}