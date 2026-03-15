<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('subscription_plans', function (Blueprint $table): void {
            $table->id()->primary();
            
            $table->string('name');
            $table->string('code')->unique();
            $table->enum('billing_cycle', ['default', '30_days'])->default('default');
            $table->decimal('price_per_cycle', 10, 2);
            $table->boolean('auto_refund')->default(false);
            $table->decimal('discount', 10, 2)->default(0);
            
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_plans');
    }
};
