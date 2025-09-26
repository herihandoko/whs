<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Traits\HasSync;
use Carbon\Carbon;

class DeliveryOrder extends Model
{
    use HasFactory, SoftDeletes, LogsActivity, HasSync;

    protected $table = 'delivery_orders';

    protected $fillable = [
        'nomor_do',
        'order_list_id',
        'purchase_order_id',
        'supplier_id',
        'supplier_name',
        'supplier_address',
        'supplier_phone',
        'supplier_email',
        'tanggal_do',
        'tanggal_estimasi_tiba',
        'tanggal_aktual_tiba',
        'status',
        'priority',
        'keterangan',
        'remarks',
        'jalur_pengiriman',
        'jasa_pengiriman',
        'rejection_reason',
        'total_amount',
        'currency',
        'lokasi_id',
        'sending_lokasi_id',
        'receiving_lokasi_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at_sync',
        'updated_at_sync',
        'sync_status',
        'sync_hash',
        'is_offline_created',
        'approved_by',
        'approved_at',
        'acknowledged_by',
        'acknowledged_at',
        'rejected_by',
        'rejected_at',
        'delivered_by',
        'delivered_at',
        'received_by',
        'received_at'
    ];

    protected $casts = [
        'tanggal_do' => 'date',
        'tanggal_estimasi_tiba' => 'date',
        'tanggal_aktual_tiba' => 'date',
        'total_amount' => 'decimal:2',
        'approved_at' => 'datetime',
        'acknowledged_at' => 'datetime',
        'rejected_at' => 'datetime',
        'delivered_at' => 'datetime',
        'received_at' => 'datetime',
    ];

    // Status Constants
    const STATUS_DRAFT = 'draft';
    const STATUS_SUBMITTED = 'submitted';
    const STATUS_ACKNOWLEDGED = 'acknowledged';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';
    const STATUS_IN_TRANSIT = 'in_transit';
    const STATUS_DELIVERED = 'delivered';
    const STATUS_RECEIVED = 'received';
    const STATUS_CLOSED = 'closed';
    const STATUS_CANCELLED = 'cancelled';

    // Priority Constants
    const PRIORITY_LOW = 'low';
    const PRIORITY_NORMAL = 'normal';
    const PRIORITY_HIGH = 'high';
    const PRIORITY_URGENT = 'urgent';

    // Jalur Pengiriman Constants
    const JALUR_DARAT = 'darat';
    const JALUR_LAUT = 'laut';
    const JALUR_UDARA = 'udara';

    // Status Labels
    public static function getStatusLabels()
    {
        return [
            self::STATUS_DRAFT => 'Draft',
            self::STATUS_SUBMITTED => 'Submitted',
            self::STATUS_ACKNOWLEDGED => 'Acknowledged',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected',
            self::STATUS_IN_TRANSIT => 'In Transit',
            self::STATUS_DELIVERED => 'Delivered',
            self::STATUS_RECEIVED => 'Received',
            self::STATUS_CLOSED => 'Closed',
            self::STATUS_CANCELLED => 'Cancelled',
        ];
    }

    // Jalur Pengiriman Labels
    public static function getJalurPengirimanLabels()
    {
        return [
            self::JALUR_DARAT => 'Via Darat',
            self::JALUR_LAUT => 'Via Laut',
            self::JALUR_UDARA => 'Via Udara',
        ];
    }

    // Priority Labels
    public static function getPriorityLabels()
    {
        return [
            // self::PRIORITY_LOW => 'Low',
            self::PRIORITY_NORMAL => 'Normal',
            // self::PRIORITY_HIGH => 'High',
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

    // Status Badge Classes
    public function getStatusBadgeClassAttribute()
    {
        $classes = [
            self::STATUS_DRAFT => 'badge-light-warning',
            self::STATUS_SUBMITTED => 'badge-light-info',
            self::STATUS_ACKNOWLEDGED => 'badge-light-primary',
            self::STATUS_APPROVED => 'badge-light-success',
            self::STATUS_REJECTED => 'badge-light-danger',
            self::STATUS_IN_TRANSIT => 'badge-light-warning',
            self::STATUS_DELIVERED => 'badge-light-info',
            self::STATUS_RECEIVED => 'badge-light-success',
            self::STATUS_CLOSED => 'badge-light-dark',
            self::STATUS_CANCELLED => 'badge-light-danger',
        ];

        return $classes[$this->status] ?? 'badge-light-secondary';
    }

    // Priority Badge Classes
    public function getPriorityBadgeClassAttribute()
    {
        $classes = [
            self::PRIORITY_LOW => 'badge-light-info',
            self::PRIORITY_NORMAL => 'badge-light-primary',
            self::PRIORITY_HIGH => 'badge-light-warning',
            self::PRIORITY_URGENT => 'badge-light-danger',
        ];

        return $classes[$this->priority] ?? 'badge-light-secondary';
    }

    // Relationships
    public function details()
    {
        return $this->hasMany(DeliveryOrderDetail::class, 'delivery_order_id');
    }

    public function orderList()
    {
        return $this->belongsTo(OrderList::class, 'order_list_id');
    }

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'purchase_order_id');
    }

