<?php

use App\Enums\Admin\v1\PaymentMethods;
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
        Schema::create('auction_sheet_details', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('auction_sheet_id')->nullable()->unsigned();
            $table->foreign('auction_sheet_id')->on('auction_sheets')->references('id');
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('source')->nullable();
            $table->string('chassis_number')->nullable();
            $table->integer('email_count')->nullable();
            $table->string('auction_id')->nullable();
            $table->text('report_data')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('auction_sheet_details');
    }
};
