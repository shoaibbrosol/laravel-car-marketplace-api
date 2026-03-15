<?php

declare(strict_types=1);

namespace Database\Seeders\v1;

use App\Models\User;
use App\Models\Department;
use App\Enums\Admin\v1\UserRole; 
use App\Enums\Admin\v1\UserStatus;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'id' => 2,
            'ulid' => '01F8Z5K9X6Y3D',
            'name' => 'Test User',
            'email' => 'test@example.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'), // password
            'remember_token' => null,
            'role' => UserRole::USER->value,
            'status' => UserStatus::VERIFIED->value,
        ]);

        $department = Department::factory()->create([
            'id' => 1,
            'ulid' => '01F8Z5K9X6Y3C',
            'name' => 'automobiles',
            'display_name' => 'Automobiles',
            'description' => 'This is an automobiles department',
            'slug' => 'automobiles',
            'icon' => 'icon-automobiles',
            'is_active' => true,
            'is_default' => true,
        ]);
        // Department::factory()->count(5)->create();
        // Create categories for the department
        $department->categories()->createMany([
            [
                'id' => 1,
                'ulid' => '01F8Z5K9X6Y3D',
                'name' => 'Cars',
                'display_name' => 'Cars',
                'description' => 'This is a cars category',
                'slug' => 'cars',
                'icon' => 'icon-cars',
                'is_active' => true,
                'is_default' => true,
                'sort_order' => 1,
                'department_id' => $department->id,
            ],
            [
                'id' => 2,
                'ulid' => '01F8Z5K9X6Y3E',
                'name' => 'Bikes',
                'display_name' => 'Bikes',
                'description' => 'This is a bikes category',
                'slug' => 'bikes',
                'icon' => 'icon-bikes',
                'is_active' => true,
                'is_default' => false,
                'sort_order' => 2,
                'department_id' => $department->id,
            ],
        ]);

        $category = $department->categories()->first();

        // Create subcategories for the first category
        $category->subcategories()->createMany([
            [
                'id' => 1,
                'ulid' => '01F8Z5K9X6Y3E',
                'name' => 'Sedans',
                'display_name' => 'Sedans',
                'description' => 'This is a sedans subcategory',
                'slug' => 'sedans',
                'icon' => 'icon-sedans',
                'is_active' => true,
                'is_default' => true,
                'sort_order' => 1,
                'category_id' => $category->id,
            ],
            [
                'id' => 2,
                'ulid' => '01F8Z5K9X6Y3F',
                'name' => 'SUVs',
                'display_name' => 'SUVs',
                'description' => 'This is an SUVs subcategory',
                'slug' => 'suvs',
                'icon' => 'icon-suvs',
                'is_active' => true,
                'is_default' => false,
                'sort_order' => 2,
                'category_id' => $category->id,
            ],
        ]);
    }
}
