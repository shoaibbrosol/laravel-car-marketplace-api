<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id()->primary();
            $table->ulid('ulid')->unique();

            $table->string('name');             
            $table->string('path');             
            $table->string('type')->nullable(); // Type of media (image, video, pdf, etc.)
            $table->string('display_name')->nullable();
            $table->text('description')->nullable();
            $table->string('slug')->unique();
            $table->string('icon')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_default')->default(false);
            $table->integer('sort_order')->default(0);

            // Polymorphic fields using `mediaable`
            $table->string('mediaable_type');   // e.g., App\Models\Post
            $table->ulid('mediaable_id');

            $table->softDeletes();
            $table->timestamps();

             // Optional: index for faster lookups
            $table->index(['mediaable_type', 'mediaable_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
