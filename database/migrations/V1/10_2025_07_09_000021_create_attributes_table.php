<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\Admin\v1\AttributeType;
use App\Enums\Admin\v1\EngineTypes;
use App\Enums\Admin\v1\SectionType;

return new class () extends Migration {
    public function up(): void
    {
       Schema::create('attributes', function (Blueprint $table) {
            $table->id()->primary();
            $table->ulid('ulid')->unique();
            
            $table->string('name');
            $table->string('input_type')->default('text');
            $table->unsignedInteger('field_length')->nullable();
            $table->enum('type', array_column(AttributeType::cases(), 'value'))->nullable();
            $table->enum('section_type', array_column(SectionType::cases(), 'value'))->nullable();
            $table->enum('engine_type_excluded', array_column(EngineTypes::cases(), 'value'))->nullable();
            $table->boolean('is_required')->default(false);
            $table->string('slug')->unique();
            $table->string('icon')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_default')->default(false);
            $table->integer('sort_order')->default(0);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attributes');
    }
};
