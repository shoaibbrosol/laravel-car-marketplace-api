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
        Schema::create('inspection_leads', function (Blueprint $table) {
            $table->id();

            $table->uuid('uuid')->unique();
            $table->unsignedBigInteger('user_id')->nullable();       // if users table exists, use foreignId
            $table->string('name', 255)->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('email', 255)->nullable();

            $table->unsignedBigInteger('inspector_id')->nullable();  // if users/admins, use FK later

            $table->unsignedBigInteger('post_id')->nullable();
            $table->text('post_url')->nullable();

            $table->string('make', 100)->nullable();
            $table->string('model', 100)->nullable();
            $table->string('variant', 150)->nullable();
            $table->string('model_year', 10)->nullable();

            $table->string('city', 100)->nullable();
            $table->string('area', 150)->nullable();

            $table->string('engine_capacity', 50)->nullable();
            $table->string('fuel_type', 50)->nullable();
            $table->string('mileage', 50)->nullable();

            $table->string('no_of_doors')->nullable();
            $table->string('no_of_seats')->nullable();
            $table->string('transmission', 50)->nullable();
            $table->string('chassis_number', 50)->nullable();
            $table->enum('status', ['incomplete', 'open', 'confirm','refund','reschedule','assigned','in_progress','reviewed','complete','rejected'])->default('incomplete');
            $table->text('reason')->nullable();
            $table->dateTime('date_time')->nullable();
            $table->text('comments')->nullable();
            $table->string('payment_method', 50)->nullable();
            $table->enum('payment_status', ['paid', 'unpaid', 'failed'])->default('unpaid');
            $table->timestamps();

            $table->index(['status'], 'idx_leads_status');
            $table->index(['user_id'], 'idx_leads_user');
            $table->index(['inspector_id'], 'idx_leads_inspector');
            $table->index(['post_id'], 'idx_leads_post');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inspection_leads');
    }
};
