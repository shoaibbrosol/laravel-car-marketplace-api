<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('posts')) {
            DB::statement(
                "ALTER TABLE `posts` MODIFY COLUMN `status` ENUM('pending','active','sold','rejected','non_active','expired') NOT NULL DEFAULT 'pending'",
            );
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('posts')) {
            // Normalize any 'expired' values before reverting enum definition
            DB::statement("UPDATE `posts` SET `status` = 'pending' WHERE `status` = 'expired'");
            DB::statement(
                "ALTER TABLE `posts` MODIFY COLUMN `status` ENUM('pending','active','sold','rejected','non_active') NOT NULL DEFAULT 'pending'",
            );
        }
    }
};
