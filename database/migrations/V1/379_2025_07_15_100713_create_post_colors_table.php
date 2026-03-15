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
        Schema::create('post_colors', function (Blueprint $table) {
            $table->id()->primary();
            $table->ulid('ulid')->unique();

            $table
                ->foreignId('post_id')
                ->index()
                ->constrained('posts')
                ->cascadeOnDelete();
            $table
                ->foreignId('color_id')
                ->index()
                ->constrained('colors')
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('post_colors');
    }
};
