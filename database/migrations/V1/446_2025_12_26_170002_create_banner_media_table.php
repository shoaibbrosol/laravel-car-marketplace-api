<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('banner_media', function (Blueprint $table): void {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('new_banner_id');
            $table->string('grid')->nullable();
            $table->string('alt_text')->nullable();
            $table->integer('sort')->nullable();
            $table->string('link')->nullable();
            $table->string('path')->nullable();
            $table->string('layout')->nullable();
            $table->boolean('is_default')->default(false);
            $table->timestamps();
            $table->softDeletes();
            $table->index('new_banner_id');
            $table->foreign('new_banner_id')->references('id')->on('banners')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('banner_media');
    }
};
