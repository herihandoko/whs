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

if (!function_exists('parse_permission_name')) {
    /**
     * Parse permission name to get action and menu item
     * 
     * @param string $permissionName
     * @return array
     */
    function parse_permission_name($permissionName)
    {
        $parts = explode('_', $permissionName);
        $action = ucfirst($parts[0]);
        $menuItem = ucwords(str_replace('_', ' ', implode('_', array_slice($parts, 1))));
        
        return [
            'action' => $action,
            'menu_item' => $menuItem,
            'original' => $permissionName
        ];
    }
}

if (!function_exists('group_permissions_by_menu')) {
    /**
     * Group permissions by menu item
     * 
     * @param \Illuminate\Support\Collection $permissions
     * @return array
     */
    function group_permissions_by_menu($permissions)
    {
        $menuItems = [];
        
        foreach($permissions as $permission) {
            $parsed = parse_permission_name($permission->name);
            $menuItem = $parsed['menu_item'];
            
            if (!isset($menuItems[$menuItem])) {
                $menuItems[$menuItem] = [];
            }
            $menuItems[$menuItem][] = $permission;
        }
        
        return $menuItems;
    }
}

// Format Number Helpers
if (!function_exists('format_currency')) {
    /**
     * Format number as currency
     *
     * @param float $amount
     * @param string $locale
     * @return string
     */
    function format_currency($amount, $locale = 'id')
    {
        $config = config('format.locale.' . $locale, config('format.currency'));
        
        $formatted = number_format(
            $amount,
            $config['decimal_places'],
            $config['decimal_separator'],
            $config['thousands_separator']
        );
        
        if ($config['show_symbol']) {
            if ($config['position'] === 'before') {
                return $config['symbol'] . ' ' . $formatted;
            } else {
                return $formatted . ' ' . $config['symbol'];
            }
        }
        
        return $formatted;
    }
}

if (!function_exists('format_number')) {
    /**
     * Format number with custom decimal places
     *
     * @param float $number
     * @param int $decimalPlaces
     * @param string $locale
     * @return string
     */
    function format_number($number, $decimalPlaces = null, $locale = 'id')
    {
        $config = config('format.locale.' . $locale, config('format.number'));
        
        if ($decimalPlaces === null) {
            $decimalPlaces = $config['decimal_places'];
        }
        
        return number_format(
            $number,
            $decimalPlaces,
            $config['decimal_separator'],
            $config['thousands_separator']
        );
    }
}

if (!function_exists('format_percentage')) {
    /**
     * Format number as percentage
     *
     * @param float $number
     * @param int $decimalPlaces
     * @return string
     */
    function format_percentage($number, $decimalPlaces = null)
    {
        $config = config('format.percentage');
        
        if ($decimalPlaces === null) {
            $decimalPlaces = $config['decimal_places'];
        }
        
        $formatted = number_format($number, $decimalPlaces, ',', '.');
        
        if ($config['show_symbol']) {
            if ($config['position'] === 'before') {
                return $config['symbol'] . ' ' . $formatted;
            } else {
                return $formatted . ' ' . $config['symbol'];
            }
        }
        
        return $formatted;
    }
}

if (!function_exists('format_weight')) {
    /**
     * Format weight with unit
     *
     * @param float $weight
     * @param int $decimalPlaces
     * @return string
     */
    function format_weight($weight, $decimalPlaces = null)
    {
        $config = config('format.weight');
        
        if ($decimalPlaces === null) {
            $decimalPlaces = $config['decimal_places'];
        }
        
        $formatted = number_format($weight, $decimalPlaces, ',', '.');
        
        if ($config['show_unit']) {
            return $formatted . ' ' . $config['unit'];
        }
        
        return $formatted;
    }
}

if (!function_exists('format_dimension')) {
    /**
     * Format dimension with unit
     *
     * @param float $dimension
     * @param int $decimalPlaces
     * @return string
     */
    function format_dimension($dimension, $decimalPlaces = null)
    {
        $config = config('format.dimension');
        
        if ($decimalPlaces === null) {
            $decimalPlaces = $config['decimal_places'];
        }
        
        $formatted = number_format($dimension, $decimalPlaces, ',', '.');
        
        if ($config['show_unit']) {
            return $formatted . ' ' . $config['unit'];
        }
        
        return $formatted;
    }
}

if (!function_exists('format_quantity')) {
    /**
     * Format quantity
     *
     * @param int $quantity
     * @return string
     */
    function format_quantity($quantity)
    {
        $config = config('format.quantity');
        
        $formatted = number_format($quantity, $config['decimal_places'], ',', '.');
        
        if ($config['show_leading_zeros'] && $quantity < pow(10, $config['min_digits'])) {
            $formatted = str_pad($formatted, $config['min_digits'], '0', STR_PAD_LEFT);
        }
        
        return $formatted;
    }
}

