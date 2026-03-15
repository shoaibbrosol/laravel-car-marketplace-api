<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

if (!function_exists('normalizeName')) {
    /**
     * Normalize a string: 
     * - lowercase
     * - replace spaces & special characters with -
     *
     * @param string $name
     * @return string
     */
    function normalizeName(string $name): string
    {
        // Convert to lowercase
        $name = mb_strtolower($name);

        // Replace spaces with -
        $name = str_replace(' ', '-', $name);

        // Replace any non-alphanumeric character with -
        $name = preg_replace('/[^a-z0-9\-]+/', '-', $name);

        // Replace multiple consecutive - with single -
        $name = preg_replace('/-+/', '-', $name);

        // Trim - from start and end
        return trim($name, '-');
    }
}

if (!function_exists('getSetting')) {
    function getSetting($key)
    {
        return Cache::rememberForever($key, function () use ($key) {
            return optional(Setting::where('key', $key)->first())->value;
        });
    }
}