    public function supplier()
    {
        return $this->belongsTo(MasterSupplier::class, 'supplier_id');
    }

    public function lokasi()
    {
        return $this->belongsTo(MasterDataLokasi::class, 'lokasi_id');
    }

    public function goodsReceipts()
    {
        return $this->hasMany(GoodsReceipt::class, 'delivery_order_id');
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

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function acknowledger()
    {
        return $this->belongsTo(User::class, 'acknowledged_by');
    }

    public function rejector()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public function deliverer()
    {
        return $this->belongsTo(User::class, 'delivered_by');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'nomor_do',
                'purchase_order_id',
                'supplier_id',
                'supplier_name',
                'tanggal_do',
                'tanggal_estimasi_tiba',
                'status',
                'priority',
                'keterangan',
                'total_amount',
                'currency'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // Generate DO Number
    public static function generateDONumber()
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

        // Get last DO for current year and location (RESET PER TAHUN)
        $lastDO = self::whereYear('created_at', date('Y'))
                      ->where('lokasi_id', $currentUser ? $currentUser->id_lokasi : null)
                      ->orderBy('id', 'desc')
                      ->first();

        $sequence = 1;
        if ($lastDO) {
            // Extract sequence number from existing DO number
            $parts = explode('/', $lastDO->nomor_do);
            if (count($parts) >= 1) {
                $sequence = intval($parts[0]) + 1;
            }
        }

        return sprintf('%04d/DO-%s/%s', $sequence, $lokasiInitial, $year);
    }

    // Check if DO can be submitted
    public function canBeSubmitted()
    {
        return $this->status === self::STATUS_DRAFT;
    }

    // Check if DO can be acknowledged
    public function canBeAcknowledged()
    {
        return $this->status === self::STATUS_SUBMITTED;
    }

    // Check if DO can be approved
    public function canBeApproved()
    {
        return in_array($this->status, [self::STATUS_SUBMITTED, self::STATUS_ACKNOWLEDGED]);
    }

    // Check if DO can be rejected
    public function canBeRejected()
    {
        return in_array($this->status, [self::STATUS_SUBMITTED, self::STATUS_ACKNOWLEDGED]);
    }

    // Check if DO can be in transit
    public function canBeInTransit()
    {
        return $this->status === self::STATUS_APPROVED;
    }

    // Check if DO can be delivered
    public function canBeDelivered()
    {
        return $this->status === self::STATUS_IN_TRANSIT;
    }

    // Check if DO can be received
    public function canBeReceived()
    {
        return $this->status === self::STATUS_DELIVERED;
    }

    // Check if DO can be closed
    public function canBeClosed()
    {
        return in_array($this->status, [self::STATUS_RECEIVED, self::STATUS_DELIVERED]);
    }

    // Check if DO can be cancelled
    public function canBeCancelled()
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_SUBMITTED, self::STATUS_DELIVERED]);
    }

    // Check if DO can be revised
    public function canBeRevised()
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_SUBMITTED, self::STATUS_ACKNOWLEDGED, self::STATUS_APPROVED, self::STATUS_DELIVERED]);
    }

    /**
     * Check if DO has related Goods Receipt that prevents revision
     */
    public function hasRelatedGoodsReceipt()
    {
        $hasGR = $this->goodsReceipts()->exists();

        return [
            'has_gr' => $hasGR,
            'gr_numbers' => $hasGR ? $this->getRelatedGRNumbers() : []
        ];
    }

    /**
     * Get related GR numbers
     */
    public function getRelatedGRNumbers()
    {
        return $this->goodsReceipts()->pluck('nomor_gr')->unique()->toArray();
    }

    // Calculate total amount
    public function calculateTotalAmount()
    {
        $total = $this->details()->sum('total_price');
        $this->update(['total_amount' => $total]);
        return $total;
    }

    // Relationships for cross-location
    public function sendingLokasi()
    {
        return $this->belongsTo(MasterDataLokasi::class, 'sending_lokasi_id');
    }

    public function receivingLokasi()
    {
        return $this->belongsTo(MasterDataLokasi::class, 'receiving_lokasi_id');
    }

    // Scopes
    public function scopeDraft($query)
    {
        return $query->where('status', self::STATUS_DRAFT);
    }

    public function scopeSubmitted($query)
    {
        return $query->where('status', self::STATUS_SUBMITTED);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopeInTransit($query)
    {
        return $query->where('status', self::STATUS_IN_TRANSIT);
    }

    public function scopeDelivered($query)
    {
        return $query->where('status', self::STATUS_DELIVERED);
    }

    public function scopeReceived($query)
    {
        return $query->where('status', self::STATUS_RECEIVED);
    }

    public function scopeBySupplier($query, $supplierId)
    {
        return $query->where('supplier_id', $supplierId);
    }

    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopeUrgent($query)
    {
        return $query->where('priority', self::PRIORITY_URGENT);
    }

    public function scopeByLokasi($query)
    {
        return $query->where('lokasi_id', auth()->user()->id_lokasi);
    }
}
