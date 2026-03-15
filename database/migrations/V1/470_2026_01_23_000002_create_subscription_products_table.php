<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('subscription_products', function (Blueprint $table): void {
            $table->id()->primary();
            
            $table->foreignId('module_id')
                ->index()
                ->constrained('modules')
                ->cascadeOnDelete();
            
            $table->string('name');
            $table->string('code')->unique();
            $table->enum('type', ['time_based', 'usage_based'])->default('time_based');
            $table->decimal('price', 10, 2);
            $table->string('duration')->nullable();
            $table->integer('priority_level')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->enum('status', ['active', 'inactive'])->default('active');
            
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_products');
    }
};
