<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table): void {
            $table->dropColumn('color');

            $table->foreignId('color_id')
                ->nullable()
                ->index()
                ->constrained('colors')
                ->nullOnDelete()
                ->after('model_id');

        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table): void {
            $table->dropForeign(['color_id']);
            $table->dropColumn(['color_id']);
            $table->string('color')->nullable()->after('model_id');
        });
    }
};
