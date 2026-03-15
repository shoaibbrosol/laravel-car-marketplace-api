<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        // Drop year_id from makes if exists
        Schema::table('makes', function (Blueprint $table): void {
            if (Schema::hasColumn('makes', 'year_id')) {
                $table->dropConstrainedForeignId('year_id');
            }
        });

        // Create make_sub_category pivot
        if (! Schema::hasTable('make_sub_category')) {
            Schema::create('make_sub_category', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('make_id')->constrained('makes')->cascadeOnDelete();
                $table->foreignId('sub_category_id')->constrained('sub_categories')->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['make_id', 'sub_category_id']);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('make_sub_category')) {
            Schema::dropIfExists('make_sub_category');
        }

        Schema::table('makes', function (Blueprint $table): void {
            if (! Schema::hasColumn('makes', 'year_id')) {
                $table->foreignId('year_id')->nullable()->index()->constrained('years')->cascadeOnDelete();
            }
        });
    }
};
