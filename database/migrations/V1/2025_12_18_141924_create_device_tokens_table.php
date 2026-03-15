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
        if (!Schema::hasTable('device_tokens')) {
            Schema::create('device_tokens', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->string('device_id', 255)->nullable();
                $table->text('device_token')->nullable();
                $table->enum('platform', ['android', 'ios', 'web'])->nullable();
                $table->string('fcm_instance', 50)->default('default');
                $table->timestamps();
                $table->softDeletes();
                // Indexes
                $table->index(['user_id']);
                $table->unique(['user_id', 'device_id'], 'unique_device_per_user');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('device_tokens');
    }
};
