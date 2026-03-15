<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration {
    public function up(): void
    {
        DB::statement('ALTER TABLE `order_items` ADD COLUMN `subscription_product_id` BIGINT UNSIGNED NULL AFTER `item_id`');

        DB::statement(<<<SQL
UPDATE order_items oi
JOIN subscription_products sp ON sp.legacy_item_id = oi.item_id
SET oi.subscription_product_id = sp.id
WHERE oi.item_id IS NOT NULL
SQL);

        DB::statement('ALTER TABLE `order_items` DROP FOREIGN KEY `order_items_item_id_foreign`');
        DB::statement('ALTER TABLE `order_items` DROP COLUMN `item_id`');

        DB::statement('ALTER TABLE `order_items` ADD CONSTRAINT `order_items_subscription_product_id_foreign` FOREIGN KEY (`subscription_product_id`) REFERENCES `subscription_products`(`id`) ON DELETE SET NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE `order_items` DROP FOREIGN KEY `order_items_subscription_product_id_foreign`');

        DB::statement('ALTER TABLE `order_items` ADD COLUMN `item_id` BIGINT UNSIGNED NULL AFTER `order_id`');

        DB::statement(<<<SQL
UPDATE order_items oi
JOIN subscription_products sp ON sp.id = oi.subscription_product_id
SET oi.item_id = sp.legacy_item_id
WHERE oi.subscription_product_id IS NOT NULL
SQL);

        DB::statement('ALTER TABLE `order_items` DROP COLUMN `subscription_product_id`');

        DB::statement('ALTER TABLE `order_items` ADD CONSTRAINT `order_items_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `items`(`id`) ON DELETE SET NULL');
    }
};
