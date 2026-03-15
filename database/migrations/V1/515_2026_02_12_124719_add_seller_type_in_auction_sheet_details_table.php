<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('auction_sheet_details', function (Blueprint $table) {
            if (!Schema::hasColumn('auction_sheet_details', 'seller_type')) {
                $table->enum('seller_type', ['dealer', 'individual'])->default('individual');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('auction_sheet_details', function (Blueprint $table) {
            if (Schema::hasColumn('auction_sheet_details', 'seller_type')) {
                $table->dropColumn('seller_type');
            }
        });
    }
};
