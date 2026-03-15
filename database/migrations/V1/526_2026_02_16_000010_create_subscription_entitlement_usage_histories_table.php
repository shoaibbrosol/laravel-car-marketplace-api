<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('subscription_entitlement_usage_histories')) {
            return;
        }

        Schema::create('subscription_entitlement_usage_histories', function (Blueprint $table): void {
            $table->id();

            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('subscription_id')->constrained('subscriptions')->cascadeOnDelete();
            $table->foreignId('subscription_entitlement_id')->nullable();
            $table->foreign('subscription_entitlement_id', 'seuh_sub_ent_fk')
                ->references('id')
                ->on('subscription_entitlements')
                ->nullOnDelete();
            $table->foreignId('product_id')->constrained('subscription_products')->cascadeOnDelete();

            $table->string('product_slug')->index();
            $table->unsignedInteger('quantity')->default(1);

            $table->unsignedInteger('used_quantity_after')->nullable();
            $table->unsignedInteger('remaining_quantity_after')->nullable();

            $table->unsignedBigInteger('objectable_id')->nullable();
            $table->string('objectable_type')->nullable();

            $table->json('meta')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_entitlement_usage_histories');
    }
};
