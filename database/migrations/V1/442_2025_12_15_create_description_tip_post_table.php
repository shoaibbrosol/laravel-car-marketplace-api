<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('description_tip_post', function (Blueprint $table): void {
            $table->id();

            $table->foreignId('post_id')
                ->constrained('posts')
                ->cascadeOnDelete();

            $table->foreignId('description_tip_id')
                ->constrained('description_tips')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(['post_id', 'description_tip_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('description_tip_post');
    }
};
