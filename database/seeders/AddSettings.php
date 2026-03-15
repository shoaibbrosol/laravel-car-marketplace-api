<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AddSettings extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            ["key" => "auction_quota_expiry_months", "value" => 1, "group" => "auction_quota"],
            ["key" => "auction_quota_price", "value" => 1500, "group" => "auction_quota"],
            ["key" => "auction_price", "value" => 1000, "group" => "auction_quota"],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate($setting);
        }
    }
}
