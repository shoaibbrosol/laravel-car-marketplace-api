<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class FileService
{
    public static function uploadFile($path, $file, $file_name, $storage = 's3')
    {
        try {
            if (!$file || !($file instanceof \Illuminate\Http\UploadedFile)) {
                throw new \Exception("Invalid file provided");
            }

            $storedPath = Storage::disk($storage)->put($path . '/' . $file_name, file_get_contents($file));

            if (!$storedPath) {
                throw new \Exception("File upload failed on disk: {$storage}");
            }

            // Return public URL
            return Storage::disk($storage)->url($path . '/' . $file_name);
        } catch (\Throwable $th) {
            throw new \Exception($th->getMessage());
        }
    }

    public static function unlinkFile($path, $permanent_delete = false, $storage = 's3')
    {
        if (Storage::disk($storage)->exists($path)) {
            if ($permanent_delete) {
                Storage::disk($storage)->delete($path);
            } else {
                Storage::disk($storage)->move($path, 'detach/' . $path);
            }
        }
    }

    public static function linkFile($path, $storage = 's3')
    {
        $detachedPath = "detach/{$path}";
        $disk = $storage;

        if (!Storage::disk($disk)->exists($detachedPath)) {
            \Log::warning("Detached file not found: {$detachedPath}");
            \Log::info($detachedPath);
            return false;
        }

        // Ensure target directory exists (only needed for local)
        if ($disk === 'local') {
            Storage::disk($disk)->makeDirectory(dirname($path));
        }

        // Move file
        $moved = Storage::disk($disk)->move($detachedPath, $path);

        if (!$moved) {
            \Log::error("Failed to move file from {$detachedPath} to {$path}");
            return false;
        }

        return true;
    }
}
