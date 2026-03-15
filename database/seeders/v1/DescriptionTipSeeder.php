<?php

declare(strict_types=1);

namespace Database\Seeders\v1;

use App\Models\DescriptionTip;
use Illuminate\Database\Seeder;

final class DescriptionTipSeeder extends Seeder
{
    public function run(): void
    {
        $tips = [
            'Bumper-to-Bumper Original',
            'Like New',
            'Authorized Workshop Maintained',
            'Complete Service History',
            'Price Negotiable',
            'Alloy Rims',
            'Complete Original File',
            'Duplicate Number Plate',
            'Non Accidental Car',
            'Lifetime Token Paid',
            'Urgent Sale',
            'Driven on Petrol',
            'Factory Fitted CNG',
            'Army Officer Car',
            'Minor Touch Ups',
            'Engine Repaired',
            'Sealed Engine',
            'Engine Swapped',
            'Contact During Office Hours',
            'Exchange Possible',
            'Missing File',
        ];

        foreach ($tips as $tip) {
            DescriptionTip::query()->firstOrCreate(
                ['content' => $tip],
                [
                    'content_name' => $tip,
                    'is_default' => false,
                    'is_active' => true,
                ],
            );
        }
    }
}
