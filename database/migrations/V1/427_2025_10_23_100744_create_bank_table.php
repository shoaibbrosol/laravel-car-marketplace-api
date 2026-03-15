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
        if (!Schema::hasTable('banks')) {
            Schema::create('banks', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug');
                $table->float('processing_fee')->default(0.0);
                $table->float('minimum_amount')->default(0.0);
                $table->float('maximum_amount')->default(0.0);
                $table->json('production_keys')->nullable();
                $table->json('sandbox_keys')->nullable();
                $table->boolean('is_production')->default(false);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banks');
    }
};
