<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Throwable;

final class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Folder containing all your SQL files
        $sqlPath = database_path('seeders/v1/scripts/location');

        // Define array of specific files to import (in desired order)
        $files = [
            'countries.sql',
            'provinces.sql',
            'cities.sql',
            'areas.sql',
        ];

        $this->command->info("📦 Importing specific SQL files from: {$sqlPath}");

        foreach ($files as $filename) {
            $filePath = "{$sqlPath}/{$filename}";

            if ( ! File::exists($filePath)) {
                $this->command->warn("⚠️ File not found: {$filename}");
                continue; // skip missing files
            }

            $sql = File::get($filePath);

            if (empty(trim($sql))) {
                $this->command->warn("⚠️ Skipping empty file: {$filename}");
                continue;
            }

            try {
                DB::unprepared($sql);
                $this->command->info("✅ Imported: {$filename}");
            } catch (Throwable $e) {
                // ❌ Stop execution immediately if any file fails
                $this->command->error("❌ Failed to import {$filename}: " . $e->getMessage());
                exit(1); // stops the seeder
            }
        }

        $this->command->info("🎉 Selected SQL files processed successfully!");
    }
}
