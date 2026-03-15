<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('banner_media', function (Blueprint $table): void {
            $table->string('app_link')->nullable()->after('link');
            $table->string('slug')->nullable()->after('app_link');
        });
    }

    public function down(): void
    {
        Schema::table('banner_media', function (Blueprint $table): void {
            $table->dropColumn(['app_link', 'slug']);
        });
    }
};
