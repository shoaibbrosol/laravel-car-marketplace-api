<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table): void {
            $table->decimal('price', 10, 2)->nullable()->change();
            $table->string('engine_capacity')->nullable()->change();
            $table->enum('engine_type', ['petrol', 'hybrid', 'diesel', 'cng', 'electric'])->nullable()->change();
            $table->enum('transmission', ['automatic', 'manual', 'semi-automatic'])->nullable()->change();
            $table->enum('assembly', ['local', 'imported'])->nullable()->change();
            $table->enum('seat_capacity', [2, 4, 5, 7, 8])->nullable()->change();
            $table->enum('fuel_type', ['petrol', 'diesel', 'cng', 'electric'])->nullable()->change();
            $table->enum('no_of_doors', [2, 3, 4, 5])->nullable()->change();
            $table->date('post_expiry_date')->nullable()->change();
            $table->date('feature_expiry_date')->nullable()->change();
            $table->string('slug')->nullable()->change();
            $table->foreignId('area_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table): void {
            $table->decimal('price', 10, 2)->nullable(false)->change();
            $table->string('engine_capacity')->nullable(false)->change();
            $table->enum('engine_type', ['petrol', 'hybrid', 'diesel', 'cng', 'electric'])->nullable(false)->change();
            $table->enum('transmission', ['automatic', 'manual', 'semi-automatic'])->nullable(false)->change();
            $table->enum('assembly', ['local', 'imported'])->nullable(false)->change();
            $table->enum('seat_capacity', [2, 4, 5, 7, 8])->nullable(false)->change();
            $table->enum('fuel_type', ['petrol', 'diesel', 'cng', 'electric'])->nullable(false)->change();
            $table->enum('no_of_doors', [2, 3, 4, 5])->nullable(false)->change();
            $table->date('post_expiry_date')->nullable(false)->change();
            $table->date('feature_expiry_date')->nullable(false)->change();
            $table->string('slug')->nullable(false)->change();
            $table->foreignId('area_id')->nullable(false)->change();
        });
    }
};
