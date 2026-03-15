<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('subscription_entitlements', function (Blueprint $table): void {
            $table->id()->primary();
            
            $table->foreignId('subscription_id')
                ->index()
                ->constrained('subscriptions')
                ->cascadeOnDelete();
            
            $table->foreignId('product_id')
                ->index()
                ->constrained('subscription_products')
                ->cascadeOnDelete();
            
            $table->integer('expiring_unit');
            $table->integer('used_quantity')->default(0);
            $table->integer('remaining_quantity');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_entitlements');
    }
};
