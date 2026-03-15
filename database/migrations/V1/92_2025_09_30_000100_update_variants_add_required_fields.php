<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('variants', function (Blueprint $table): void {
            if (! Schema::hasColumn('variants', 'currency')) {
                $table->string('currency', 10)->default('PKR')->after('price');
            }
            if (! Schema::hasColumn('variants', 'status')) {
                $table->string('status', 32)->default('coming_soon')->after('currency');
            }
            if (! Schema::hasColumn('variants', 'launch_year')) {
                $table->unsignedSmallInteger('launch_year')->nullable()->after('status');
            }
            if (! Schema::hasColumn('variants', 'sub_category_id')) {
                $table->foreignId('sub_category_id')
                    ->nullable(false)
                    ->after('model_id')
                    ->constrained('sub_categories')
                    ->cascadeOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('variants', function (Blueprint $table): void {
            if (Schema::hasColumn('variants', 'sub_category_id')) {
                $table->dropConstrainedForeignId('sub_category_id');
            }
            if (Schema::hasColumn('variants', 'launch_year')) {
                $table->dropColumn('launch_year');
            }
            if (Schema::hasColumn('variants', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('variants', 'currency')) {
                $table->dropColumn('currency');
            }
        });
    }
};
