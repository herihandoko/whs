<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Traits\HasSync;

class StockOpnameDetail extends Model
{
    use HasFactory, LogsActivity, HasSync;

    protected $table = 'stock_opname_details';

    protected $fillable = [
        'stock_opname_id',
        'sparepart_id',
        'inventory_id',
        'system_quantity',
        'physical_quantity',
        'variance',
        'adjusted_quantity',
        'unit',
        'notes',
        'status',
        'counted_by',
        'counted_at',
        'verified_by',
        'verified_at',
        'created_at_sync',
        'updated_at_sync',
        'sync_status',
        'sync_hash',
        'is_offline_created'
    ];

    protected $casts = [
        'system_quantity' => 'decimal:2',
        'physical_quantity' => 'decimal:2',
        'variance' => 'decimal:2',
        'adjusted_quantity' => 'decimal:2',
        'counted_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    // Status Constants
    const STATUS_PENDING = 'pending';
    const STATUS_COUNTED = 'counted';
    const STATUS_ADJUSTED = 'adjusted';
    const STATUS_VERIFIED = 'verified';

    // Relationships
    public function stockOpname()
    {
        return $this->belongsTo(StockOpname::class, 'stock_opname_id');
    }

    public function sparepart()
    {
        return $this->belongsTo(Sparepart::class, 'sparepart_id');
    }

    public function inventory()
    {
        return $this->belongsTo(Inventory::class, 'inventory_id');
    }

    public function counter()
    {
        return $this->belongsTo(User::class, 'counted_by');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'physical_quantity',
                'variance',
                'adjusted_quantity',
                'notes',
                'status'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // Accessors
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            self::STATUS_PENDING => 'Pending',
            self::STATUS_COUNTED => 'Counted',
            self::STATUS_ADJUSTED => 'Adjusted',
            self::STATUS_VERIFIED => 'Verified',
            default => 'Unknown'
        };
    }

    public function getStatusBadgeClassAttribute()
    {
        return match($this->status) {
            self::STATUS_PENDING => 'badge-light-secondary',
            self::STATUS_COUNTED => 'badge-light-info',
            self::STATUS_ADJUSTED => 'badge-light-warning',
            self::STATUS_VERIFIED => 'badge-light-success',
            default => 'badge-light-secondary'
        };
    }

    public function getVarianceClassAttribute()
    {
        if ($this->variance == 0) {
            return 'text-success';
        } elseif ($this->variance > 0) {
            return 'text-info';
        } else {
            return 'text-danger';
        }
    }

    public function getVarianceIconAttribute()
    {
        if ($this->variance == 0) {
            return 'fas fa-check';
        } elseif ($this->variance > 0) {
            return 'fas fa-plus';
        } else {
            return 'fas fa-minus';
        }
    }

    // Methods
    public function calculateVariance()
    {
        $this->variance = $this->physical_quantity - $this->system_quantity;
        return $this->variance;
    }

    public function canBeCounted()
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function canBeAdjusted()
    {
        return $this->status === self::STATUS_COUNTED && $this->variance != 0;
    }

    public function canBeVerified()
    {
        return in_array($this->status, [self::STATUS_COUNTED, self::STATUS_ADJUSTED]);
    }

    public function markAsCounted($userId)
    {
        $this->update([
            'status' => self::STATUS_COUNTED,
            'counted_by' => $userId,
            'counted_at' => now()
        ]);
    }

    public function markAsAdjusted($userId)
    {
        $this->update([
            'status' => self::STATUS_ADJUSTED,
            'adjusted_quantity' => $this->physical_quantity
        ]);
    }

    public function markAsVerified($userId)
    {
        $this->update([
            'status' => self::STATUS_VERIFIED,
            'verified_by' => $userId,
            'verified_at' => now()
        ]);
    }

    public function applyAdjustment()
    {
        if ($this->adjusted_quantity !== null) {
            $this->inventory->update([
                'quantity' => $this->adjusted_quantity
            ]);
        }
    }
}
