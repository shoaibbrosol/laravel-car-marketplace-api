<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('attribute_values', function (Blueprint $table): void {
            // Unique constraints per attribute
            // $table->unique(['attribute_id', 'name'], 'attr_values_attr_id_name_unique');
            // $table->unique(['attribute_id', 'slug'], 'attr_values_attr_id_slug_unique');
            // $table->unique(['attribute_id', 'value'], 'attr_values_attr_id_value_unique');
        });
    }

    public function down(): void
    {
        Schema::table('attribute_values', function (Blueprint $table): void {
            // $table->dropUnique('attr_values_attr_id_name_unique');
            // $table->dropUnique('attr_values_attr_id_slug_unique');
            // $table->dropUnique('attr_values_attr_id_value_unique');
        });
    }
};
