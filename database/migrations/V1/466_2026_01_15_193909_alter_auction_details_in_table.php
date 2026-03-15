<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE `auction_sheet_details`
	CHANGE COLUMN `status` `status` ENUM('pending','approved','delivered','cancelled','rejected','failed','completed','opened') NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci' AFTER `is_quota`");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        
    }
};
