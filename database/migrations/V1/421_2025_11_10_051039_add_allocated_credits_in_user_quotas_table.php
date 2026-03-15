<?php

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
        Schema::table('users_quotas', function (Blueprint $table) {
            if (!Schema::hasColumn('users_quotas', 'allocated_credit')) {
                $table->integer('allocated_credit')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users_quotas', function (Blueprint $table) {
            if (Schema::hasColumn('users_quotas', 'allocated_credit')) {
                $table->dropColumn('allocated_credit');
            }
        });
    }
};
