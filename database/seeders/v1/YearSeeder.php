<?php

declare(strict_types=1);

namespace Database\Seeders\v1;

use App\Models\Year;
use Illuminate\Database\Seeder;

final class YearSeeder extends Seeder
{
    public function run(): void
    {
        $years = range(1990, 2025);

        foreach ($years as $year) {
            Year::firstOrCreate([
                'name' => (string) $year,
            ]);
        }
    }
}
