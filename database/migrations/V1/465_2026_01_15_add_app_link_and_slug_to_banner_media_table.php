<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('banner_media', function (Blueprint $table): void {
            $table->string('make_slug')->nullable()->after('slug');
            $table->string('model_slug')->nullable()->after('make_slug');
            $table->string('variant_slug')->nullable()->after('model_slug');
        });
    }

    public function down(): void
    {
        Schema::table('banner_media', function (Blueprint $table): void {
            $table->dropColumn(['make_slug', 'model_slug', 'variant_slug']);
        });
    }
};
