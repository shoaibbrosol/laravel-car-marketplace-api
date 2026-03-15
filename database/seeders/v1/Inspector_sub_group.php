<?php

namespace Database\Seeders\v1;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Inspector_sub_group extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('inspector_sub_groups')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        DB::table('inspector_sub_groups')->insert([
            [
                'name' => 'Lever',
                'inspection_group_id' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Registration',
                'inspection_group_id' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Type',
                'inspection_group_id' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Documents',
                'inspection_group_id' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Front',
                'inspection_group_id' => '2',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Front Right',
                'inspection_group_id' => '2',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Back Right',
                'inspection_group_id' => '2',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Back Side',
                'inspection_group_id' => '2',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Back Left',
                'inspection_group_id' => '2',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Front Left',
                'inspection_group_id' => '2',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Engine & Cooling',
                'inspection_group_id' => '3',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Transmission & Power',
                'inspection_group_id' => '3',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Leaks & Noise',
                'inspection_group_id' => '3',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Front Right Side',
                'inspection_group_id' => '4',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Back Right Side',
                'inspection_group_id' => '4',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Back Left Side',
                'inspection_group_id' => '4',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Front Left Side',
                'inspection_group_id' => '4',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Driver Side',
                'inspection_group_id' => '5',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Rear Side',
                'inspection_group_id' => '5',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Passenger Side',
                'inspection_group_id' => '5',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Test Drive',
                'inspection_group_id' => '6',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pictures',
                'inspection_group_id' => '7',
                'created_at' => now(),
                'updated_at' => now(),
            ],


        ]);
    }
}
