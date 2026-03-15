<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table): void {
            if (Schema::hasColumn('payments', 'settled_order')) {
                $table->dropColumn('settled_order');
            }

            if (Schema::hasColumn('payments', 'settled_amount')) {
                $table->dropColumn('settled_amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table): void {
            if (! Schema::hasColumn('payments', 'settled_order')) {
                $table->json('settled_order')->nullable();
            }

            if (! Schema::hasColumn('payments', 'settled_amount')) {
                $table->decimal('settled_amount', 10, 2)->default(0);
            }
        });
    }
};
