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
      /*   if (Schema::hasTable('auction_sheets') && !Schema::hasColumns('auction_sheets', ['auction_id', 'report_data'])) {
            Schema::drop('auction_sheets');
            Schema::create('auction_sheets', function (Blueprint $table) {
                $table->id();
                $table->string('chassis_number')->nullable();
                $table->string('auction_id')->nullable();
                $table->text('report_data')->nullable();
                $table->softDeletes();
                $table->timestamps();
            });
        } else {
            if (!Schema::hasTable('auction_sheets')) {
                Schema::create('auction_sheets', function (Blueprint $table) {
                    $table->id();
                    $table->string('chassis_number')->nullable();
                    $table->string('auction_id')->nullable();
                    $table->text('report_data')->nullable();
                    $table->softDeletes();
                    $table->timestamps();
                });
            }
        } */
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::dropIfExists('auction_sheets');
    }
};
