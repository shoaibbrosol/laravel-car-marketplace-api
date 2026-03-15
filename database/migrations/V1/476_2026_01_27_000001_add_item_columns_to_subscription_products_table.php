<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscription_products', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('code');
            $table->string('objectable_type')->nullable()->after('slug');
            $table->decimal('discount', 10, 2)->default(0)->after('price');
            $table->decimal('total', 10, 2)->default(0)->after('discount');
            $table->integer('quantity')->default(1)->after('total');
            $table->json('meta')->nullable()->after('quantity');
        });
    }

    public function down(): void
    {
        Schema::table('subscription_products', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn([
                'slug',
                'objectable_type',
                'discount',
                'total',
                'quantity',
                'meta',
            ]);
        });
    }
};
