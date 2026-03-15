<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Attribute;
use App\Enums\Admin\v1\AttributeType;
use App\Enums\Admin\v1\SectionType;
use App\Enums\Admin\v1\EngineTypes;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Attribute>
 */
final class AttributeFactory extends Factory
{
    protected $model = Attribute::class;

    public function definition(): array
    {
        $name = $this->faker->unique()->words(asText: true);
        $type = $this->faker->randomElement(AttributeType::cases())->value;
        $section = $this->faker->randomElement(SectionType::cases())->value;
        $engineExcluded = $this->faker->optional()->randomElement(EngineTypes::cases())?->value;
        $inputType = $this->faker->randomElement(['select','checkbox','text','textarea','number','radio','multiselect']);
        $fieldLength = in_array($inputType, ['text','textarea'], true) ? $this->faker->numberBetween(10, 255) : null;

        return [
            'name' => $name,
            'type' => $type,
            'section_type' => $section,
            'engine_type_excluded' => $engineExcluded,
            'input_type' => $inputType,
            'field_length' => $fieldLength,
            'is_required' => $this->faker->boolean(),
            'is_active' => true,
            'is_default' => false,
            'sort_order' => $this->faker->numberBetween(0, 100),
            'slug' => Str::slug($name),
        ];
    }
}
