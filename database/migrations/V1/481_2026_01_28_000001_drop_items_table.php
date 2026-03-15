<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::dropIfExists('items');
    }

    public function down(): void
    {
        if (! Schema::hasTable('items')) {
            Schema::create('items', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('objectable_type')->nullable();
                $table->float('price')->default(0.0);
                $table->float('discount')->default(0.0);
                $table->float('total')->default(0.0);
                $table->integer('quantity')->default(1);
                $table->json('meta')->nullable();
                $table->timestamps();
            });
        }
    }
};
