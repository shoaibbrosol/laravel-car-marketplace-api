<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('subscription_plans', function (Blueprint $table): void {
            $table->unsignedInteger('billing_cycle_days')->default(30)->after('description');
        });

        if (Schema::hasColumn('subscription_plans', 'billing_cycle')) {
            DB::table('subscription_plans')
                ->where('billing_cycle', '30_days')
                ->update(['billing_cycle_days' => 30]);

            DB::table('subscription_plans')
                ->where('billing_cycle', 'default')
                ->update(['billing_cycle_days' => 30]);

            Schema::table('subscription_plans', function (Blueprint $table): void {
                $table->dropColumn('billing_cycle');
            });
        }
    }

    public function down(): void
    {
        Schema::table('subscription_plans', function (Blueprint $table): void {
            $table->enum('billing_cycle', ['default', '30_days'])->default('default')->after('description');
        });

        Schema::table('subscription_plans', function (Blueprint $table): void {
            $table->dropColumn('billing_cycle_days');
        });
    }
};
