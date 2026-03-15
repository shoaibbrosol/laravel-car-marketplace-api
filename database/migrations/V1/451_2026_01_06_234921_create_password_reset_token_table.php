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
        if (!Schema::hasTable('password_reset_token')) {
            Schema::create('password_reset_token', function (Blueprint $table) {
                $table->id();
                $table->string('token')->nullable();
                $table->string('token_lookup')->nullable();
                $table->bigInteger('user_id')->nullable();
                $table->boolean('status')->default(false);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('password_reset_token');
    }
};
