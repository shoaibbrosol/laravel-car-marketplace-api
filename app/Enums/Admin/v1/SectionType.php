<?php

namespace App\Enums\Admin\v1;

enum SectionType: string
{
    case DIMENSIONS = 'dimensions';
    case ENGINE_MOTOR    = 'engine_motor';
    case TRANSMISSION     = 'transmission';
    case STREERING = 'steering';
    case SUSPENSION_BRAKES = 'suspension_brakes';
    case WHEELS_TYRES = 'wheels_tyres';
    case FUELECONOMY = 'fueleconomy';
    case EXTERIOR = 'exterior';
}