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
        Schema::create('users_behalf', function (Blueprint $table) {
            $table->id();
            $table->morphs('object');
            $table->unsignedBigInteger('agent_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamps();
        });

        // Add foreign keys only if the `users` table exists to allow running this
        // migration in isolation (e.g. via --path) without failing.
        if (Schema::hasTable('users')) {
            Schema::table('users_behalf', function (Blueprint $table) {
                $table->foreign('agent_id')->references('id')->on('users')->onDelete('set null');
                $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users_behalf');
    }
};
