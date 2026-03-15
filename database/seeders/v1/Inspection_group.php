<?php

namespace Database\Seeders\v1;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use function Symfony\Component\Clock\now;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class Inspection_group extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // add code for seeding inspection groups from start id=1
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('inspection_groups')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        DB::table('inspection_groups')->insert([
            [
                'name' => 'Car Detail & Document',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Body Evaluation & Exterior',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mechanical',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Tyres, Brakes & Suspension',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Interior & Electrical with AC Heater',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Test Drive',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pictures',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
