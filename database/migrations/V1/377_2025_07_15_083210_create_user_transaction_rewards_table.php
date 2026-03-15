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
        Schema::create('user_transaction_rewards', function (Blueprint $table) {
            $table->id()->primary();
            $table->ulid('ulid')->unique();

            $table->foreignId('user_id')
                ->nullable()
                ->index()
                ->constrained('users')
                ->nullOnDelete();
            $table->foreignId('reward_id')
                ->nullable()
                ->index()
                ->constrained('rewards')
                ->nullOnDelete();
            $table->foreignId('transaction_id')
                ->nullable()
                ->index()
                ->constrained('transactions')
                ->nullOnDelete();
            $table->integer('reward_points')->default(0);
            $table->integer('available_reward_points')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_transaction_rewards');
    }
};
