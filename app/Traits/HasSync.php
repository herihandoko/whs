<?php

namespace App\Traits;

use App\Models\SyncLog;
use App\Services\SyncService;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

trait HasSync
{
    /**
     * Boot the trait
     */
    protected static function bootHasSync()
    {
        static::creating(function ($model) {
            $model->setSyncFields();
        });

        static::updating(function ($model) {
            $model->updateSyncFields();
        });
    }

    /**
     * Set sync fields on creation
     */
    protected function setSyncFields()
    {
        $now = now();

        $this->created_at_sync = $now;
        $this->updated_at_sync = $now;
        $this->sync_status = 'pending'; // Changed from 'synced' to 'pending'
        $this->sync_hash = $this->generateSyncHash();

        // Mark as offline created if in offline mode
        if (config('app.offline_mode', false)) {
            $this->is_offline_created = true;
        }
    }

    /**
     * Update sync fields on update
     */
    protected function updateSyncFields()
    {
        $this->updated_at_sync = now();
        $this->sync_hash = $this->generateSyncHash();

        // Only mark as pending if it was previously synced and we're not explicitly setting it to synced
        if ($this->sync_status === 'synced' && !$this->isDirty('sync_status')) {
            $this->sync_status = 'pending';
        }
    }

    /**
     * Generate sync hash for conflict detection
     */
    protected function generateSyncHash()
    {
        $data = $this->getAttributes();
        unset($data['created_at_sync'], $data['updated_at_sync'], $data['sync_status'], $data['sync_hash']);

        return Hash::make(json_encode($data));
    }

    /**
     * Mark as synced
     */
    public function markAsSynced()
    {
        $this->update([
            'sync_status' => 'synced',
            'updated_at_sync' => now()
        ]);
    }

    /**
     * Mark as pending sync
     */
    public function markAsPendingSync()
    {
        $this->update([
            'sync_status' => 'pending',
            'updated_at_sync' => now()
        ]);
    }

    /**
     * Mark as conflict
     */
    public function markAsConflict()
    {
        $this->update([
            'sync_status' => 'conflict',
            'updated_at_sync' => now()
        ]);
    }

    /**
     * Check if needs sync
     */
    public function needsSync()
    {
        return $this->sync_status === 'pending';
    }

    /**
     * Check if has conflict
     */
    public function hasConflict()
    {
        return $this->sync_status === 'conflict';
    }

    /**
     * Check if is offline created
     */
    public function isOfflineCreated()
    {
        return $this->is_offline_created;
    }

    /**
     * Get sync age in minutes
     */
    public function getSyncAgeAttribute()
    {
        if (!$this->updated_at_sync) {
            return null;
        }

        return Carbon::parse($this->updated_at_sync)->diffInMinutes(now());
    }

    /**
     * Get sync status label
     */
    public function getSyncStatusLabelAttribute()
    {
        $labels = [
            'pending' => 'Pending Sync',
            'synced' => 'Synced',
            'conflict' => 'Conflict'
        ];

        return $labels[$this->sync_status] ?? 'Unknown';
    }

    /**
     * Get sync status badge class
     */
    public function getSyncStatusBadgeClassAttribute()
    {
        $classes = [
            'pending' => 'badge-light-warning',
            'synced' => 'badge-light-success',
            'conflict' => 'badge-light-danger'
        ];

        return $classes[$this->sync_status] ?? 'badge-light-secondary';
    }

    /**
     * Create sync log entry
     */
    public function createSyncLog($action, $direction, $siteId = null)
    {
        $syncService = app(SyncService::class);

        return SyncLog::create([
            'sync_type' => $this->getSyncType(),
            'entity_type' => $this->getTable(),
            'entity_id' => $this->id,
            'action' => $action,
            'status' => SyncLog::STATUS_PENDING,
            'sync_direction' => $direction,
            'data_payload' => $this->toArray(),
            'site_id' => $siteId,
            'ho_id' => config('app.offline_mode', false) ? null : 1
        ]);
    }

    /**
     * Get sync type for this model
     */
    protected function getSyncType()
    {
        $masterDataModels = [
            'master_data_lokasi',
            'master_sparepart',
            'master_suppliers',
            'users'
        ];

        $transactionModels = [
            'order_list',
            'purchase_orders',
            'delivery_orders',
            'stock_opnames',
            'permohonan_barang'
        ];

        $table = $this->getTable();

        if (in_array($table, $masterDataModels)) {
            return SyncLog::TYPE_MASTER_DATA;
        }

        if (in_array($table, $transactionModels)) {
            return SyncLog::TYPE_TRANSACTION;
        }

        if ($table === 'inventory') {
            return SyncLog::TYPE_INVENTORY;
        }

        return SyncLog::TYPE_TRANSACTION; // Default
    }

    /**
     * Scope for pending sync
     */
    public function scopePendingSync($query)
    {
        return $query->where('sync_status', 'pending');
    }

    /**
     * Scope for synced
     */
    public function scopeSynced($query)
    {
        return $query->where('sync_status', 'synced');
    }

    /**
     * Scope for conflicts
     */
    public function scopeConflicts($query)
    {
        return $query->where('sync_status', 'conflict');
    }

    /**
     * Scope for offline created
     */
    public function scopeOfflineCreated($query)
    {
        return $query->where('is_offline_created', true);
    }

    /**
     * Scope for needs sync
     */
    public function scopeNeedsSync($query)
    {
        return $query->where('sync_status', 'pending');
    }
}
