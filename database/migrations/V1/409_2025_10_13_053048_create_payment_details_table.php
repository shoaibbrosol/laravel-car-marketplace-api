<?php

use App\Enums\Admin\v1\PaymentMethods;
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
        Schema::create('payment_details', function (Blueprint $table) {
            $table->id();
            $table->morphs('paymentable');
            $table->string('transaction_id', 1000)->nullable();
            $table->string('transaction_number', 1000)->nullable();
            $table->enum('payment_method', array_keys(PaymentMethods::payment_methods))->nullable();
            $table->enum('payment_status', array_values(PaymentMethods::payment_status))->nullable();
            $table->string('response', 1000)->nullable();
            $table->float('amount')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_details');
    }
};
