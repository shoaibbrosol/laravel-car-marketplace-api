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
        Schema::table('auction_sheets', function (Blueprint $table) {
            if (!Schema::hasColumn('auction_sheets', 'lot_id')) {
                $table->string('lot_id')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('auction_sheets', function (Blueprint $table) {
            if (Schema::hasColumn('auction_sheets', 'lot_id')) {
                $table->dropColumn('lot_id');
            }
        });
    }
};
