<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\Admin\v1\BrandStatus;
use App\Models\Brand;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Brand>
 */
final class BrandFactory extends Factory
{
    protected $model = Brand::class;

    public function definition(): array
    {
        $name = $this->faker->unique()->company;
        
        return [
            'name' => $name,
            'display_name' => $name,
            'description' => $this->faker->paragraph,
            'slug' => Str::slug($name),
            'icon' => $this->faker->imageUrl(100, 100, 'brands'),
            'logo' => $this->faker->imageUrl(200, 200, 'brands'),
            'banner' => $this->faker->imageUrl(1200, 400, 'brands'),
            'meta_title' => $this->faker->sentence,
            'meta_description' => $this->faker->paragraph,
            'meta_keywords' => implode(', ', $this->faker->words(5)),
            'status' => $this->faker->randomElement(BrandStatus::cases()),
            'is_active' => $this->faker->boolean(80), // 80% chance of being active
            'is_featured' => $this->faker->boolean(20), // 20% chance of being featured
            'is_default' => false, // Default brands should be set explicitly
            'sort_order' => $this->faker->numberBetween(0, 100),
            'created_at' => $this->faker->dateTimeBetween('-2 years', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => BrandStatus::ACTIVE->value,
            'is_active' => true,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => BrandStatus::INACTIVE->value,
            'is_active' => false,
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }

    public function default(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_default' => true,
        ]);
    }
}
