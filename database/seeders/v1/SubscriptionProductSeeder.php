<?php

declare(strict_types=1);

namespace Database\Seeders\v1;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

final class SubscriptionProductSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $adsModuleId = DB::table('modules')->where('code', 'ads')->value('id');
        $servicesModuleId = DB::table('modules')->where('code', 'services')->value('id');

        $products = [
            // Ads Module Products
            [
                'module_id' => $adsModuleId,
                'name' => 'Premium Feature Ads',
                'code' => 'premium_feature_ads',
                'slug' => 'premium-feature-ads',
                'objectable_type' => 'App\\Models\\Post',
                'type' => 'usage_based',
                'price' => 2500.00,
                'discount' => 10.00,
                'total' => 2250.00,
                'quantity' => 1,
                'meta' => json_encode([
                    'duration_days' => 30,
                    'priority_level' => 'highest',
                    'features' => ['top_placement', 'highlighted', 'urgent_tag']
                ]),
                'duration' => 30,
                'priority_level' => 1,
                'is_featured' => 1,
                'status' => 'active',
            ],
            [
                'module_id' => $adsModuleId,
                'name' => 'Feature Ads',
                'code' => 'feature_ads',
                'slug' => 'feature-ads',
                'objectable_type' => 'App\\Models\\Post',
                'type' => 'usage_based',
                'price' => 1000.00,
                'discount' => 0,
                'total' => 1000.00,
                'quantity' => 1,
                'meta' => json_encode([
                    'duration_days' => 15,
                    'priority_level' => 'high',
                    'features' => ['top_placement', 'highlighted']
                ]),
                'duration' => 15,
                'priority_level' => 2,
                'is_featured' => 1,
                'status' => 'active',
            ],
            [
                'module_id' => $adsModuleId,
                'name' => 'Standard Ads',
                'code' => 'standard_ads',
                'slug' => 'standard-ads',
                'objectable_type' => 'App\\Models\\Post',
                'type' => 'usage_based',
                'price' => 500.00,
                'discount' => 0,
                'total' => 500.00,
                'quantity' => 1,
                'meta' => json_encode([
                    'duration_days' => 7,
                    'priority_level' => 'medium',
                    'features' => ['standard_placement']
                ]),
                'duration' => 7,
                'priority_level' => 3,
                'is_featured' => 0,
                'status' => 'active',
            ],
            [
                'module_id' => $adsModuleId,
                'name' => 'Basic Ads',
                'code' => 'basic_ads',
                'slug' => 'basic-ads',
                'objectable_type' => 'App\\Models\\Post',
                'type' => 'usage_based',
                'price' => 200.00,
                'discount' => 0,
                'total' => 200.00,
                'quantity' => 1,
                'meta' => json_encode([
                    'duration_days' => 3,
                    'priority_level' => 'low',
                    'features' => ['basic_placement']
                ]),
                'duration' => 3,
                'priority_level' => 4,
                'is_featured' => 0,
                'status' => 'active',
            ],
            [
                'module_id' => $adsModuleId,
                'name' => 'Free Ads',
                'code' => 'free_ads',
                'slug' => 'free-ads',
                'objectable_type' => 'App\\Models\\Post',
                'type' => 'usage_based',
                'price' => 0.00,
                'discount' => 0,
                'total' => 0.00,
                'quantity' => 1,
                'meta' => json_encode([
                    'duration_days' => 1,
                    'priority_level' => 'lowest',
                    'features' => ['basic_placement'],
                    'limitations' => ['max_per_user' => 3, 'max_per_month' => 10]
                ]),
                'duration' => 1,
                'priority_level' => 5,
                'is_featured' => 0,
                'status' => 'active',
            ],

            // Services Module Products
            [
                'module_id' => $servicesModuleId,
                'name' => 'Premium Vehicle Inspection',
                'code' => 'premium_inspection',
                'slug' => 'premium-vehicle-inspection',
                'objectable_type' => 'App\\Models\\AuctionSheetDetail',
                'type' => 'usage_based',
                'price' => 5000.00,
                'discount' => 15.00,
                'total' => 4250.00,
                'quantity' => 1,
                'meta' => json_encode([
                    'inspection_type' => 'comprehensive',
                    'features' => ['full_report', 'photos', 'video_inspection', 'expert_consultation'],
                    'turnaround_time' => '24_hours'
                ]),
                'duration' => null,
                'priority_level' => 1,
                'is_featured' => 1,
                'status' => 'active',
            ],
            [
                'module_id' => $servicesModuleId,
                'name' => 'Standard Vehicle Inspection',
                'code' => 'standard_inspection',
                'slug' => 'standard-vehicle-inspection',
                'objectable_type' => 'App\\Models\\AuctionSheetDetail',
                'type' => 'usage_based',
                'price' => 3000.00,
                'discount' => 0,
                'total' => 3000.00,
                'quantity' => 1,
                'meta' => json_encode([
                    'inspection_type' => 'standard',
                    'features' => ['basic_report', 'photos'],
                    'turnaround_time' => '48_hours'
                ]),
                'duration' => null,
                'priority_level' => 2,
                'is_featured' => 0,
                'status' => 'active',
            ],
            [
                'module_id' => $servicesModuleId,
                'name' => 'Basic Vehicle Inspection',
                'code' => 'basic_inspection',
                'slug' => 'basic-vehicle-inspection',
                'objectable_type' => 'App\\Models\\AuctionSheetDetail',
                'type' => 'usage_based',
                'price' => 1500.00,
                'discount' => 0,
                'total' => 1500.00,
                'quantity' => 1,
                'meta' => json_encode([
                    'inspection_type' => 'basic',
                    'features' => ['basic_report'],
                    'turnaround_time' => '72_hours'
                ]),
                'duration' => null,
                'priority_level' => 3,
                'is_featured' => 0,
                'status' => 'active',
            ],
            [
                'module_id' => $servicesModuleId,
                'name' => 'Auction Access',
                'code' => 'auction_access',
                'slug' => 'auction-access',
                'objectable_type' => 'App\\Models\\AuctionSheetDetail',
                'type' => 'time_based',
                'price' => 2000.00,
                'discount' => 20.00,
                'total' => 1600.00,
                'quantity' => 1,
                'meta' => json_encode([
                    'access_level' => 'premium',
                    'features' => ['live_bidding', 'vehicle_history', 'price_alerts'],
                    'duration_days' => 30
                ]),
                'duration' => 30,
                'priority_level' => 2,
                'is_featured' => 1,
                'status' => 'active',
            ],
            [
                'module_id' => $servicesModuleId,
                'name' => 'Vehicle History Report',
                'code' => 'vehicle_history',
                'slug' => 'vehicle-history-report',
                'objectable_type' => null,
                'type' => 'usage_based',
                'price' => 800.00,
                'discount' => 0,
                'total' => 800.00,
                'quantity' => 1,
                'meta' => json_encode([
                    'report_type' => 'comprehensive',
                    'features' => ['accident_history', 'ownership_history', 'service_records'],
                    'delivery_time' => 'instant'
                ]),
                'duration' => null,
                'priority_level' => 3,
                'is_featured' => 0,
                'status' => 'active',
            ],
            [
                'module_id' => $servicesModuleId,
                'name' => 'Expert Consultation',
                'code' => 'expert_consultation',
                'slug' => 'expert-consultation',
                'objectable_type' => null,
                'type' => 'usage_based',
                'price' => 1200.00,
                'discount' => 0,
                'total' => 1200.00,
                'quantity' => 1,
                'meta' => json_encode([
                    'consultation_type' => 'vehicle_expert',
                    'duration_minutes' => 30,
                    'features' => ['video_call', 'written_report', 'follow_up_support']
                ]),
                'duration' => null,
                'priority_level' => 4,
                'is_featured' => 0,
                'status' => 'active',
            ],
        ];

        foreach ($products as $product) {
            DB::table('subscription_products')->updateOrInsert(
                ['code' => $product['code']],
                array_merge($product, [
                    'updated_at' => $now,
                    'created_at' => $now,
                ]),
            );
        }
    }
}
