<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table): void {
            $table->id()->primary();
            $table->ulid('ulid')->unique();
            
            $table->string('name');
            $table->decimal('price', 10, 2);
            $table->string('display_name')->nullable();
            $table->text('description')->nullable();
            $table->string('slug')->unique();
            $table->string('icon')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_default')->default(false);
            $table->integer('sort_order')->default(0);

            $table
                ->foreignId('variant_id')
                ->index()
                ->constrained('variants')
                ->cascadeOnDelete();
            $table
                ->foreignId('brand_sub_category_id')
                ->index()
                ->constrained('brand_sub_categories')
                ->cascadeOnDelete();
            $table
                ->foreignId('user_id')
                ->index()
                ->constrained('users')
                ->cascadeOnDelete();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
