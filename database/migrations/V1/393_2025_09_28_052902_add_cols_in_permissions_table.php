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
        Schema::table('permissions', function (Blueprint $table) {
            if (!Schema::hasColumns('permissions', ['sort_order', 'is_active', 'is_default'])) {
                $table->integer('sort_order')->after('sub_module_name')->default(0);
                $table->boolean('is_active')->after('sort_order')->default(true);
                $table->boolean('is_default')->after('is_active')->default(false);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permissions', function (Blueprint $table) {
            if (Schema::hasColumns('permissions', ['sort_order', 'is_active', 'is_default'])) {
                $table->dropColumn('sort_order');
                $table->dropColumn('is_active');
                $table->dropColumn('is_default');
            }
        });
    }
};
