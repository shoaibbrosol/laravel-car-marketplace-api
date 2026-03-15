<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table): void {
            // Drop the foreign key constraint and index first
           // $table->dropForeign(['color_id']);
            //$table->dropIndex(['color_id']);

            // Drop the color_id column
           // $table->dropColumn('color_id');

            // Add new color string column
            //$table->string('color')->nullable()->after('variant_id');
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table): void {
            // Remove the color string column
           // $table->dropColumn('color');

            // Restore color_id foreign key
            /* $table->foreignId('color_id')
                ->index()
                ->constrained('colors')
                ->cascadeOnDelete()
                ->after('variant_id'); */
        });
    }
};
