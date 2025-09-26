<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SyncConfiguration extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'description',
        'type',
        'is_encrypted'
    ];

    protected $casts = [
        'is_encrypted' => 'boolean'
    ];

    // Constants for type
    const TYPE_STRING = 'string';
    const TYPE_INTEGER = 'integer';
    const TYPE_BOOLEAN = 'boolean';
    const TYPE_JSON = 'json';

    /**
     * Get configuration value by key
     */
    public static function getValue($key, $default = null)
    {
        $config = self::where('key', $key)->first();

        if (!$config) {
            return $default;
        }

        $value = $config->is_encrypted ? decrypt($config->value) : $config->value;

        switch ($config->type) {
            case self::TYPE_INTEGER:
                return (int) $value;
            case self::TYPE_BOOLEAN:
                return (bool) $value;
            case self::TYPE_JSON:
                return json_decode($value, true);
            default:
                return $value;
        }
    }

    /**
     * Set configuration value
     */
    public static function setValue($key, $value, $description = null, $type = self::TYPE_STRING, $isEncrypted = false)
    {
        $processedValue = $value;

        if ($type === self::TYPE_JSON) {
            $processedValue = json_encode($value);
        } elseif ($type === self::TYPE_BOOLEAN) {
            $processedValue = $value ? '1' : '0';
        } elseif ($type === self::TYPE_INTEGER) {
            $processedValue = (string) $value;
        }

        if ($isEncrypted) {
            $processedValue = encrypt($processedValue);
        }

        return self::updateOrCreate(
            ['key' => $key],
            [
                'value' => $processedValue,
                'description' => $description,
                'type' => $type,
                'is_encrypted' => $isEncrypted
            ]
        );
    }

    /**
     * Get all configurations as array
     */
    public static function getAllAsArray()
    {
        $configs = self::all();
        $result = [];

        foreach ($configs as $config) {
            $result[$config->key] = self::getValue($config->key);
        }

        return $result;
    }
}
