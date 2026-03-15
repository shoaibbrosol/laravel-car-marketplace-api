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
        Schema::create('inspection_sections', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('key', 255);
            $table->decimal('score', 8, 2)->default(0); // section max/weight
            $table->unsignedInteger('sort_order')->default(0);

            $table->foreignId('inspection_group_id')->constrained('inspection_groups')->cascadeOnDelete();
            $table->timestamps();

            $table->index(['inspection_group_id', 'sort_order'], 'idx_sections_group_sort');
            $table->unique(['inspection_group_id', 'name'], 'uq_sections_group_name');
            $table->unique(['inspection_group_id', 'key'], 'uq_sections_group_key');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inspection_sections');
    }
};
