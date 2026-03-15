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
        Schema::table('users_quota_histories', function (Blueprint $table) {
            if (!Schema::hasColumn('users_quota_histories', 'assigned_credit')) {
                $table->integer('assigned_credit')->nullable();
            }
           
            if (!Schema::hasColumn('users_quota_histories', 'validity')) {
                $table->string('validity')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users_quota_histories', function (Blueprint $table) {
            if (Schema::hasColumn('users_quota_histories', 'assigned_credit')) {
                $table->dropColumn('assigned_credit');
            }
           
            if (Schema::hasColumn('users_quota_histories', 'validity')) {
                $table->dropColumn('validity');
            }
        });
    }
};
