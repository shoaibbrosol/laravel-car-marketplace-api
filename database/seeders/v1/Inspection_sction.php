<?php

namespace Database\Seeders\v1;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Inspection_sction extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('inspection_sections')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        DB::table('inspection_sections')->insert([
            [
                'name' => 'Car Details',
                'key' => 'car-details',
                'score' => 0,
                'sort_order' => 0,
                'inspection_group_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Documents',
                'key' => 'documents',
                'score' => 0,
                'sort_order' => 0,
                'inspection_group_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Exterior Condition',
                'key' => 'exterior-condition',
                'score' => 22.5,
                'sort_order' => 0,
                'inspection_group_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'BODY FRAME ACCIDENT CHEKHLIST',
                'key' => 'body-frame-accident-chekhlist',
                'score' => 36.7,
                'sort_order' => 0,
                'inspection_group_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'ENGINE/TRANSMISSION/CLUTCH',
                'key' => 'engine-transmission-clutch',
                'score' => 11.7,
                'sort_order' => 0,
                'inspection_group_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'BRAKES',
                'key' => 'brakes',
                'score' => 2,
                'sort_order' => 0,
                'inspection_group_id' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'SUSPENSION/STEERING',
                'key' => 'suspension/steering',
                'score' => 6.7,
                'sort_order' => 0,
                'inspection_group_id' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'EXTERIOR',
                'key' => 'exterior',
                'score' => 7.9,
                'sort_order' => 0,
                'inspection_group_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Interior',
                'key' => 'interior',
                'score' => 6,
                'sort_order' => 0,
                'inspection_group_id' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'AC & Heater',
                'key' => 'ac-&-heater',
                'score' => 3.5,
                'sort_order' => 0,
                'inspection_group_id' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'ELECTRICAL & ELECTRONICS',
                'key' => 'electrical-&-electronics',
                'score' => 6,
                'sort_order' => 0,
                'inspection_group_id' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TYRES',
                'key' => 'tyres',
                'score' => 2,
                'sort_order' => 0,
                'inspection_group_id' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Test Drive',
                'key' => 'test-drive',
                'score' => 0,
                'sort_order' => 0,
                'inspection_group_id' => 6,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pictures',
                'key' => 'pictures',
                'score' => 0,
                'sort_order' => 0,
                'inspection_group_id' => 7,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
