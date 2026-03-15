<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::dropIfExists('post_colors');
    }

    public function down(): void
    {
        Schema::create('post_colors', function (Blueprint $table): void {
            $table->id()->primary();
            $table->ulid('ulid')->unique();

            $table
                ->foreignId('post_id')
                ->index()
                ->constrained('posts')
                ->cascadeOnDelete();
            $table
                ->foreignId('color_id')
                ->index()
                ->constrained('colors')
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }
};
