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
        Schema::create('inspection_report_field_options', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('inspection_report_field_id');
            $table->unsignedBigInteger('inspection_field_option_id')->nullable();
            $table->string('coordinates')->nullable();
            $table->text('value')->nullable();
            $table->decimal('score', 8, 2)->default(0);

            $table->timestamps();

            // INDEXES
            $table->index('inspection_report_field_id', 'idx_rfo_report_field');
            $table->index('inspection_field_option_id', 'idx_rfo_field_option');

            // FOREIGN KEYS (SHORT NAMES ✅)
            $table->foreign(
                'inspection_report_field_id',
                'fk_rfo_report_field'
            )->references('id')
                ->on('inspection_report_fields')
                ->cascadeOnDelete();

            $table->foreign(
                'inspection_field_option_id',
                'fk_rfo_field_option'
            )->references('id')
                ->on('inspection_field_options')
                ->cascadeOnDelete();

            // UNIQUE (short name)
            $table->unique(
                ['inspection_report_field_id', 'inspection_field_option_id'],
                'uq_rfo_report_field_option'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inspection_report_field_options');
    }
};
