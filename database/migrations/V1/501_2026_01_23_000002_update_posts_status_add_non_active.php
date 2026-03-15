<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        // Add new enum value 'non_active' to posts.status
        // Using raw SQL since Laravel schema doesn't support altering ENUM values directly
        if (Schema::hasTable('posts')) {
            DB::statement(
                "ALTER TABLE `posts` MODIFY COLUMN `status` ENUM('pending','active','sold','rejected','non_active') NOT NULL DEFAULT 'pending'",
            );
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('posts')) {
            // Normalize any 'non_active' values before reverting enum definition
            DB::statement("UPDATE `posts` SET `status` = 'pending' WHERE `status` = 'non_active'");
            DB::statement(
                "ALTER TABLE `posts` MODIFY COLUMN `status` ENUM('pending','active','sold','rejected') NOT NULL DEFAULT 'pending'",
            );
        }
    }
};
