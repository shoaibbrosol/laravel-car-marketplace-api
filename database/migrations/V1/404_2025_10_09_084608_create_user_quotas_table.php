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
        if (!Schema::hasTable('users_quotas')) {
            Schema::create('users_quotas', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('user_id')->unsigned();
                $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
                $table->integer('credit')->nullable();
                $table->date('validity')->nullable();
                $table->enum('quota_type', QuotaEnums::types)->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users_quotas');
    }
};
