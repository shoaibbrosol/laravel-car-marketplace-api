<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('attributes', function (Blueprint $table): void {
            if (! Schema::hasColumn('attributes', 'input_type')) {
                $table->string('input_type')->default('text')->after('name');
            }
            if (! Schema::hasColumn('attributes', 'field_length')) {
                $table->unsignedInteger('field_length')->nullable()->after('input_type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('attributes', function (Blueprint $table): void {
            if (Schema::hasColumn('attributes', 'field_length')) {
                $table->dropColumn('field_length');
            }
            if (Schema::hasColumn('attributes', 'input_type')) {
                $table->dropColumn('input_type');
            }
        });
    }
};
