<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SyncTiming extends Model
{
    use HasFactory;

    protected $table = 'sync_configurations';

    protected $fillable = [
        'site_id',
        'sync_start_hour',
        'sync_start_minute',
        'sync_duration_minutes',
        'sync_enabled',
        'sync_schedule',
        'description'
    ];

    protected $casts = [
        'sync_enabled' => 'boolean',
        'sync_schedule' => 'array'
    ];

    /**
     * Get sync timing for specific site
     */
    public static function getSiteTiming($siteId)
    {
        return self::where('site_id', $siteId)->first();
    }

    /**
     * Get all enabled sites with their timing
     */
    public static function getEnabledSites()
    {
        return self::where('sync_enabled', true)->get();
    }

    /**
     * Check if site should sync at given time
     */
    public function shouldSyncAt($hour, $minute)
    {
        if (!$this->sync_enabled) {
            return false;
        }

        $startTime = $this->sync_start_hour * 60 + $this->sync_start_minute;
        $endTime = $startTime + $this->sync_duration_minutes;
        $currentTime = $hour * 60 + $minute;

        return $currentTime >= $startTime && $currentTime <= $endTime;
    }

    /**
     * Get next sync time
     */
    public function getNextSyncTime()
    {
        $now = now();
        $syncTime = $now->copy()->setHour($this->sync_start_hour)->setMinute($this->sync_start_minute)->setSecond(0);

        if ($syncTime->isPast()) {
            $syncTime->addDay();
        }

        return $syncTime;
    }

    /**
     * Get sync time as string
     */
    public function getSyncTimeString()
    {
        return sprintf('%02d:%02d', $this->sync_start_hour, $this->sync_start_minute);
    }
}
