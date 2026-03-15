<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        // 1) Add make_id column to models if missing
        Schema::table('models', function (Blueprint $table): void {
            if ( ! Schema::hasColumn('models', 'make_id')) {
                $table->foreignId('make_id')->nullable()->index();
            }
        });

        // 2) Backfill make_id from make_model pivot (choose the smallest make_id when multiple)
        if (Schema::hasTable('make_model')) {
            // Ensure column exists before backfill
            if (Schema::hasColumn('models', 'make_id')) {
                // Use raw SQL for efficiency
                // Note: Works on MySQL/MariaDB
                DB::statement(<<<SQL
                    UPDATE models m
                    JOIN (
                        SELECT mm.model_id, MIN(mm.make_id) AS make_id
                        FROM make_model mm
                        GROUP BY mm.model_id
                    ) t ON t.model_id = m.id
                    SET m.make_id = t.make_id
                SQL);
            }
        }

        // 3) Add FK constraint for make_id
        Schema::table('models', function (Blueprint $table): void {
            // Drop any existing foreign key before re-adding to be safe
            // try { $table->dropForeign(['make_id']); } catch (\Throwable $e) {}
            if (Schema::hasColumn('models', 'make_id')) {
                $table->foreign('make_id')->references('id')->on('makes')->cascadeOnDelete();
            }
        });

        // 4) Drop make_model pivot as it's no longer used
        if (Schema::hasTable('make_model')) {
            Schema::dropIfExists('make_model');
        }
    }

    public function down(): void
    {
        // 1) Recreate make_model pivot
        if ( ! Schema::hasTable('make_model')) {
            Schema::create('make_model', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('make_id')->constrained('makes')->cascadeOnDelete();
                $table->foreignId('model_id')->constrained('models')->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['make_id', 'model_id']);
            });
        }

        // 2) Backfill pivot from models.make_id
        if (Schema::hasColumn('models', 'make_id')) {
            // Insert pairs where make_id is set
            DB::statement(<<<SQL
                INSERT IGNORE INTO make_model (make_id, model_id, created_at, updated_at)
                SELECT m.make_id, m.id, NOW(), NOW()
                FROM models m
                WHERE m.make_id IS NOT NULL
            SQL);
        }

        // 3) Drop FK and column make_id from models
        Schema::table('models', function (Blueprint $table): void {
            if (Schema::hasColumn('models', 'make_id')) {
                $table->dropConstrainedForeignId('make_id');
            }
        });
    }
};
