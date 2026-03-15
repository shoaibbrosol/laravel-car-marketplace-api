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
        Schema::table('users_behalf', function (Blueprint $table) {
            if (!Schema::hasColumn('users_behalf', 'action')) {
                $table->string('action');
            }

            if (!Schema::hasColumn('users_behalf', 'action_by')) {
                $table->unsignedBigInteger('action_by')->nullable();
            }
        });

        // Add foreign key only if `users` table exists (prevents errors when running
        // this migration in isolation via --path before `users` migration has run).
        if (Schema::hasTable('users')) {
            Schema::table('users_behalf', function (Blueprint $table) {
                $table->foreign('action_by')->references('id')->on('users')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Fixes/removals: operate on the correct table name and remove columns if present
        if (Schema::hasTable('users_behalf')) {
            Schema::table('users_behalf', function (Blueprint $table) {
                if (Schema::hasColumn('users_behalf', 'action_by')) {
                    // Attempt to drop foreign key if present (if `users` exists and FK was created)
                    try {
                        $table->dropForeign(['action_by']);
                    } catch (\Throwable $e) {
                        // ignore if foreign key does not exist
                    }

                    $table->dropColumn('action_by');
                }

                if (Schema::hasColumn('users_behalf', 'action')) {
                    $table->dropColumn('action');
                }
            });
        }
    }
};
