<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('variant_attribute_values', function (Blueprint $table): void {
            $table->id()->primary();
            $table->ulid('ulid')->unique();

            $table->string('custom_value')->nullable();

            $table
                ->foreignId('variant_id')
                ->index()
                ->constrained('variants')
                ->cascadeOnDelete();
            $table
                ->foreignId('attribute_id')
                ->index()
                ->constrained('attributes')
                ->cascadeOnDelete();
            $table
                ->foreignId('attribute_value_id')
                ->index()
                ->constrained('attribute_values')
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('variant_attribute_values');
    }
};
