<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('subscription_products')) {
            Schema::table('subscription_products', function (Blueprint $table): void {
                $table->json('rules')->nullable()->after('price');
                $table->boolean('is_rollover')->default(false)->after('rules');
                $table->json('rollover_rule')->nullable()->after('is_rollover');

            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('subscription_products')) {
            Schema::table('subscription_products', function (Blueprint $table): void {
                $table->dropColumn(['rules', 'is_rollover', 'rollover_rule']);
            });
        }
    }
};
