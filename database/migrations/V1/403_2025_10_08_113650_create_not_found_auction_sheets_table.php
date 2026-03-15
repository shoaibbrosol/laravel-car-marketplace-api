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
        if (!Schema::hasTable('not_found_auction_sheets')) {
            Schema::create('not_found_auction_sheets', function (Blueprint $table) {
                $table->id();
                $table->integer('auth_user_id')->nullable();
                $table->string('chassis_no')->nullable();
                $table->longText('data')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('not_found_auction_sheets');
    }
};
