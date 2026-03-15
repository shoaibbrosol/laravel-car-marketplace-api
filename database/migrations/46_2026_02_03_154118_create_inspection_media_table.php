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
        Schema::create('inspection_media', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('disk')->default('local');
            $table->string('local_path', 500)->nullable();
            $table->string('s3_path', 500)->nullable();
            $table->unsignedBigInteger('mediable_id');
            $table->string('mediable_type', 191);
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('status');
            $table->text('error')->nullable();

            $table->timestamps();
            $table->index(['mediable_type', 'mediable_id'], 'idx_inspection_media_mediable');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inspection_media');
    }
};
