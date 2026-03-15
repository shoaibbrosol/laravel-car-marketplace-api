<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('subscription_products', function (Blueprint $table): void {
            $table->unsignedBigInteger('legacy_item_id')->nullable()->unique()->after('id');
        });
    }

    public function down(): void
    {
        Schema::table('subscription_products', function (Blueprint $table): void {
            $table->dropUnique(['legacy_item_id']);
            $table->dropColumn('legacy_item_id');
        });
    }
};
