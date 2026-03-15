<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('attribute_values', function (Blueprint $table): void {
            $table->id()->primary();
            $table->ulid('ulid')->unique();

            $table->string('value')->nullable();
            $table->integer('sort_order')->default(0);
            $table->string('name');
            $table->string('slug');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_default')->default(false);
            $table
            ->foreignId('attribute_id')
            ->index()
            ->constrained('attributes')
            ->cascadeOnDelete();
            
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attribute_values');
    }
};
