<?php

declare(strict_types=1);

namespace Database\Seeders\v1;

use App\Models\Make;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

final class MakeSeeder extends Seeder
{
    public function run(): void
    {
        $makes = [
            ['name' => 'Toyota', 'display_name' => 'Toyota'],
            ['name' => 'Honda', 'display_name' => 'Honda'],
            ['name' => 'Ford', 'display_name' => 'Ford'],
            ['name' => 'Chevrolet', 'display_name' => 'Chevrolet'],
            ['name' => 'Nissan', 'display_name' => 'Nissan'],
            ['name' => 'Hyundai', 'display_name' => 'Hyundai'],
            ['name' => 'Kia', 'display_name' => 'Kia'],
            ['name' => 'BMW', 'display_name' => 'BMW'],
            ['name' => 'Mercedes-Benz', 'display_name' => 'Mercedes-Benz'],
            ['name' => 'Audi', 'display_name' => 'Audi'],
        ];

        $sort = 0;
        foreach ($makes as $data) {
            $slug = Str::slug($data['name']);

            Make::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $data['name'],
                    'display_name' => $data['display_name'],
                    'description' => null,
                    'icon' => null,
                    'is_active' => true,
                    'is_default' => $sort === 0, // first one as default
                    'sort_order' => $sort++,
                ]
            );
        }
    }
}
