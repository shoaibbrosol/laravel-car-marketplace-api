<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use SebastianBergmann\CodeCoverage\Report\Xml\Totals;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table): void {
            $table->id()->primary();
            $table->ulid('ulid')->unique();

            $table->string('transaction_number')->unique();
            $table->decimal('price', 10, 2);
            $table->decimal('discount', 10, 2);
            $table->decimal('total', 10, 2);
            $table->string('gateway_transaction_id')->nullable();
            $table->string('gateway')->nullable();
            $table->json('gateway_response')->nullable();
            $table->string('status')->default('pending'); // pending, completed, failed, refunded
            $table->decimal('vendor_commission', 10, 2)->default(0);
            $table->text('description')->nullable();
            $table->string('slug')->unique();
            $table->string('icon')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_default')->default(false);
            $table->integer('sort_order')->default(0);

            $table
                ->foreignId('product_id')
                ->index()
                ->constrained('products')
                ->cascadeOnDelete();

            $table
                ->foreignId('user_id')
                ->index()
                ->constrained('users')
                ->cascadeOnDelete();

            $table
                ->foreignId('auction_sheet_id')
                ->index()
                ->constrained('auction_sheets')
                ->cascadeOnDelete();

            $table
                ->foreignId('inspection_id')
                ->index()
                ->constrained('inspections')
                ->cascadeOnDelete();

            $table
                ->foreignId('post_id')
                ->index()
                ->constrained('posts')
                ->cascadeOnDelete();
            
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
