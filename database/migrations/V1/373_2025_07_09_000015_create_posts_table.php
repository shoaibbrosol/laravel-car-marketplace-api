<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table): void {
            $table->id()->primary();
            $table->ulid('ulid')->unique();
            $table->string('reference_id')->nullable();

            $table->string('name')->nullable();
            $table->integer('year')->nullable();
            $table->integer('mileage')->nullable();
            $table->decimal('price', 10, 2);
            $table->text('description')->nullable();
            $table->enum('engine_type', ['petrol' , 'hybrid' , 'diesel' , 'cng' , 'electric']);
            $table->string('engine_capacity');
            $table->string('battery_capacity')->nullable();
            $table->enum('transmission', ['automatic', 'manual', 'semi-automatic']);
            $table->enum('assembly', ['local', 'imported']);
            $table->string('phone_number')->nullable();
            $table->string('whatsapp_no')->nullable();
            $table->string('email')->nullable();
            $table->boolean('show_my_number')->default(true);
            $table->enum('seat_capacity', [2 , 4 , 5 , 7 , 8]);
            $table->enum('fuel_type', ['petrol', 'diesel', 'cng', 'electric']);
            $table->enum('no_of_doors', [2 , 3 , 4 , 5]);
            $table->date('post_expiry_date');
            $table->date('feature_expiry_date');
            $table->string('display_name')->nullable();
            $table->string('slug')->unique();
            $table->string('icon')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_default')->default(false);
            $table->enum('status', ['pending','active','sold','rejected'])->default('pending');
            $table->enum('ad_type', ['normal','featured'])->default('normal');
            $table->integer('sort_order')->default(0);
            $table->timestamp('last_status_changed_at')->nullable();

            $table->foreignId('feature_media_id')
                ->nullable()
                ->index()
                ->constrained('media')
                ->nullOnDelete();
            $table
                ->foreignId('variant_id')
                ->nullable()
                ->index()
                ->constrained('variants')
                ->cascadeOnDelete();
            $table->string('color');
            $table
                ->foreignId('area_id')
                ->index()
                ->constrained('areas')
                ->cascadeOnDelete();
            $table
                ->foreignId('registered_city_id')
                ->nullable()
                ->index()
                ->constrained('cities')
                ->nullOnDelete();
            $table
                ->foreignId('model_id')
                ->nullable()
                ->index()
                ->constrained('models')
                ->nullOnDelete();
            $table
                ->foreignId('user_id')
                ->index()
                ->constrained('users')
                ->cascadeOnDelete();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
