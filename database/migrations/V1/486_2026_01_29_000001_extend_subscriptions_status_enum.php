<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration {
    public function up(): void
    {
        DB::statement("ALTER TABLE `subscriptions` MODIFY `status` ENUM('pending','active','completed','cancelled','expired') NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        DB::table('subscriptions')
            ->whereIn('status', ['cancelled', 'expired'])
            ->update(['status' => 'pending']);

        DB::statement("ALTER TABLE `subscriptions` MODIFY `status` ENUM('pending','active','completed') NOT NULL DEFAULT 'pending'");
    }
};
