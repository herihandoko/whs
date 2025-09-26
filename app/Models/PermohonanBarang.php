<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Traits\HasSync;
use App\Models\MasterDataLokasi;

class PermohonanBarang extends Model
{
    use HasFactory, SoftDeletes, LogsActivity, HasSync;

    protected $table = 'permohonan_barang';

    protected $fillable = [
        'nomor_permohonan',
        'tanggal_periode',
        'unit_code',
        'unit_name',
        'serial_number',
        'keperluan',
        'priority',
        'status',
        'requested_by',
        'requested_by_user_id',
        'requested_at',
        'acknowledged_by',
        'acknowledged_by_user_id',
        'acknowledged_at',
        'approved_by',
        'approved_by_user_id',
        'approved_at',
        'closed_by',
        'closed_at',
        'cancelled_reason',
        'rejection_reason',
        'lokasi_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at_sync',
        'updated_at_sync',
        'sync_status',
        'sync_hash',
        'is_offline_created'
    ];

    protected $casts = [
        'tanggal_periode' => 'date',
        'requested_at' => 'datetime',
        'acknowledged_at' => 'datetime',
        'approved_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    // Status Constants
    const STATUS_DRAFT = 'draft';
    const STATUS_SUBMITTED = 'submitted';
    const STATUS_ACKNOWLEDGED = 'acknowledged';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_CLOSED = 'closed';

    // Priority Constants
    const PRIORITY_LOW = 'low';
    const PRIORITY_NORMAL = 'normal';
    const PRIORITY_HIGH = 'high';
    const PRIORITY_URGENT = 'urgent';

    // Status Labels
    public static function getStatusLabels()
    {
        return [
            self::STATUS_DRAFT => 'Draft',
            self::STATUS_SUBMITTED => 'Submitted',
            self::STATUS_ACKNOWLEDGED => 'Acknowledged',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected',
            self::STATUS_CANCELLED => 'Cancelled',
            self::STATUS_CLOSED => 'Closed',
        ];
    }

    // Priority Labels
    public static function getPriorityLabels()
    {
        return [
            self::PRIORITY_LOW => 'Low',
            self::PRIORITY_NORMAL => 'Normal',
            self::PRIORITY_HIGH => 'High',
            self::PRIORITY_URGENT => 'Urgent',
        ];
    }

    // Get Status Label
    public function getStatusLabelAttribute()
    {
        return self::getStatusLabels()[$this->status] ?? $this->status;
    }

    // Get Priority Label
    public function getPriorityLabelAttribute()
    {
        return self::getPriorityLabels()[$this->priority] ?? $this->priority;
    }

    // Get WO Number (alias for nomor_permohonan)
    public function getNomorWoAttribute()
    {
        return $this->nomor_permohonan;
    }

    // Status Badge Classes
    public function getStatusBadgeClassAttribute()
    {
        $classes = [
            self::STATUS_DRAFT => 'badge-light-secondary',
            self::STATUS_SUBMITTED => 'badge-light-info',
            self::STATUS_ACKNOWLEDGED => 'badge-light-warning',
            self::STATUS_APPROVED => 'badge-light-success',
            self::STATUS_REJECTED => 'badge-light-danger',
            self::STATUS_CANCELLED => 'badge-light-danger',
            self::STATUS_CLOSED => 'badge-light-dark',
        ];

        return $classes[$this->status] ?? 'badge-light-secondary';
    }

    // Priority Badge Classes
    public function getPriorityBadgeClassAttribute()
    {
        $classes = [
            self::PRIORITY_LOW => 'badge-light-secondary',
            self::PRIORITY_NORMAL => 'badge-light-info',
            self::PRIORITY_HIGH => 'badge-light-warning',
            self::PRIORITY_URGENT => 'badge-light-danger',
        ];

        return $classes[$this->priority] ?? 'badge-light-secondary';
    }

    // Relationships
    public function details()
    {
        return $this->hasMany(PermohonanBarangDetail::class, 'permohonan_id');
    }

    public function lokasi()
    {
        return $this->belongsTo(MasterDataLokasi::class, 'lokasi_id');
    }

    public function unit()
    {
        return $this->belongsTo(MasterUnit::class, 'unit_code', 'kode_unit');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deleter()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function orderLists()
    {
        return $this->belongsToMany(OrderList::class, 'order_list_work_order', 'permohonan_barang_id', 'order_list_id');
    }

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'tanggal_periode',
                'keperluan',
                'nomor_permohonan',
                'requested_by',
                'requested_at',
                'acknowledged_by',
                'acknowledged_at',
                'approved_by',
                'approved_at',
                'closed_by',
                'closed_at',
                'unit_code'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // Generate WO Number
    public static function generateWONumber()
    {
        $year = date('y');
        $currentUser = auth()->user();

        // Get user's location initial
        $lokasiInitial = 'ADG'; // Default fallback
        if ($currentUser && $currentUser->id_lokasi) {
            $lokasi = MasterDataLokasi::find($currentUser->id_lokasi);
            if ($lokasi && $lokasi->lokasi_initial) {
                $lokasiInitial = $lokasi->lokasi_initial;
            }
        }

        // Get last WO for current year and location
        $lastWO = self::whereYear('created_at', date('Y'))
                      ->where('lokasi_id', $currentUser ? $currentUser->id_lokasi : null)
                      ->orderBy('id', 'desc')
                      ->first();

        $sequence = 1;
        if ($lastWO) {
            // Extract sequence number from existing WO number
            $parts = explode('/', $lastWO->nomor_permohonan);
            if (count($parts) >= 1) {
                $sequence = intval($parts[0]) + 1;
            }
        }

        return sprintf('%04d/WO-%s/%s', $sequence, $lokasiInitial, $year);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->whereNull('approved_by');
    }

    public function scopeApproved($query)
    {
        return $query->whereNotNull('approved_by');
    }

    public function scopeAcknowledged($query)
    {
        return $query->whereNotNull('acknowledged_by');
    }

    public function scopeByLokasi($query)
    {
        return $query->where('lokasi_id', auth()->user()->id_lokasi);
    }

    // Check if WO can be submitted
    public function canBeSubmitted()
    {
        return $this->status === self::STATUS_DRAFT;
    }

    // Check if WO can be acknowledged
    public function canBeAcknowledged()
    {
        return $this->status === self::STATUS_SUBMITTED;
    }

    // Check if WO can be approved
    public function canBeApproved()
    {
        return in_array($this->status, [self::STATUS_SUBMITTED, self::STATUS_ACKNOWLEDGED]);
    }

    // Check if WO can be rejected
    public function canBeRejected()
    {
        return in_array($this->status, [self::STATUS_SUBMITTED, self::STATUS_ACKNOWLEDGED]);
    }

    // Check if WO can be cancelled
    public function canBeCancelled()
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_SUBMITTED]);
    }

    public function isProcessedInOrderList()
    {
        return $this->orderLists()
            ->whereIn('status', [
                \App\Models\OrderList::STATUS_SUBMITTED,
                \App\Models\OrderList::STATUS_PROCESSED_TO_PO,
                \App\Models\OrderList::STATUS_PROCESSED_TO_DO,
                \App\Models\OrderList::STATUS_OUTSTANDING_PO,
                \App\Models\OrderList::STATUS_CLOSED
            ])
            ->exists();
    }
}
