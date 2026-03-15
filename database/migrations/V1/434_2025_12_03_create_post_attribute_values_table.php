<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('post_attribute_values', function (Blueprint $table): void {
            $table->id();
            
            $table->foreignId('post_id')
                ->constrained('posts')
                ->cascadeOnDelete();
            
            $table->foreignId('attribute_id')
                ->constrained('attributes')
                ->cascadeOnDelete();
            
            $table->foreignId('attribute_value_id')
                ->nullable()
                ->constrained('attribute_values')
                ->cascadeOnDelete();
            
            // For custom text values (when attribute_value_id is null)
            $table->text('value')->nullable();
            
            $table->timestamps();
            
            // Note: allow multiple rows per (post_id, attribute_id) to support multi-select/checkbox attributes
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('post_attribute_values');
    }
};
