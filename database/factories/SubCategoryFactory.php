<?php

namespace Database\Factories;

use App\Models\SubCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SubCategory>
 */
class SubCategoryFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = SubCategory::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->word(),
            'display_name' => $this->faker->word(),
            'description' => $this->faker->sentence(),
            'slug' => $this->faker->unique()->slug(),
            'icon' => $this->faker->word(),
            'is_active' => $this->faker->boolean(),
            'is_default' => $this->faker->boolean(),
            'sort_order' => $this->faker->numberBetween(0, 100),
            'category_id' => \App\Models\Category::factory(), // Assuming you have a DepartmentFactory
        ];
    }
}
