<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\SubCategory;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 20 brands
        $brands = Brand::factory()
            ->count(20)
            ->create();

        // Get all subcategory IDs
        $subCategoryIds = SubCategory::pluck('id');

        // For each brand, attach 1-5 random subcategories
        $brands->each(function ($brand) use ($subCategoryIds) {
            $brand->subCategories()->attach(
                $subCategoryIds->random(rand(1, 5))->toArray()
            );
        });

        // Create a default brand
        $defaultBrand = Brand::factory()
            ->default()
            ->active()
            ->create([
                'name' => 'Default Brand',
                'display_name' => 'Default Brand',
                'slug' => 'default-brand',
                'sort_order' => 0,
            ]);

        // Attach all subcategories to the default brand
        $defaultBrand->subCategories()->sync($subCategoryIds);
    }
}
