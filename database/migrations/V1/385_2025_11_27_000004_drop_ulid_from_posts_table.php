<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table): void {
            // Drop unique index if it exists, then drop the column
            if (Schema::hasColumn('posts', 'ulid')) {
                // Some drivers require dropping index explicitly
                try { $table->dropUnique('posts_ulid_unique'); } catch (\Throwable $e) {}
                $table->dropColumn('ulid');
            }
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table): void {
            if (!Schema::hasColumn('posts', 'ulid')) {
                $table->ulid('ulid')->unique()->after('id');
            }
        });
    }
};