if (!function_exists('format_phone')) {
    /**
     * Format phone number
     *
     * @param string $phone
     * @param bool $showCountryCode
     * @return string
     */
    function format_phone($phone, $showCountryCode = null)
    {
        $config = config('format.phone');
        
        if ($showCountryCode === null) {
            $showCountryCode = $config['show_country_code'];
        }
        
        // Remove all non-digit characters
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Remove country code if it exists
        if (strpos($phone, '62') === 0) {
            $phone = substr($phone, 2);
        }
        
        // Format the number
        $formatted = '';
        for ($i = 0; $i < strlen($phone); $i++) {
            if ($i > 0 && $i % $config['group_size'] === 0) {
                $formatted .= $config['separator'];
            }
            $formatted .= $phone[$i];
        }
        
        if ($showCountryCode) {
            return $config['country_code'] . ' ' . $formatted;
        }
        
        return $formatted;
    }
}

if (!function_exists('format_file_size')) {
    /**
     * Format file size with appropriate unit
     *
     * @param int $bytes
     * @return string
     */
    function format_file_size($bytes)
    {
        $config = config('format.file_size');
        $units = $config['units'];
        $base = $config['base'];
        $decimalPlaces = $config['decimal_places'];
        
        if ($bytes === 0) {
            return '0 ' . $units[0];
        }
        
        $unitIndex = floor(log($bytes, $base));
        $unitIndex = min($unitIndex, count($units) - 1);
        
        $size = $bytes / pow($base, $unitIndex);
        $unit = $units[$unitIndex];
        
        return number_format($size, $decimalPlaces, ',', '.') . ' ' . $unit;
    }
}

if (!function_exists('generate_invoice_number')) {
    /**
     * Generate invoice number based on format configuration
     *
     * @param int $sequence
     * @return string
     */
    function generate_invoice_number($sequence)
    {
        $config = config('format.custom.invoice_number');
        
        $year = date($config['year_format']);
        $month = date($config['month_format']);
        $sequenceStr = str_pad($sequence, $config['sequence_length'], $config['sequence_padding'], STR_PAD_LEFT);
        
        return $config['prefix'] . $config['separator'] . $year . $config['separator'] . $month . $config['separator'] . $sequenceStr;
    }
}

if (!function_exists('generate_order_number')) {
    /**
     * Generate order number based on format configuration
     *
     * @param int $sequence
     * @return string
     */
    function generate_order_number($sequence)
    {
        $config = config('format.custom.order_number');
        
        $year = date($config['year_format']);
        $month = date($config['month_format']);
        $sequenceStr = str_pad($sequence, $config['sequence_length'], $config['sequence_padding'], STR_PAD_LEFT);
        
        return $config['prefix'] . $config['separator'] . $year . $config['separator'] . $month . $config['separator'] . $sequenceStr;
    }
}

if (!function_exists('generate_work_order_number')) {
    /**
     * Generate work order number based on format configuration
     *
     * @param int $sequence
     * @return string
     */
    function generate_work_order_number($sequence)
    {
        $config = config('format.custom.work_order_number');
        
        $year = date($config['year_format']);
        $month = date($config['month_format']);
        $sequenceStr = str_pad($sequence, $config['sequence_length'], $config['sequence_padding'], STR_PAD_LEFT);
        
        return $config['prefix'] . $config['separator'] . $year . $config['separator'] . $month . $config['separator'] . $sequenceStr;
    }
}

if (!function_exists('parse_number')) {
    /**
     * Parse formatted number back to float
     *
     * @param string $formattedNumber
     * @param string $locale
     * @return float
     */
    function parse_number($formattedNumber, $locale = 'id')
    {
        $config = config('format.locale.' . $locale, config('format.number'));
        
        // Remove thousands separator
        $number = str_replace($config['thousands_separator'], '', $formattedNumber);
        
        // Replace decimal separator with dot for PHP
        $number = str_replace($config['decimal_separator'], '.', $number);
        
        return (float) $number;
    }
}

if (!function_exists('parse_currency')) {
    /**
     * Parse formatted currency back to float
     *
     * @param string $formattedCurrency
     * @param string $locale
     * @return float
     */
    function parse_currency($formattedCurrency, $locale = 'id')
    {
        $config = config('format.locale.' . $locale, config('format.currency'));
        
        // Remove currency symbol
        $number = str_replace($config['symbol'], '', $formattedCurrency);
        $number = trim($number);
        
        return parse_number($number, $locale);
    }
} 