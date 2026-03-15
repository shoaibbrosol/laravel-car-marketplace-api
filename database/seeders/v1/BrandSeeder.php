<?php

declare(strict_types=1);

namespace Database\Seeders\v1;

use App\Models\Brand;
use App\Models\SubCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
final class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subCategories = SubCategory::all();

        for ($i = 1; $i <= 10; $i++) {
            $name = fake()->unique()->company();

            $brand = Brand::updateOrCreate(
                [   'ulid' => (string) Str::ulid(), 
                    'slug' => Str::slug('automobiles') . '-' . Str::ulid(),
                    'name' => $name
                ],
            );

            $subCatIds = $subCategories->random(rand(1, 3))->pluck('id')->toArray();
            // $brand->subCategories()->syncWithoutDetaching($subCatIds);
        }
    }
}
