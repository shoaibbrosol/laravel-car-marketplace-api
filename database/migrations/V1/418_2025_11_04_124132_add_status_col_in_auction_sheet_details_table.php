<?php

use App\Enums\Admin\v1\CommonEnums;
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
            if (!Schema::hasColumn('auction_sheet_details', 'status')) {
                $table->enum('status', CommonEnums::status)->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('auction_sheet_details', function (Blueprint $table) {
            if (Schema::hasColumn('auction_sheet_details', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
