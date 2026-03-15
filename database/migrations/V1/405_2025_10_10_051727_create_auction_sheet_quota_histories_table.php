<?php

use App\Enums\Admin\v1\PaymentMethods;
use App\Enums\Admin\v1\QuotaEnums;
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
        if (!Schema::hasTable('users_quota_histories')) {
            Schema::create('users_quota_histories', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('quota_id')->unsigned();
                $table->foreign('quota_id')->references('id')->on('users_quotas')->cascadeOnDelete();
                $table->enum('payment_method', array_keys(PaymentMethods::payment_methods))->nullable();
                $table->enum('payment_status', array_values(PaymentMethods::payment_status))->nullable();
                $table->string('transaction_number')->nullable();
                $table->integer('old_credit')->nullable();
                $table->integer('new_credit')->nullable();
                $table->float('price')->nullable();
                $table->enum('status', QuotaEnums::statuses)->nullable();
                $table->integer('plan_id')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users_quota_histories');
    }
};
