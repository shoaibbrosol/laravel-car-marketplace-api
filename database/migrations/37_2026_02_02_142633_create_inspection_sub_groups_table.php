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
        Schema::create('inspection_sub_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->foreignId('inspection_group_id')->constrained('inspection_groups')->cascadeOnDelete();
            $table->timestamps();

            $table->index(['inspection_group_id', 'name'], 'idx_subgroups_group_name');
            $table->unique(['inspection_group_id', 'name'], 'uq_subgroups_group_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inspection_sub_groups');
    }
};
