<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Make attribute_value_id nullable to allow custom_value-only rows
        DB::statement('ALTER TABLE `variant_attribute_values` MODIFY `attribute_value_id` BIGINT UNSIGNED NULL');
    }

    public function down(): void
    {
        // Revert to NOT NULL (will fail if any rows currently have NULL); ensure cleanup before rolling back
        DB::statement('ALTER TABLE `variant_attribute_values` MODIFY `attribute_value_id` BIGINT UNSIGNED NOT NULL');
    }
};
