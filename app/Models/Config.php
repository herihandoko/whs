<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Config extends Model
{
    use HasFactory;

    protected $table = 'configs';

    protected $fillable = [
        'key',
        'value',
        'type',
        'group',
        'label',
        'options',
        'validation',
        'order'
    ];

    protected $casts = [
        'options' => 'array'
    ];

    /**
     * Get config value by key
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public static function get($key, $default = null)
    {
        $value = Cache::rememberForever('config.' . $key, function () use ($key) {
            $config = static::where('key', $key)->first();
            return $config ? $config->value : null;
        });
        return $value;
    }

    /**
     * Set config value by key
     *
     * @param string $key
     * @param mixed $value
     * @return void
     */
    public static function set($key, $value)
    {
        $config = static::where('key', $key)->first();

        if ($config) {
            $config->update(['value' => $value]);
        } else {
            static::create([
                'key' => $key,
                'value' => $value,
                'label' => ucwords(str_replace('_', ' ', $key)),
                'group' => 'general'
            ]);
        }

        Cache::forget('config.' . $key);
    }

    /**
     * Get configs by group
     *
     * @param string $group
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getGroup($group)
    {
        return static::where('group', $group)
            ->orderBy('order')
            ->get();
    }

    /**
     * Get all available groups
     *
     * @return array
     */
    public static function getGroups()
    {
        return static::distinct()
            ->pluck('group')
            ->toArray();
    }
}
