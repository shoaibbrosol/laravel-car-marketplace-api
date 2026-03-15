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
        Schema::create('sub_category_attributes', function (Blueprint $table) {
            $table->id()->primary();

            $table
                ->foreignId('sub_category_id')
                ->index()
                ->constrained('sub_categories')
                ->cascadeOnDelete();

            $table
                ->foreignId('attribute_id')
                ->index()
                ->constrained('attributes')
                ->cascadeOnDelete();

            $table->unique(['sub_category_id', 'attribute_id'], 'uniq_subcat_attr');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_category_attributes');
    }
};
