<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration {
    public function up(): void
    {
        DB::statement('ALTER TABLE `subscription_products` DROP FOREIGN KEY `subscription_products_module_id_foreign`');
        DB::statement('ALTER TABLE `subscription_products` MODIFY `module_id` BIGINT UNSIGNED NULL');
        DB::statement('ALTER TABLE `subscription_products` ADD CONSTRAINT `subscription_products_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules`(`id`) ON DELETE SET NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE `subscription_products` DROP FOREIGN KEY `subscription_products_module_id_foreign`');
        DB::statement('ALTER TABLE `subscription_products` MODIFY `module_id` BIGINT UNSIGNED NOT NULL');
        DB::statement('ALTER TABLE `subscription_products` ADD CONSTRAINT `subscription_products_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules`(`id`) ON DELETE CASCADE');
    }
};
