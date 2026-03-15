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
        Schema::create('inspection_field_options', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('key', 255);
            $table->string('n_associated_fields')->nullable();
            $table->decimal('score', 8, 2)->default(0);
            $table->unsignedInteger('sort_order')->default(0);
            $table->enum('type', ['major', 'minor'])->default('major');
            $table->foreignId('inspection_field_id')->constrained('inspection_fields')->cascadeOnDelete();
            $table->timestamps();

            $table->index(['inspection_field_id', 'sort_order'], 'idx_field_options_field_sort');
            $table->unique(['inspection_field_id', 'name'], 'uq_field_options_field_name');
            $table->unique(['inspection_field_id', 'key'], 'uq_field_options_field_key');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inspection_field_options');
    }
};
