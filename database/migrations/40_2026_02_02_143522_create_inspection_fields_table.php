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
        Schema::create('inspection_fields', function (Blueprint $table) {
            $table->id();

            $table->string('name', 255);
            $table->string('key', 255);
            $table->decimal('score', 8, 2)->default(0);
            $table->unsignedInteger('sort_order')->default(0);

            $table->enum('type', ['input', 'select', 'multi_select'])->default('select');

            $table->foreignId('inspection_section_id')->constrained('inspection_sections')->cascadeOnDelete();

            $table->foreignId('inspection_sub_group_id')->nullable()
                ->constrained('inspection_sub_groups')->nullOnDelete();

            $table->foreignId('inspector_sub_group_id')->nullable()
                ->constrained('inspector_sub_groups')->nullOnDelete();

            $table->timestamps();

            $table->index(['inspection_section_id', 'sort_order'], 'idx_fields_section_sort');
            $table->index(['inspection_sub_group_id'], 'idx_fields_subgroup');
            $table->index(['inspector_sub_group_id'], 'idx_fields_inspector_subgroup');

            //$table->unique(['inspection_section_id', 'name'], 'uq_fields_section_fieldname');
            $table->unique(['inspection_section_id', 'key'], 'uq_fields_section_fieldkey');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inspection_fields');
    }
};
