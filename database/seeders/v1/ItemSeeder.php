<?php

namespace Database\Seeders\v1;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $items = [
            [
                'name' => 'Auction',
                'slug' => 'auction',
                'objectable_type' => 'App\\Models\\AuctionSheetDetail',
                'price' => 1000,
                'discount' => 0,
                'total' => 1000,
                'quantity' => 1,
                'meta' => json_encode([]),
            ],
            [
                'name' => 'Membership',
                'slug' => 'membership',
                'objectable_type' => 'App\\Models\\Membership',
                'price' => 500,
                'discount' => 0,
                'total' => 500,
                'quantity' => 1,
                'meta' => json_encode([]),
            ],
        ];

        foreach ($items as $item) {
            DB::table('items')->updateOrInsert(
                ['slug' => $item['slug']],
                array_merge($item, [
                    'updated_at' => $now,
                    'created_at' => $now,
                ])
            );
        }
    }
}
