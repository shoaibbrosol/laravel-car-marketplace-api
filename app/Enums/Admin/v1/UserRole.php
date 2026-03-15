<?php

namespace App\Enums\Admin\v1;

enum UserRole: string
{
    case SUPER_ADMIN = 'super-admin';
    case ADMIN       = 'admin';
    case MANAGER     = 'manager';
    case DEALER      = 'dealer';
    case USER        = 'user';
}