<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('otps', function (Blueprint $table): void {
            $table->string('phone_number')->nullable();
            $table->string('channel')->default('whatsapp');
            $table->unsignedInteger('resend_count')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

        Schema::table('otps', function (Blueprint $table): void {
            $table->dropColumn('phone_number');
            $table->dropColumn('channel');
            $table->dropColumn('resend_count');
        });
    }
};
