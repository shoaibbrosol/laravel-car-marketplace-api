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
        Schema::table('users', function (Blueprint $table) {
            
            $table->string('first_name')->nullable()->after('name');
            $table->string('last_name')->nullable()->after('first_name');
            $table->text('bio')->nullable()->after('phone_number');
            $table->string('street_address')->nullable()->after('bio');
            $table->string('zip_code')->nullable()->after('street_address');
            $table->foreignId('country_id')->nullable()->after('zip_code')->constrained('countries')->nullOnDelete();
            $table->foreignId('province_id')->nullable()->after('country_id')->constrained('provinces')->nullOnDelete();
            $table->foreignId('city_id')->nullable()->after('province_id')->constrained('cities')->nullOnDelete();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            
            $table->dropForeign(['country_id']);
            $table->dropForeign(['province_id']);
            $table->dropForeign(['city_id']);
            $table->dropColumn(['bio','street_address','zip_code','country_id','province_id','city_id']);

        });
    }
};
