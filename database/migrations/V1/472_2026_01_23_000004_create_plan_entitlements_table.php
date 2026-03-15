<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('plan_entitlements', function (Blueprint $table): void {
            $table->id()->primary();
            
            $table->foreignId('product_id')
                ->index()
                ->constrained('subscription_products')
                ->cascadeOnDelete();
            
            $table->foreignId('plan_id')
                ->index()
                ->constrained('subscription_plans')
                ->cascadeOnDelete();
            
            $table->integer('monthly_unit');
            $table->timestamp('validity_date')->nullable();
            $table->boolean('rebate_allowed')->default(false);
            $table->integer('priority_level')->default(0);
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_entitlements');
    }
};
