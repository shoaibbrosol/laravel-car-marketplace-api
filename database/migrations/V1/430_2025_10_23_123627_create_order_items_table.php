<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('order_items')) {
            Schema::create('order_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
                $table->morphs('objectable');
                $table->integer('quantity')->default(1);
                $table->float('price')->default(0.0);
                $table->float('sub_total')->default(0.0);
                $table->float('discount')->default(0.0);
                $table->float('total_amount')->default(0.0);
                $table->foreignId('item_id')->nullable()->constrained('items')->nullOnDelete();
                $table->json('meta_data')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
