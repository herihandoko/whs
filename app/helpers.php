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