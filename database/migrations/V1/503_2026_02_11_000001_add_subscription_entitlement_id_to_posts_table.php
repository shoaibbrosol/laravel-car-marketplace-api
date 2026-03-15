<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table): void {
            $table->foreignId('subscription_entitlement_id')
                ->nullable()
                ->index()
                ->constrained('subscription_entitlements')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table): void {
            $table->dropForeign(['subscription_entitlement_id']);
            $table->dropColumn('subscription_entitlement_id');
        });
    }
};
