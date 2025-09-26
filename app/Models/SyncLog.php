<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class SyncLog extends Model
{
    use HasFactory;

    protected $table = 'sync_logs';

    protected $fillable = [
        'sync_type',
        'entity_type',
        'entity_id',
        'action',
        'status',
        'sync_direction',
        'data_payload',
        'error_message',
        'sync_timestamp',
        'site_id',
        'ho_id'
    ];

    protected $casts = [
        'data_payload' => 'array',
        'sync_timestamp' => 'datetime',
    ];

    // Sync Types
    const TYPE_MASTER_DATA = 'master_data';
    const TYPE_TRANSACTION = 'transaction';
    const TYPE_INVENTORY = 'inventory';

    // Actions
    const ACTION_CREATE = 'create';
    const ACTION_UPDATE = 'update';
    const ACTION_DELETE = 'delete';
    const ACTION_SYNC = 'sync';

    // Status
    const STATUS_PENDING = 'pending';
    const STATUS_SUCCESS = 'success';
    const STATUS_FAILED = 'failed';
    const STATUS_CONFLICT = 'conflict';

    // Directions
    const DIRECTION_HO_TO_SITE = 'ho_to_site';
    const DIRECTION_SITE_TO_HO = 'site_to_ho';
    const DIRECTION_BIDIRECTIONAL = 'bidirectional';

    // Relationships
    public function site()
    {
        return $this->belongsTo(MasterDataLokasi::class, 'site_id');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeFailed($query)
    {
        return $query->where('status', self::STATUS_FAILED);
    }

    public function scopeByEntity($query, $entityType, $entityId)
    {
        return $query->where('entity_type', $entityType)
                    ->where('entity_id', $entityId);
    }

    public function scopeBySyncType($query, $syncType)
    {
        return $query->where('sync_type', $syncType);
    }

    // Helper methods
    public function markAsSuccess($data = null)
    {
        $this->update([
            'status' => self::STATUS_SUCCESS,
            'data_payload' => $data,
            'sync_timestamp' => now()
        ]);
    }

    public function markAsFailed($errorMessage)
    {
        $this->update([
            'status' => self::STATUS_FAILED,
            'error_message' => $errorMessage,
            'sync_timestamp' => now()
        ]);
    }

    public function markAsConflict($conflictData)
    {
        $this->update([
            'status' => self::STATUS_CONFLICT,
            'data_payload' => $conflictData,
            'sync_timestamp' => now()
        ]);
    }
}
