<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('auction_sheets', function (Blueprint $table): void {
            $table->id()->primary();
            $table->ulid('ulid')->unique();

            $table->string('email');
            $table->integer('email_count');
            $table->string('phone_number');
            $table->string('chassis_number')->nullable();
            $table->string('payment_method');
            $table->enum ('payment_status', ['pending', 'completed', 'failed', 'refunded']);
            $table->string('image1'); 
            $table->string('source');
            $table->string('name')->unique();
            $table->string('display_name')->nullable();
            $table->text('description')->nullable();
            $table->string('slug')->unique();
            $table->string('icon')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_default')->default(false);
            $table->integer('sort_order')->default(0);

            $table
                ->foreignId('user_id')
                ->index()
                ->constrained('users')
                ->cascadeOnDelete();
             
            $table
                ->foreignId('auction_id')
                ->index()
                ->constrained('auctions')
                ->cascadeOnDelete();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auction_sheets');
    }
};
