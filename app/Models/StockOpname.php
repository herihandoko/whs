<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Traits\HasSync;
use Carbon\Carbon;

class StockOpname extends Model
{
    use HasFactory, SoftDeletes, LogsActivity, HasSync;

    protected $table = 'stock_opnames';

    protected $fillable = [
        'nomor_opname',
        'title',
        'description',
        'tanggal_opname',
        'tanggal_selesai',
        'status',
        'type',
        'lokasi_id',
        'jenis_barang_id',
        'created_by',
        'approved_by',
        'approved_at',
        'notes',
        'created_at_sync',
        'updated_at_sync',
        'sync_status',
        'sync_hash',
        'is_offline_created'
    ];

    protected $casts = [
        'tanggal_opname' => 'date',
        'tanggal_selesai' => 'date',
        'approved_at' => 'datetime',
    ];

    // Status Constants
    const STATUS_DRAFT = 'draft';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';

    // Type Constants
    const TYPE_MONTHLY = 'monthly';
    const TYPE_QUARTERLY = 'quarterly';
    const TYPE_YEARLY = 'yearly';
    const TYPE_SPECIAL = 'special';

    // Relationships
    public function lokasi()
    {
        return $this->belongsTo(MasterDataLokasi::class, 'lokasi_id');
    }

    public function jenisBarang()
    {
        return $this->belongsTo(MasterJenisBarang::class, 'jenis_barang_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function details()
    {
        return $this->hasMany(StockOpnameDetail::class);
    }

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'nomor_opname',
                'title',
                'description',
                'tanggal_opname',
                'status',
                'type',
                'lokasi_id',
                'notes'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // Accessors
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            self::STATUS_DRAFT => 'Draft',
            self::STATUS_IN_PROGRESS => 'In Progress',
            self::STATUS_COMPLETED => 'Completed',
            self::STATUS_CANCELLED => 'Cancelled',
            default => 'Unknown'
        };
    }

    public function getStatusBadgeClassAttribute()
    {
        return match($this->status) {
            self::STATUS_DRAFT => 'badge-light-secondary',
            self::STATUS_IN_PROGRESS => 'badge-light-warning',
            self::STATUS_COMPLETED => 'badge-light-success',
            self::STATUS_CANCELLED => 'badge-light-danger',
            default => 'badge-light-secondary'
        };
    }

    public function getTypeLabelAttribute()
    {
        return match($this->type) {
            self::TYPE_MONTHLY => 'Monthly',
            self::TYPE_QUARTERLY => 'Quarterly',
            self::TYPE_YEARLY => 'Yearly',
            self::TYPE_SPECIAL => 'Special',
            default => 'Unknown'
        };
    }

    // Scopes
    public function scopeByLokasi($query, $lokasiId = null)
    {
        if ($lokasiId) {
            return $query->where('lokasi_id', $lokasiId);
        }

        $user = auth()->user();
        if ($user && $user->id_lokasi) {
            return $query->where('lokasi_id', $user->id_lokasi);
        }

        return $query;
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    // Methods
    public function canBeStarted()
    {
        return $this->status === self::STATUS_DRAFT;
    }

    public function canBeCompleted()
    {
        return $this->status === self::STATUS_IN_PROGRESS &&
               $this->details()->where('status', '!=', 'verified')->count() === 0;
    }

    public function canBeCancelled()
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_IN_PROGRESS]);
    }

    public function canBeApproved()
    {
        return $this->status === self::STATUS_COMPLETED && !$this->approved_by;
    }

    public function getProgressPercentage()
    {
        $totalItems = $this->details()->count();
        if ($totalItems === 0) return 0;

        $countedItems = $this->details()->where('status', '!=', 'pending')->count();
        return round(($countedItems / $totalItems) * 100, 2);
    }

    public function getTotalVariance()
    {
        return $this->details()->sum('variance');
    }

    public function getTotalItems()
    {
        return $this->details()->count();
    }

    public function getCountedItems()
    {
        return $this->details()->where('status', '!=', 'pending')->count();
    }

    public function getVerifiedItems()
    {
        return $this->details()->where('status', 'verified')->count();
    }
}
