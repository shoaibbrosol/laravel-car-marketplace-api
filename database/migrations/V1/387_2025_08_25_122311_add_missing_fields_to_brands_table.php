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
        Schema::table('brands', function (Blueprint $table) {
            $table->string('logo')->nullable()->after('icon');
            $table->string('banner')->nullable()->after('logo');
            $table->string('meta_title')->nullable()->after('banner');
            $table->string('meta_description', 500)->nullable()->after('meta_title');
            $table->string('meta_keywords', 500)->nullable()->after('meta_description');
            $table->boolean('is_featured')->default(false)->after('is_default');
            $table->enum('status', ['active', 'inactive', 'draft', 'archived'])->default('draft')->after('is_featured');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('brands', function (Blueprint $table) {
            $table->dropColumn([
                'logo',
                'banner',
                'meta_title',
                'meta_description',
                'meta_keywords',
                'is_featured',
                'status'
            ]);
        });
    }
};
