<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            if ( ! Schema::hasColumn('orders', 'settled_order')) {
                $table->json('settled_order')->nullable();
            }

            if ( ! Schema::hasColumn('orders', 'settled_amount')) {
                $table->decimal('settled_amount', 10, 2)->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            if (Schema::hasColumn('orders', 'settled_order')) {
                $table->dropColumn('settled_order');
            }

            if (Schema::hasColumn('orders', 'settled_amount')) {
                $table->dropColumn('settled_amount');
            }
        });
    }
};
