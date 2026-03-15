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
        Schema::create('inspection_reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('inspection_lead_id')->constrained('inspection_leads')->cascadeOnDelete();
            $table->foreignId('inspection_section_id')->constrained('inspection_sections')->cascadeOnDelete();
            $table->foreignId('inspector_sub_group_id')->constrained('inspector_sub_groups')->cascadeOnDelete();

            $table->decimal('section_score', 8, 2)->default(0);
            $table->decimal('section_percentage', 8, 2)->default(0);
            $table->string('section_color', 50)->nullable();

            $table->timestamps();

            $table->unique(['inspection_lead_id', 'inspection_section_id'], 'uq_report_lead_section');
            $table->index(['inspection_lead_id'], 'idx_reports_lead');
            $table->index(['inspection_section_id'], 'idx_reports_section');
            $table->index(['inspector_sub_group_id'], 'idx_reports_sub_group');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inspection_reports');
    }
};
