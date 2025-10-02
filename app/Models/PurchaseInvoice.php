<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PurchaseInvoice extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'purchase_invoices';

    protected $fillable = [
        'nomor_invoice',
        'nomor_invoice_supplier',
        'purchase_order_id',
        'delivery_order_id',
        'goods_receipt_id',
        'supplier_id',
        'supplier_name',
        'supplier_address',
        'supplier_phone',
        'supplier_email',
        'tanggal_invoice',
        'tanggal_jatuh_tempo',
        'tanggal_pembayaran',
        'status',
        'revisi_no',
        'original_pi_id',
        'revised_by',
        'revised_at',
        'revision_reason',
        'priority',
        'keterangan',
        'remarks',
        'rejection_reason',
        'subtotal',
        'discount_amount',
        'discount_percentage',
        'tax_amount',
        'tax_percentage',
        'ppn_percentage',
        'ppn_amount',
        'pph23_percentage',
        'pph23_amount',
        'subtotal_after_discount',
        'biaya_tambahan_total',
        'total_amount',
        'paid_amount',
        'remaining_amount',
        'currency',
        'payment_method',
        'payment_reference',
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
        'paid_by',
        'paid_at'
    ];

    protected $casts = [
        'tanggal_invoice' => 'date',
        'tanggal_jatuh_tempo' => 'date',
        'tanggal_pembayaran' => 'date',
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'discount_percentage' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'tax_percentage' => 'decimal:2',
        'ppn_percentage' => 'decimal:2',
        'ppn_amount' => 'decimal:2',
        'pph23_percentage' => 'decimal:2',
        'pph23_amount' => 'decimal:2',
        'subtotal_after_discount' => 'decimal:2',
        'biaya_tambahan_total' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'approved_at' => 'datetime',
        'acknowledged_at' => 'datetime',
        'rejected_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    // Status Constants
    const STATUS_DRAFT = 'draft';
    const STATUS_SUBMITTED = 'submitted';
    const STATUS_ACKNOWLEDGED = 'acknowledged';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';
    const STATUS_PAID = 'paid';
    const STATUS_OVERDUE = 'overdue';
    const STATUS_CANCELLED = 'cancelled';

    // Priority Constants
    const PRIORITY_LOW = 'low';
    const PRIORITY_NORMAL = 'normal';
    const PRIORITY_HIGH = 'high';
    const PRIORITY_URGENT = 'urgent';

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'nomor_invoice', 'status', 'priority', 'total_amount',
                'paid_amount', 'remaining_amount', 'tanggal_pembayaran'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // Status Labels
    public static function getStatusLabels()
    {
        return [
            self::STATUS_DRAFT => 'Draft',
            self::STATUS_SUBMITTED => 'Submitted',
            self::STATUS_ACKNOWLEDGED => 'Acknowledged',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected',
            self::STATUS_PAID => 'Paid',
            self::STATUS_OVERDUE => 'Overdue',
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

    // Accessors
    public function getStatusLabelAttribute()
    {
        return self::getStatusLabels()[$this->status] ?? 'Unknown';
    }

    public function getPriorityLabelAttribute()
    {
        return self::getPriorityLabels()[$this->priority] ?? 'Unknown';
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
            self::STATUS_PAID => 'badge-light-success',
            self::STATUS_OVERDUE => 'badge-light-danger',
            self::STATUS_CANCELLED => 'badge-light-dark',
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
        return $this->hasMany(PurchaseInvoiceDetail::class, 'purchase_invoice_id');
    }

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'purchase_order_id');
    }

    public function deliveryOrder()
    {
        return $this->belongsTo(DeliveryOrder::class, 'delivery_order_id');
    }

    public function goodsReceipt()
    {
        return $this->belongsTo(GoodsReceipt::class, 'goods_receipt_id');
    }

    public function supplier()
    {
        return $this->belongsTo(MasterSupplier::class, 'supplier_id');
    }

    public function lokasi()
    {
        return $this->belongsTo(MasterDataLokasi::class, 'lokasi_id');
    }

    public function sendingLokasi()
    {
        return $this->belongsTo(MasterDataLokasi::class, 'sending_lokasi_id');
    }

    public function receivingLokasi()
    {
        return $this->belongsTo(MasterDataLokasi::class, 'receiving_lokasi_id');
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

    public function payer()
    {
        return $this->belongsTo(User::class, 'paid_by');
    }

    public function reviser()
    {
        return $this->belongsTo(User::class, 'revised_by');
    }

    public function originalPI()
    {
        return $this->belongsTo(PurchaseInvoice::class, 'original_pi_id');
    }

    public function revisions()
    {
        return $this->hasMany(PurchaseInvoice::class, 'original_pi_id');
    }

    // Increment revision number
    public function incrementRevision($revisionReason = null)
    {
        $this->revisi_no = $this->revisi_no + 1;
        $this->revised_by = auth()->id();
        $this->revised_at = now();
        $this->revision_reason = $revisionReason;
        $this->save();

        return $this;
    }

    // Get revision display text
    public function getRevisionDisplayAttribute()
    {
        if ($this->revisi_no > 0) {
            return "Revisi {$this->revisi_no}";
        }
        return "Original";
    }

    // Generate Invoice Number
    public static function generateInvoiceNumber()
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

        // Get last Invoice for current year and location (RESET PER TAHUN)
        $lastInvoice = self::whereYear('created_at', date('Y'))
                           ->where('lokasi_id', $currentUser ? $currentUser->id_lokasi : null)
                           ->orderBy('id', 'desc')
                           ->first();

        $sequence = 1;
        if ($lastInvoice && $lastInvoice->nomor_invoice) {
            // Extract sequence number from existing Invoice number
            $parts = explode('/', $lastInvoice->nomor_invoice);
            if (count($parts) >= 1) {
                $sequence = intval($parts[0]) + 1;
            }
        }

        return sprintf('%04d/INV-%s/%s', $sequence, $lokasiInitial, $year);
    }

    // Check if invoice can be submitted
    public function canBeSubmitted()
    {
        return $this->status === self::STATUS_DRAFT;
    }

    // Check if invoice can be acknowledged
    public function canBeAcknowledged()
    {
        return $this->status === self::STATUS_SUBMITTED;
    }

    // Check if invoice can be approved
    public function canBeApproved()
    {
        return in_array($this->status, [self::STATUS_SUBMITTED, self::STATUS_ACKNOWLEDGED]);
    }

    // Check if invoice can be rejected
    public function canBeRejected()
    {
        return in_array($this->status, [self::STATUS_SUBMITTED, self::STATUS_ACKNOWLEDGED]);
    }

    // Check if invoice can be paid
    public function canBePaid()
    {
        return $this->status === self::STATUS_APPROVED;
    }

    // Check if invoice can be cancelled
    public function canBeCancelled()
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_SUBMITTED]);
    }

    // Calculate total amount
    public function calculateTotalAmount()
    {
        // Calculate subtotal from items (without PPN/PPH)
        $subtotal = 0;
        $totalPPN = 0;
        $totalPPH23 = 0;
        
        foreach($this->details as $detail) {
            $itemSubtotal = $detail->qty_invoiced * $detail->unit_price;
            $itemPPN = ($itemSubtotal * ($detail->ppn_percentage ?? 0)) / 100;
            $itemPPH23 = ($itemSubtotal * ($detail->pph23_percentage ?? 0)) / 100;
            
            $subtotal += $itemSubtotal;
            $totalPPN += $itemPPN;
            $totalPPH23 += $itemPPH23;
        }
        
        $discountAmount = ($subtotal * $this->discount_percentage) / 100;
        $subtotalAfterDiscount = max(0, $subtotal - $discountAmount);

        // Use PPN/PPH per item (already calculated above)
        $totalAmount = $subtotalAfterDiscount + $totalPPN + $totalPPH23 + $this->biaya_tambahan_total;

        $this->update([
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'subtotal_after_discount' => $subtotalAfterDiscount,
            'ppn_amount' => $totalPPN,
            'pph23_amount' => $totalPPH23,
            'total_amount' => $totalAmount,
            'remaining_amount' => $totalAmount - $this->paid_amount
        ]);

        return $totalAmount;
    }

    // Check if invoice is overdue
    public function isOverdue()
    {
        return $this->tanggal_jatuh_tempo &&
               $this->tanggal_jatuh_tempo->isPast() &&
               $this->status !== self::STATUS_PAID;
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

    public function scopePaid($query)
    {
        return $query->where('status', self::STATUS_PAID);
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', self::STATUS_OVERDUE);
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
        $user = auth()->user();
        if ($user && $user->id_lokasi) {
            return $query->where('lokasi_id', $user->id_lokasi);
        }
        return $query;
    }

    public function scopeCrossLocation($query)
    {
        return $query->whereNotNull('sending_lokasi_id')
                    ->whereNotNull('receiving_lokasi_id')
                    ->where('sending_lokasi_id', '!=', DB::raw('receiving_lokasi_id'));
    }
}
