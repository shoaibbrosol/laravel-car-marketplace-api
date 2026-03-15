<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Category::class;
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
            'department_id' => \App\Models\Department::factory(), // Assuming you have a DepartmentFactory
        ];
    }
}
