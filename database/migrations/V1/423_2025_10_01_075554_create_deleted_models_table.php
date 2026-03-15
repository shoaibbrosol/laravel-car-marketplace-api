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
        if (!Schema::hasTable('deleted_models')) {
            Schema::create('deleted_models', function (Blueprint $table) {
                $table->id();

                // Store model info
                $table->string('original_type');   // e.g. App\Models\User
                $table->unsignedBigInteger('original_id')->nullable(); // primary key of deleted row
                $table->unsignedBigInteger('parent_id')->nullable();
                // Store attributes as JSON
                $table->json('data')->nullable();

                // Metadata
                $table->enum('deleted_mode', ['soft', 'force'])->nullable(); // type of delete
                $table->timestamp('deleted_at')->useCurrent(); // when deleted
                $table->boolean('is_pivot')->default(false);
                $table->string('pivot_table')->nullable();
                $table->timestamps();

                $table->index(['original_type', 'original_id']);
                $table->foreign('parent_id')->references('id')->on('deleted_models')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deleted_models');
    }
};
