<?php

declare(strict_types=1);

namespace App\Enums\Admin\v1;

class PostEnums
{
    public const ENGINE_TYPES = [
        'petrol',
        'hybrid',
        'diesel',
        'cng',
        'electric',
    ];

    public const TRANSMISSIONS = [
        'automatic',
        'manual',
        'semi-automatic',
    ];

    public const ASSEMBLIES = [
        'local',
        'imported',
    ];

    public const SEAT_CAPACITIES = [
        2, 4, 5, 7, 8,
    ];

    public const FUEL_TYPES = [
        'petrol',
        'diesel',
        'cng',
        'electric',
    ];

    public const NO_OF_DOORS = [
        2, 3, 4, 5,
    ];

    // Utility method to get all enums (optional)
    public static function all(): array
    {
        return [
            'engine_types' => self::ENGINE_TYPES,
            'transmissions' => self::TRANSMISSIONS,
            'assemblies' => self::ASSEMBLIES,
            'seat_capacities' => self::SEAT_CAPACITIES,
            'fuel_types' => self::FUEL_TYPES,
            'no_of_doors' => self::NO_OF_DOORS,
        ];
    }
}
