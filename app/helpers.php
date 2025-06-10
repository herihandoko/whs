<?php

use App\Models\Config;
use Illuminate\Support\Facades\Storage;

if (!function_exists('config_app')) {
    /**
     * Get config value from database
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    function config_app($key, $default = null)
    {
        return Config::get($key, $default);
    }
}

if (!function_exists('config_app_url')) {
    /**
     * Get config value for file/image and return full URL
     *
     * @param string $key
     * @param mixed $default
     * @return string|null
     */
    function config_app_url($key, $default = null)
    {
        $value = Config::get($key, $default);
        if ($value) {
            return Storage::url($value);
        }
        return $default;
    }
} 