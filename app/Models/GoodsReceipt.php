<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Carbon\Carbon;

class GoodsReceipt extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'goods_receipts';
    
    protected $fillable = [
        'nomor_gr',
        'delivery_order_id',
        'purchase_order_id',
        'supplier_id',
        'supplier_name',
        'supplier_address',
        'supplier_phone',
        'supplier_email',
        'tanggal_gr',
        'tanggal_penerimaan',
        'status',
        'priority',
        'keterangan',
        'remarks',
        'inspection_notes',
        'rejection_reason',
        'total_amount',
        'currency',
        'lokasi_id',
        'sending_lokasi_id',
        'receiving_lokasi_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'approved_by',
        'approved_at',
        'acknowledged_by',
        'acknowledged_at',
        'rejected_by',
        'rejected_at',
        'received_by',
        'received_at'
    ];

    protected $casts = [
        'tanggal_gr' => 'date',
        'tanggal_penerimaan' => 'date',
        'total_amount' => 'decimal:2',
        'approved_at' => 'datetime',
        'acknowledged_at' => 'datetime',
        'rejected_at' => 'datetime',
        'received_at' => 'datetime',
    ];

    // Status Constants
    const STATUS_DRAFT = 'draft';
    const STATUS_SUBMITTED = 'submitted';
    const STATUS_ACKNOWLEDGED = 'acknowledged';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';
    const STATUS_INSPECTED = 'inspected';
    const STATUS_RECEIVED = 'received';
    const STATUS_CLOSED = 'closed';
    const STATUS_CANCELLED = 'cancelled';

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
            self::STATUS_INSPECTED => 'Inspected',
            self::STATUS_RECEIVED => 'Received',
            self::STATUS_CLOSED => 'Closed',
            self::STATUS_CANCELLED => 'Cancelled',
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

    // Status Badge Classes
    public function getStatusBadgeClassAttribute()
    {
        $classes = [
            self::STATUS_DRAFT => 'bg-secondary',
            self::STATUS_SUBMITTED => 'bg-info',
            self::STATUS_ACKNOWLEDGED => 'bg-primary',
            self::STATUS_APPROVED => 'bg-success',
            self::STATUS_REJECTED => 'bg-danger',
            self::STATUS_INSPECTED => 'bg-warning',
            self::STATUS_RECEIVED => 'bg-success',
            self::STATUS_CLOSED => 'bg-dark',
            self::STATUS_CANCELLED => 'bg-danger',
        ];

        return $classes[$this->status] ?? 'bg-secondary';
    }

    // Priority Badge Classes
    public function getPriorityBadgeClassAttribute()
    {
        $classes = [
            self::PRIORITY_LOW => 'bg-secondary',
            self::PRIORITY_NORMAL => 'bg-info',
            self::PRIORITY_HIGH => 'bg-warning',
            self::PRIORITY_URGENT => 'bg-danger',
        ];

        return $classes[$this->priority] ?? 'bg-secondary';
    }

    // Relationships
    public function deliveryOrder()
    {
        return $this->belongsTo(DeliveryOrder::class, 'delivery_order_id');
    }

    public function purchaseInvoices()
    {
        return $this->hasMany(PurchaseInvoice::class, 'goods_receipt_id');
    }

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'purchase_order_id');
    }

    public function supplier()
    {
        return $this->belongsTo(MasterSupplier::class, 'supplier_id');
    }

    public function details()
    {
        return $this->hasMany(GoodsReceiptDetail::class, 'goods_receipt_id');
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

    public function rejecter()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function lokasi()
    {
        return $this->belongsTo(MasterDataLokasi::class, 'lokasi_id');
    }

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'nomor_gr',
                'delivery_order_id',
                'purchase_order_id',
                'supplier_id',
                'supplier_name',
                'tanggal_gr',
                'tanggal_penerimaan',
                'status',
                'priority',
                'keterangan',
                'remarks',
                'inspection_notes',
                'rejection_reason',
                'total_amount',
                'approved_by',
                'approved_at',
                'acknowledged_by',
                'acknowledged_at',
                'rejected_by',
                'rejected_at',
                'received_by',
                'received_at'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // Generate GR Number
    public static function generateGRNumber()
    {
        $year = date('y');
        $month = date('m');
        $currentUser = auth()->user();
        
        // Get user's location initial
        $lokasiInitial = 'ADG'; // Default fallback
        if ($currentUser && $currentUser->id_lokasi) {
            $lokasi = MasterDataLokasi::find($currentUser->id_lokasi);
            if ($lokasi && $lokasi->lokasi_initial) {
                $lokasiInitial = $lokasi->lokasi_initial;
            }
        }
        
        $lastGR = self::whereYear('created_at', date('Y'))
                      ->whereMonth('created_at', date('m'))
                      ->orderBy('id', 'desc')
                      ->first();
        
        $sequence = $lastGR ? intval(substr($lastGR->nomor_gr, 0, 4)) + 1 : 1;
        
        return sprintf('%04d/GR-%s/%s/%s', $sequence, $lokasiInitial, $month, $year);
    }

    // Check if GR can be submitted
    public function canBeSubmitted()
    {
        return $this->status === self::STATUS_DRAFT;
    }

    // Check if GR can be acknowledged
    public function canBeAcknowledged()
    {
        return $this->status === self::STATUS_SUBMITTED;
    }

    // Check if GR can be approved
    public function canBeApproved()
    {
        return in_array($this->status, [self::STATUS_SUBMITTED, self::STATUS_ACKNOWLEDGED]);
    }

    // Check if GR can be rejected
    public function canBeRejected()
    {
        return in_array($this->status, [self::STATUS_SUBMITTED, self::STATUS_ACKNOWLEDGED]);
    }

    // Check if GR can be inspected
    public function canBeInspected()
    {
        return $this->status === self::STATUS_APPROVED;
    }

    // Check if GR can be received
    public function canBeReceived()
    {
        return $this->status === self::STATUS_INSPECTED;
    }

    // Check if GR can be closed
    public function canBeClosed()
    {
        return in_array($this->status, [self::STATUS_RECEIVED, self::STATUS_INSPECTED]);
    }

    // Check if GR can be cancelled
    public function canBeCancelled()
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_SUBMITTED]);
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

    public function scopeInspected($query)
    {
        return $query->where('status', self::STATUS_INSPECTED);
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

    // Get supplier name
    public function getSupplierNameAttribute($value)
    {
        if ($this->supplier) {
            return $this->supplier->nama_supplier;
        }
        return $value;
    }
} 