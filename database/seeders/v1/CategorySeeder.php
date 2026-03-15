<?php

declare(strict_types=1);

namespace Database\Seeders\v1;

use App\Models\Category;
use App\Models\Department;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

final class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Department::all()->each(function ($department): void {
            for ($i = 1; $i <= 2; $i++) {
                $name = fake()->word();

                if (Category::where('name', $name)->exists()) {
                    continue; // skip duplicate
                }

                Category::create([
                    'name' => $name,
                    'ulid' => (string) Str::ulid(),
                    'slug' => Str::slug($name) . '-' . Str::ulid(),
                    'department_id' => $department->id,
                ]);
            }
        });
    }
}
