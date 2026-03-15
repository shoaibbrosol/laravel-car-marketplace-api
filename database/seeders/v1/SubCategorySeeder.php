<?php

declare(strict_types=1);

namespace Database\Seeders\v1;

use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

final class SubCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::all()->each(function ($category): void {
            for ($i = 1; $i <= 2; $i++) {
                $name = fake()->word();
                $existing = SubCategory::where('name', $name)
                    ->first();

                if ($existing) {
                    continue; // skip duplicate
                }

                SubCategory::create([
                    'name' => $name,
                    'ulid' => (string) Str::ulid(),
                    'slug' => Str::slug($name) . '-' . Str::ulid(),
                    'category_id' => $category->id,
                ]);
            }
        });
    }
}
