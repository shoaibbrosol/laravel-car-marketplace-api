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
        Schema::table('posts', function (Blueprint $table): void {
          /*   $table->string('phone_number')->nullable()->after('whatsapp_no');
            $table->string('email')->nullable()->after('phone_number');
            $table->boolean('show_my_number')->default(true)->after('email');
            $table->foreignId('registered_city_id')
                ->nullable()
                ->after('area_id')
                ->index()
                ->constrained('cities')
                ->nullOnDelete(); */

            // Add year column
            //$table->integer('year')->nullable()->after('name');

            // Make variant_id nullable
           // $table->foreignId('variant_id')->nullable()->change();

            // Add model_id
            /* $table->foreignId('model_id')
                ->nullable()
                ->after('variant_id')
                ->index()
                ->constrained('models')
                ->nullOnDelete(); */

            // Add battery_capacity for electric vehicles
            //$table->string('battery_capacity')->nullable()->after('engine_capacity');

            // Make mileage nullable (for electric vehicles)
            //$table->integer('mileage')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       /*  Schema::table('posts', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('registered_city_id');
            $table->dropColumn(['phone_number', 'email', 'show_my_number', 'year']);

            // Revert variant_id to required
            $table->foreignId('variant_id')->nullable(false)->change();

            // Drop model_id
            $table->dropConstrainedForeignId('model_id');

            // Drop battery_capacity
            $table->dropColumn('battery_capacity');

            // Revert mileage to required
            $table->integer('mileage')->nullable(false)->change();
        }); */
    }
};
