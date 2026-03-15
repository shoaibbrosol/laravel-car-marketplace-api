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
        if (!Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->constrained()->cascadeOnDelete();
                $table->foreignId('payment_gateway_id')->constrained()->cascadeOnDelete();
                $table->string('transaction_number')->nullable();
                $table->enum('status', ['pending', 'paid', 'failed'])->default('pending');
                $table->json('success_response')->nullable();
                $table->json('failed_response')->nullable();
                $table->decimal('amount', 10, 2)->nullable();
                $table->json('meta')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
