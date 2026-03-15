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
        Schema::table('users_quota_histories', function (Blueprint $table) {
            $table->enum('payment_method', array_keys(PaymentMethods::payment_methods))
                    ->nullable()
                    ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users_quota_histories', function (Blueprint $table) {
            $table->enum('payment_method', array_keys(PaymentMethods::payment_methods))
                    ->nullable()
                    ->change();
        });
    }
};
