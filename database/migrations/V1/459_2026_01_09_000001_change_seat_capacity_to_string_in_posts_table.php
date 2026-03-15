<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table): void {
            // Change seat_capacity to string to allow values like "5", "5-7", etc.
            // Note: changing column types may require doctrine/dbal in composer.
            $table->string('seat_capacity')->nullable()->change();
            $table->string('no_of_doors')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table): void {
            // Revert back to integer if needed
            $table->integer('seat_capacity')->nullable()->change();
            $table->integer('no_of_doors')->nullable()->change();
        });
    }
};
