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
            if (!Schema::hasColumn('auction_sheet_details', 'lot_id')) {
                $table->string('lot_id')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('auction_sheet_details', function (Blueprint $table) {
            if (Schema::hasColumn('auction_sheet_details', 'lot_id')) {
                $table->dropColumn('lot_id');
            }
        });
    }
};
