<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table): void {
            $table->id()->primary();
            $table->ulid('ulid')->unique();

            $table->string('name')->nullable();
            $table->enum('plan_type', ['promotion', 'subscription']);
            $table->enum('applied_on', ['product', 'post', 'inspection', 'auction']);
            $table->decimal('price', 10, 2);
            $table->decimal('discount_price', 10, 2);
            $table->json('plan_details')->nullable();
            $table->integer('quantity')->default(1);
            $table->string('display_name')->nullable();
            $table->text('description')->nullable();
            $table->string('slug')->unique();
            $table->string('icon')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_default')->default(false);
            $table->integer('sort_order')->default(0);
            
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
