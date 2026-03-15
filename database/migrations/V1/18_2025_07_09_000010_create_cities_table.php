<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('provinces', function (Blueprint $table): void {
            $table->id()->primary();
            $table->string('name')->nullable();
            $table->string('slug')->unique();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_default')->default(false);
            $table->integer('sort_order')->default(0);
            $table
                ->foreignId('country_id')
                ->index()
                ->constrained('countries')
                ->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('cities', function (Blueprint $table): void {
            $table->id()->primary();
            $table->string('name')->nullable();
            $table->string('slug')->unique();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_default')->default(false);
            $table->integer('sort_order')->default(0);
            $table
                ->foreignId('province_id')
                ->index()
                ->constrained('provinces')
                ->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('provinces');
        Schema::dropIfExists('cities');

    }
};
