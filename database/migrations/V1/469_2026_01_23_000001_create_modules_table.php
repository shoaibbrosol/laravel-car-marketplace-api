<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('modules', function (Blueprint $table): void {
            $table->id()->primary();
            
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('code')->unique();
            $table->enum('category', ['product', 'service'])->default('product');
            $table->enum('status', ['active', 'inactive'])->default('active');
            
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
