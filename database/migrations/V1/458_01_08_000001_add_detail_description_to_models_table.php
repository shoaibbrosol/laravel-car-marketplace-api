<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('models', function (Blueprint $table): void {
            if ( ! Schema::hasColumn('models', 'detail_description')) {
                $table->longText('detail_description')->nullable()->after('description');
            }
        });
    }

    public function down(): void
    {
        Schema::table('models', function (Blueprint $table): void {
            if (Schema::hasColumn('models', 'detail_description')) {
                $table->dropColumn('detail_description');
            }
        });
    }
};
