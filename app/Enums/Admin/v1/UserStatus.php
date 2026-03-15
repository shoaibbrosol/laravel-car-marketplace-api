<?php

namespace App\Enums\Admin\v1;

enum UserStatus: string
{
    case PENDING    = 'pending';
    case BLOCKED    = 'blocked';
    case SUSPENDED  = 'suspended';
    case REGISTERED = 'registered';
    case VERIFIED   = 'verified';
}