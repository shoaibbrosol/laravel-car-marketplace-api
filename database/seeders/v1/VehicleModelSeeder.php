<?php

declare(strict_types=1);

namespace Database\Seeders\v1;

use App\Models\Make;
use App\Models\SubCategory;
use App\Models\VehicleModel;
use App\Models\Year;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

final class VehicleModelSeeder extends Seeder
{
    public function run(): void
    {
        $years = Year::all();
        $makes = Make::all();
        $subCategories = SubCategory::all();

        if ($years->isEmpty() || $makes->isEmpty() || $subCategories->isEmpty()) {
            $this->command?->warn('VehicleModelSeeder skipped: ensure Years, Makes and SubCategories are seeded first.');
            return;
        }

        $sort = 0;

        // Create a handful of models and link them with random years, makes and subcategories
        for ($i = 0; $i < 15; $i++) {
            $name = fake()->unique()->words(2, true); // e.g. "Civic Sport", "Corolla LE"
            $slug = Str::slug($name) . '-' . Str::ulid();
            $year = $years->random();

            $make = $makes->random();

            $model = VehicleModel::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'display_name' => $name,
                    'description' => null,
                    'icon' => null,
                    'is_active' => true,
                    'is_default' => $sort === 0,
                    'sort_order' => $sort++,
                    'year_id' => $year->id,
                    'make_id' => $make->id,
                ]
            );

            // Attach 1-3 random subcategories
            $subCatIds = $subCategories->random(rand(1, min(3, $subCategories->count())))->pluck('id')->toArray();
            $model->subCategories()->syncWithoutDetaching($subCatIds);
        }
    }
}
