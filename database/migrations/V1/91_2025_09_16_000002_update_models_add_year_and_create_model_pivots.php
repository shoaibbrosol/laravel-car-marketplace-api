<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        // Update models table: add year_id, drop make_id
        Schema::table('models', function (Blueprint $table): void {
            // if (! Schema::hasColumn('models', 'year_id')) {
            //     $table->foreignId('year_id')->after('sort_order')->nullable()->index()->constrained('years')->cascadeOnDelete();
            // }
            if (Schema::hasColumn('models', 'make_id')) {
                $table->dropConstrainedForeignId('make_id');
            }
        });

        // Create model_make pivot
        if ( ! Schema::hasTable('make_model')) {
            Schema::create('make_model', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('make_id')->constrained('makes')->cascadeOnDelete();
                $table->foreignId('model_id')->constrained('models')->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['make_id', 'model_id']);
            });
        }

        // Create model_sub_category pivot
        if ( ! Schema::hasTable('model_sub_category')) {
            Schema::create('model_sub_category', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('model_id')->constrained('models')->cascadeOnDelete();
                $table->foreignId('sub_category_id')->constrained('sub_categories')->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['model_id', 'sub_category_id']);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('model_sub_category')) {
            Schema::dropIfExists('model_sub_category');
        }

        if (Schema::hasTable('make_model')) {
            Schema::dropIfExists('make_model');
        }

        Schema::table('models', function (Blueprint $table): void {
            // if (Schema::hasColumn('models', 'year_id')) {
            //     $table->dropConstrainedForeignId('year_id');
            // }
            if ( ! Schema::hasColumn('models', 'make_id')) {
                $table->foreignId('make_id')->nullable()->index()->constrained('makes')->cascadeOnDelete();
            }
        });
    }
};
