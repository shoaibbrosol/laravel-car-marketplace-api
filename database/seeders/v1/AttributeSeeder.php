<?php

declare(strict_types=1);

namespace Database\Seeders\v1;

use App\Models\Attribute;
use App\Models\SubCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Enums\Admin\v1\AttributeType;
use App\Enums\Admin\v1\SectionType;
use App\Enums\Admin\v1\EngineTypes;

final class AttributeSeeder extends Seeder
{
    public function run(): void
    {
        $subCategories = SubCategory::query()->pluck('id')->all();

        for ($i = 1; $i <= 10; $i++) {
            $name = fake()->unique()->words(nb: 2, asText: true);
            $type = fake()->randomElement(AttributeType::cases())->value;
            $section = fake()->optional()->randomElement(SectionType::cases())?->value;
            $engineExcluded = fake()->optional()->randomElement(EngineTypes::cases())?->value;
            $inputType = fake()->randomElement(['select','checkbox','text','textarea','number','radio','multiselect']);
            $fieldLength = in_array($inputType, ['text','textarea'], true) ? fake()->numberBetween(10, 255) : null;

            $attribute = Attribute::updateOrCreate(
                [
                    'name' => $name,
                ],
                [
                    'ulid' => (string) Str::ulid(),
                    'slug' => Str::slug($name) . '-' . Str::lower(Str::ulid()),
                    'type' => $type,
                    'section_type' => $section,
                    'engine_type_excluded' => $engineExcluded,
                    'input_type' => $inputType,
                    'field_length' => $fieldLength,
                    'is_required' => fake()->boolean(),
                    'is_active' => true,
                    'is_default' => fake()->boolean(20),
                    'sort_order' => $i,
                ],
            );

            if (!empty($subCategories)) {
                $randomSub = fake()->randomElement($subCategories);
                $attribute->subCategories()->syncWithoutDetaching([$randomSub]);
            }
        }
    }
}
