<?php

declare(strict_types=1);

namespace Database\Seeders\v1;

use App\Models\Variant;
use App\Models\VehicleModel;
use App\Models\SubCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class VariantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $models = VehicleModel::query()->get();
        if ($models->isEmpty()) {
            $this->command?->warn('VariantSeeder skipped: no models found.');
            return;
        }

        $allSubCats = SubCategory::query()->pluck('id');
        if ($allSubCats->isEmpty()) {
            $this->command?->warn('VariantSeeder skipped: no sub categories found.');
            return;
        }

        foreach ($models as $model) {
            // Determine available sub-categories: prefer those linked to the model
            $modelSubCats = method_exists($model, 'subCategories')
                ? $model->subCategories()->pluck('sub_categories.id')
                : collect();
            $pool = $modelSubCats->isNotEmpty() ? $modelSubCats : $allSubCats;

            // How many variants to create per model
            $count = random_int(2, 5);

            // Start from current max sort order within the model
            $sort = (int) Variant::query()->where('model_id', $model->id)->max('sort_order');

            for ($i = 0; $i < $count; $i++) {
                $title = $this->randomVariantTitle($model->name);
                $slug = Str::slug($title);

                // Ensure global slug uniqueness by appending a short suffix if needed
                if (Variant::where('slug', $slug)->exists()) {
                    $slug .= '-'.Str::lower(Str::random(4));
                }

                $price = random_int(500000, 50000000); // 0.5M to 50M
                $status = collect(['coming_soon','pre_booking','launched','discontinued'])->random();
                $launchYear = (int) now()->year + random_int(-2, 5); // around current year
                $launchYear = max(1950, min($launchYear, now()->year + 10));

                $sort++;

                $subCategoryId = (int) $pool->random();

                // If parent model is archived, force variant inactive
                $isActive = (bool) $model->is_active;

                Variant::create([
                    'name' => $title,
                    'display_name' => $title,
                    'description' => '',
                    'slug' => $slug,
                    'price' => $price,
                    'currency' => 'PKR',
                    'status' => $status,
                    'launch_year' => $launchYear,
                    'is_active' => $isActive,
                    'is_default' => (bool) random_int(0, 1),
                    'sort_order' => $sort,
                    'model_id' => (int) $model->id,
                    'sub_category_id' => $subCategoryId,
                ]);
            }
        }

        $this->command?->info('VariantSeeder completed.');
    }

    private function randomVariantTitle(?string $modelName): string
    {
        $trims = ['Base','S','SE','X','XL','XLi','GLi','G','GS','G AT','Turbo','1.3','1.5','CVT','MT'];
        $colors = ['Beige Interior','Black Interior','Red','Blue','White','Silver'];
        $parts = array_filter([
            $modelName,
            collect($trims)->random(),
            collect($colors)->random(),
        ]);
        return trim(implode(' ', $parts));
    }
}
