<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('banners', function (Blueprint $table): void {
            $table->bigIncrements('id');
            $table->integer('position');
            $table->string('grid')->nullable();
            $table->string('layout')->nullable()->comment('vertical or horizontal');
            $table->enum('view_at', ['mobile','desktop','app','tab'])->nullable();
            $table->boolean('is_default')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
