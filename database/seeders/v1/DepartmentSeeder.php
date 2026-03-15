<?php

declare(strict_types=1);

namespace Database\Seeders\v1;

use App\Models\Department;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

final class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('departments')->truncate();
        Schema::enableForeignKeyConstraints();

        $name = fake()->unique()->word();

        Department::updateOrCreate(
            ['ulid' => (string) Str::ulid(),
                'slug' => Str::slug('automobiles') . '-' . Str::ulid(),
                'name' => $name
            ],
        );
    }
}
