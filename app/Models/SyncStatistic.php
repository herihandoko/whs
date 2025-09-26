<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SyncStatistic extends Model
{
    use HasFactory;

    protected $fillable = [
        'sync_type',
        'sync_direction',
        'site_id',
        'sync_date',
        'total_records',
        'successful_records',
        'failed_records',
        'conflict_records',
        'success_rate',
        'avg_duration_seconds',
        'max_duration_seconds',
        'min_duration_seconds'
    ];

    protected $casts = [
        'sync_date' => 'date',
        'success_rate' => 'decimal:2'
    ];

    // Constants for sync type
    const TYPE_MASTER_DATA = 'master_data';
    const TYPE_TRANSACTION = 'transaction';
    const TYPE_INVENTORY = 'inventory';

    // Constants for sync direction
    const DIRECTION_HO_TO_SITE = 'ho_to_site';
    const DIRECTION_SITE_TO_HO = 'site_to_ho';
    const DIRECTION_BIDIRECTIONAL = 'bidirectional';

    /**
     * Scope for specific sync type
     */
    public function scopeByType($query, $type)
    {
        return $query->where('sync_type', $type);
    }

    /**
     * Scope for specific direction
     */
    public function scopeByDirection($query, $direction)
    {
        return $query->where('sync_direction', $direction);
    }

    /**
     * Scope for specific site
     */
    public function scopeBySite($query, $siteId)
    {
        return $query->where('site_id', $siteId);
    }

    /**
     * Scope for date range
     */
    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('sync_date', [$startDate, $endDate]);
    }

    /**
     * Calculate success rate
     */
    public function calculateSuccessRate()
    {
        if ($this->total_records > 0) {
            $this->success_rate = ($this->successful_records / $this->total_records) * 100;
        } else {
            $this->success_rate = 0;
        }
        return $this;
    }

    /**
     * Update statistics
     */
    public function updateStats($total, $successful, $failed, $conflict, $duration)
    {
        $this->total_records = $total;
        $this->successful_records = $successful;
        $this->failed_records = $failed;
        $this->conflict_records = $conflict;

        $this->calculateSuccessRate();

        if ($duration > 0) {
            $this->avg_duration_seconds = $duration;
            $this->max_duration_seconds = max($this->max_duration_seconds, $duration);
            $this->min_duration_seconds = $this->min_duration_seconds > 0 ? min($this->min_duration_seconds, $duration) : $duration;
        }

        $this->save();
    }

    /**
     * Get daily statistics
     */
    public static function getDailyStats($date = null)
    {
        $date = $date ?: now()->toDateString();

        return self::where('sync_date', $date)
                  ->selectRaw('
                      sync_type,
                      sync_direction,
                      SUM(total_records) as total_records,
                      SUM(successful_records) as successful_records,
                      SUM(failed_records) as failed_records,
                      SUM(conflict_records) as conflict_records,
                      AVG(success_rate) as avg_success_rate,
                      AVG(avg_duration_seconds) as avg_duration
                  ')
                  ->groupBy('sync_type', 'sync_direction')
                  ->get();
    }

    /**
     * Get site statistics
     */
    public static function getSiteStats($siteId, $days = 7)
    {
        $startDate = now()->subDays($days)->toDateString();

        return self::where('site_id', $siteId)
                  ->where('sync_date', '>=', $startDate)
                  ->orderBy('sync_date', 'desc')
                  ->get();
    }
}
