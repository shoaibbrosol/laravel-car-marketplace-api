<?php

namespace Database\Seeders\v1;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModuleSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $modules = [
            [
                'name' => 'Ads',
                'code' => 'ads',
                'category' => 'product',
                'status' => 'active',
            ],
            [
                'name' => 'Services',
                'code' => 'services',
                'category' => 'service',
                'status' => 'active',
            ],
        ];

        foreach ($modules as $module) {
            DB::table('modules')->updateOrInsert(
                ['code' => $module['code']],
                array_merge($module, [
                    'updated_at' => $now,
                    'created_at' => $now,
                ])
            );
        }
    }
}
