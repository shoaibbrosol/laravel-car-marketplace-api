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
        Schema::create('inspection_report_fields', function (Blueprint $table) {
            $table->id();

            $table->foreignId('inspection_report_id')->constrained('inspection_reports')->cascadeOnDelete();
            $table->foreignId('inspection_field_id')->constrained('inspection_fields')->cascadeOnDelete();

            $table->decimal('field_score', 8, 2)->default(0);
            $table->decimal('field_percentage', 8, 2)->default(0);
            $table->string('field_color', 50)->nullable();

            $table->timestamps();

            $table->unique(['inspection_report_id', 'inspection_field_id'], 'uq_report_field_once');
            $table->index(['inspection_report_id'], 'idx_report_fields_report');
            $table->index(['inspection_field_id'], 'idx_report_fields_field');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inspection_report_fields');
    }
};
