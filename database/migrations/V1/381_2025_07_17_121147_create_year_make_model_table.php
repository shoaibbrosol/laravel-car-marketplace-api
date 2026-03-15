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
        Schema::create('year_make_model', function (Blueprint $table) {
            $table->id()->primary();

            $table->foreignId('year_id')->constrained('years')->cascadeOnDelete();
            $table->foreignId('make_id')->constrained('makes')->cascadeOnDelete();
            $table->foreignId('model_id')->constrained('models')->cascadeOnDelete();

            $table->softDeletes();
            $table->timestamps();
            $table->unique(['year_id', 'make_id', 'model_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('year_make_model');
    }
};
