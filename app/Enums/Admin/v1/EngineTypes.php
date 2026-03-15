<?php

namespace App\Enums\Admin\v1;

enum EngineTypes: string
{
    case PETROL = 'petrol';
    case DIESEL       = 'diesel';
    case ELECTRIC       = 'electric';
    case CNG       = 'cng';
    case HYBRID       = 'hybrid';
    case LPG       = 'lpg';
}