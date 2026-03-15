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
        if (!Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $table) {
                $table->id();
                $table->string('order_number')->unique();
                $table->foreignId('customer_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('payment_gateway_id')->nullable()->constrained('payment_gateways')->nullOnDelete();
                $table->integer('quantity')->default(1);
                $table->float('sub_total')->default(0.0);
                $table->float('processing_fee')->default(0.0);
                $table->float('discount')->default(0.0);
                $table->float('total_amount')->default(0.0);
                $table->enum('status', ['pending', 'accepted', 'rejected', 'completed'])->default('pending');
                $table->enum('payment_status', ['unpaid', 'paid', 'failed', 'cancelled'])->default('unpaid');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
