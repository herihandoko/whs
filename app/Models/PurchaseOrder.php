<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Traits\HasSync;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PurchaseOrder extends Model
{
    use HasFactory, SoftDeletes, LogsActivity, HasSync;

    protected $table = 'purchase_orders';

    protected $fillable = [
        'nomor_po',
        'supplier_id',
        'jenis_barang_id',
        'is_manual_input',
        'supplier_name',
        'supplier_address',
        'supplier_phone',
        'supplier_email',
        'tanggal_po',
        'tanggal_dibutuhkan',
        'status',
        'priority',
        'keterangan',
        'remarks',
        'payment_remarks',
        'attendance',
        'ppn_percentage',
        'pph23_percentage',
        'discount_percentage',
        'discount_amount',
        'calculated_subtotal',
        'calculated_discount_total',
        'calculated_subtotal_after_discount',
        'calculated_ppn_amount',
        'calculated_pph23_amount',
        'calculated_grand_total',
        'total_amount',
        'currency',
        'lokasi_id',
        'delivery_location_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at_sync',
        'updated_at_sync',
        'sync_status',
        'sync_hash',
        'is_offline_created',
        'revisi_no',
        'revisi_form',
        'original_po_id',
        'revision_reason',
        'revised_by',
        'approved_by'
    ];

    protected $casts = [
        'tanggal_po' => 'date',
        'tanggal_dibutuhkan' => 'date',
        'total_amount' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'ppn_percentage' => 'decimal:2',
        'pph23_percentage' => 'decimal:2',
        'discount_percentage' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'calculated_subtotal' => 'decimal:2',
        'calculated_discount_total' => 'decimal:2',
        'calculated_subtotal_after_discount' => 'decimal:2',
        'calculated_ppn_amount' => 'decimal:2',
        'calculated_grand_total' => 'decimal:2',
        'is_manual_input' => 'boolean',
        'revisi_no' => 'integer',
        'approved_at' => 'datetime',
        'acknowledged_at' => 'datetime',
        'rejected_at' => 'datetime',
        'confirmed_at' => 'datetime',
    ];

    // Status Constants
    const STATUS_DRAFT = 'draft';
    const STATUS_SUBMITTED = 'submitted';
    const STATUS_ACKNOWLEDGED = 'acknowledged';
    const STATUS_PENDING_APPROVAL = 'pending_approval';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';
    const STATUS_PROCESSED = 'processed';
    const STATUS_PENDING_CONFIRMATION = 'pending_confirmation';
    const STATUS_CLOSED = 'closed';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_OUTSTANDING = 'outstanding';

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
            self::STATUS_PENDING_APPROVAL => 'Pending Approval',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected',
            self::STATUS_PROCESSED => 'Processed',
            self::STATUS_PENDING_CONFIRMATION => 'Pending Confirmation',
            self::STATUS_CLOSED => 'Closed',
            self::STATUS_CANCELLED => 'Cancelled',
            self::STATUS_OUTSTANDING => 'Outstanding',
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
            self::STATUS_PENDING_APPROVAL => 'badge-light-warning',
            self::STATUS_APPROVED => 'badge-light-success',
            self::STATUS_REJECTED => 'badge-light-danger',
            self::STATUS_PROCESSED => 'badge-light-primary',
            self::STATUS_PENDING_CONFIRMATION => 'badge-light-warning',
            self::STATUS_CLOSED => 'badge-light-dark',
            self::STATUS_CANCELLED => 'badge-light-danger',
        ];

        return $classes[$this->status] ?? 'badge-light-secondary';
    }

    // Status Color (for bg- classes)
    public function getStatusColorAttribute()
    {
        $colors = [
            self::STATUS_DRAFT => 'warning',
            self::STATUS_SUBMITTED => 'info',
            self::STATUS_ACKNOWLEDGED => 'primary',
            self::STATUS_PENDING_APPROVAL => 'warning',
            self::STATUS_APPROVED => 'success',
            self::STATUS_REJECTED => 'danger',
            self::STATUS_PROCESSED => 'primary',
            self::STATUS_PENDING_CONFIRMATION => 'warning',
            self::STATUS_CLOSED => 'dark',
            self::STATUS_CANCELLED => 'danger',
        ];

        return $colors[$this->status] ?? 'secondary';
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

    // Priority Color (for bg- classes)
    public function getPriorityColorAttribute()
    {
        $colors = [
            self::PRIORITY_LOW => 'info',
            self::PRIORITY_NORMAL => 'primary',
            self::PRIORITY_HIGH => 'warning',
            self::PRIORITY_URGENT => 'danger',
        ];

        return $colors[$this->priority] ?? 'secondary';
    }

    // Relationships
    public function details()
    {
        return $this->hasMany(PurchaseOrderDetail::class, 'purchase_order_id');
    }

    public function lokasi()
    {
        return $this->belongsTo(MasterDataLokasi::class, 'lokasi_id');
    }

    public function deliveryLocation()
    {
        return $this->belongsTo(MasterDataLokasi::class, 'delivery_location_id');
    }

    public function supplier()
    {
        return $this->belongsTo(MasterSupplier::class, 'supplier_id');
    }

    public function jenisBarang()
    {
        return $this->belongsTo(MasterJenisBarang::class, 'jenis_barang_id');
    }

    public function orderLists()
    {
        return $this->belongsToMany(OrderList::class, 'purchase_order_order_list', 'purchase_order_id', 'order_list_id');
    }

    public function biayaTambahan()
    {
        return $this->hasMany(PurchaseOrderBiayaTambahan::class, 'purchase_order_id');
    }

    public function deliveryOrders()
    {
        return $this->hasMany(DeliveryOrder::class, 'purchase_order_id');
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

    public function confirmer()
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    public function revisionHistory()
    {
        return $this->hasMany(PurchaseOrderRevisionHistory::class, 'purchase_order_id');
    }

    public function originalPO()
    {
        return $this->belongsTo(PurchaseOrder::class, 'original_po_id');
    }

    public function isRevision()
    {
        return $this->revisi_no > 0;
    }

    public function isOriginal()
    {
        return $this->revisi_no == 0;
    }

    public function getRevisionDisplayAttribute()
    {
        if ($this->revisi_no == 0) {
            return "Original";
        } else {
            return "Revisi ke-{$this->revisi_no}";
        }
    }

    public function canBeRevised()
    {
        // PO bisa direvisi jika sudah approved atau processed
        return in_array($this->status, [
            self::STATUS_ACKNOWLEDGED,
            self::STATUS_SUBMITTED,
            self::STATUS_APPROVED,
            self::STATUS_PROCESSED,
            self::STATUS_PENDING_CONFIRMATION,
            self::STATUS_CLOSED
        ]);
    }

    public function createRevision($revisionReason = null, $updatedDetails = [])
    {
        DB::beginTransaction();

        try {
            // Increment revision number
            $this->revisi_no = $this->revisi_no + 1;
            $this->save();

            // Save revision history for each detail that was changed
            if (!empty($updatedDetails)) {
                foreach ($updatedDetails as $detailId => $changes) {
                    $detail = $this->details()->find($detailId);
                    if ($detail) {
                        PurchaseOrderRevisionHistory::create([
                            'purchase_order_id' => $this->id,
                            'revisi_no' => $this->revisi_no,
                            'sparepart_id' => $detail->sparepart_id,
                            'nomor_part' => $detail->nomor_part,
                            'nama_part' => $detail->nama_part,
                            'nama_merek' => $detail->nama_merek,
                            'qty_requested' => $detail->qty_requested,
                            'qty_ordered_before' => $detail->qty_ordered,
                            'qty_ordered_after' => $changes['qty_ordered'] ?? $detail->qty_ordered,
                            'unit_price_before' => $detail->unit_price,
                            'unit_price_after' => $changes['unit_price'] ?? $detail->unit_price,
                            'total_price_before' => $detail->total_price,
                            'total_price_after' => ($changes['qty_ordered'] ?? $detail->qty_ordered) * ($changes['unit_price'] ?? $detail->unit_price),
                            'revision_reason' => $revisionReason,
                            'revised_by' => auth()->id(),
                            'revised_at' => now(),
                        ]);

                        // Update the detail
                        $detail->update([
                            'qty_ordered' => $changes['qty_ordered'] ?? $detail->qty_ordered,
                            'unit_price' => $changes['unit_price'] ?? $detail->unit_price,
                            'total_price' => ($changes['qty_ordered'] ?? $detail->qty_ordered) * ($changes['unit_price'] ?? $detail->unit_price),
                        ]);
                    }
                }
            } else {
                // If no specific details changed, save revision history for all details
                foreach ($this->details as $detail) {
                    PurchaseOrderRevisionHistory::create([
                        'purchase_order_id' => $this->id,
                        'revisi_no' => $this->revisi_no,
                        'sparepart_id' => $detail->sparepart_id,
                        'nomor_part' => $detail->nomor_part,
                        'nama_part' => $detail->nama_part,
                        'nama_merek' => $detail->nama_merek,
                        'qty_requested' => $detail->qty_requested,
                        'qty_ordered_before' => $detail->qty_ordered,
                        'qty_ordered_after' => $detail->qty_ordered, // No change
                        'unit_price_before' => $detail->unit_price,
                        'unit_price_after' => $detail->unit_price, // No change
                        'total_price_before' => $detail->total_price,
                        'total_price_after' => $detail->total_price, // No change
                        'revision_reason' => $revisionReason,
                        'revised_by' => auth()->id(),
                        'revised_at' => now(),
                    ]);
                }
            }

            // Recalculate PO totals
            $this->recalculateTotals();

            DB::commit();
            return $this;

        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function recalculateTotals()
    {
        $subtotal = $this->details()->sum('total_price');
        $discountAmount = ($subtotal * $this->discount_percentage) / 100;
        $subtotalAfterDiscount = $subtotal - $discountAmount;
        $ppnAmount = ($subtotalAfterDiscount * $this->ppn_percentage) / 100;
        $grandTotal = $subtotalAfterDiscount + $ppnAmount;

        $this->update([
            'calculated_subtotal' => $subtotal,
            'calculated_discount_total' => $discountAmount,
            'calculated_subtotal_after_discount' => $subtotalAfterDiscount,
            'calculated_ppn_amount' => $ppnAmount,
            'calculated_grand_total' => $grandTotal,
            'total_amount' => $grandTotal,
        ]);
    }

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'nomor_po',
                'supplier_id',
                'supplier_name',
                'tanggal_po',
                'tanggal_dibutuhkan',
                'status',
                'priority',
                'keterangan',
                'total_amount',
                'currency'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // Generate PO Number
    public static function generatePONumber()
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

        // Get last PO for current year and location (RESET PER TAHUN)
        // FIXED: Search by nomor_po pattern instead of lokasi_id to handle sync inconsistencies
        $lastPO = self::whereYear('created_at', date('Y'))
                      ->where('nomor_po', 'LIKE', '%/PO-' . $lokasiInitial . '/' . $year)
                      ->orderBy('id', 'desc')
                      ->first();

        $sequence = 1;
        if ($lastPO) {
            // Extract sequence number from existing PO number
            $parts = explode('/', $lastPO->nomor_po);
            if (count($parts) >= 1) {
                $sequence = intval($parts[0]) + 1;
            }
        }

        return sprintf('%04d/PO-%s/%s', $sequence, $lokasiInitial, $year);
    }

    // Check if PO can be submitted
    public function canBeSubmitted()
    {
        return $this->status === self::STATUS_DRAFT;
    }

    // Check if PO can be approved
    public function canBeApproved()
    {
        return in_array($this->status, [self::STATUS_SUBMITTED, self::STATUS_ACKNOWLEDGED]);
    }

    // Check if PO can be rejected
    public function canBeRejected()
    {
        return in_array($this->status, [self::STATUS_SUBMITTED, self::STATUS_ACKNOWLEDGED]);
    }

    // Check if PO can be processed
    public function canBeProcessed()
    {
        return $this->status === self::STATUS_APPROVED;
    }

    // Check if PO can be closed
    public function canBeClosed()
    {
        return in_array($this->status, [self::STATUS_PROCESSED, self::STATUS_APPROVED]);
    }

    // Check if PO can be cancelled
    public function canBeCancelled()
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_SUBMITTED, self::STATUS_PROCESSED]);
    }

    // Check if PO can be acknowledged
    public function canBeAcknowledged()
    {
        return $this->status === self::STATUS_SUBMITTED;
    }

    // Calculate total amount
    public function calculateTotalAmount()
    {
        // Use the calculated grand total instead of just subtotal
        $grandTotal = $this->calculated_grand_total ?? 0;
        $this->update(['total_amount' => $grandTotal]);
        return $grandTotal;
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

    public function scopePendingApproval($query)
    {
        return $query->where('status', self::STATUS_SUBMITTED);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopeRejected($query)
    {
        return $query->where('status', self::STATUS_REJECTED);
    }

    public function scopeProcessed($query)
    {
        return $query->where('status', self::STATUS_PROCESSED);
    }

    public function scopeClosed($query)
    {
        return $query->where('status', self::STATUS_CLOSED);
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', self::STATUS_CANCELLED);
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

    // Additional helper methods
    public function isOverdue()
    {
        return $this->tanggal_dibutuhkan < now()->toDateString() &&
               !in_array($this->status, [self::STATUS_CLOSED, self::STATUS_CANCELLED]);
    }

    public function getDaysUntilDue()
    {
        $dueDate = Carbon::parse($this->tanggal_dibutuhkan);
        $today = Carbon::today();
        return $dueDate->diffInDays($today, false);
    }

    public function getProgressPercentage()
    {
        $statusOrder = [
            self::STATUS_DRAFT => 0,
            self::STATUS_SUBMITTED => 20,
            self::STATUS_ACKNOWLEDGED => 40,
            self::STATUS_APPROVED => 60,
            self::STATUS_PROCESSED => 80,
            self::STATUS_CLOSED => 100,
        ];

        return $statusOrder[$this->status] ?? 0;
    }

    public function canCreateDeliveryOrder()
    {
        return $this->status === self::STATUS_APPROVED &&
               $this->deliveryOrders()->where('status', '!=', 'cancelled')->count() === 0;
    }

    public function hasActiveDeliveryOrders()
    {
        return $this->deliveryOrders()
            ->whereIn('status', ['draft', 'submitted', 'acknowledged', 'approved', 'in_transit'])
            ->exists();
    }

    public function getTotalDeliveredQuantity()
    {
        return $this->deliveryOrders()
            ->whereIn('status', ['delivered', 'received'])
            ->with('details')
            ->get()
            ->sum(function($do) {
                return $do->details->sum('qty_delivered');
            });
    }

    /**
     * Get total quantity received via Goods Receipt (direct from supplier)
     */
    public function getTotalReceivedQuantity()
    {
        return $this->goodsReceipts()
            ->whereIn('status', [GoodsReceipt::STATUS_SUBMITTED, GoodsReceipt::STATUS_ACKNOWLEDGED, GoodsReceipt::STATUS_APPROVED, GoodsReceipt::STATUS_RECEIVED])
            ->with('details')
            ->get()
            ->sum(function($gr) {
                return $gr->details->sum('qty_received');
            });
    }

    /**
     * Get total quantity received at sites (not at HO)
     * This represents final consumption - can't be delivered further
     */
    public function getTotalReceivedQuantityAtSites()
    {
        return $this->goodsReceipts()
            ->whereIn('status', [GoodsReceipt::STATUS_SUBMITTED, GoodsReceipt::STATUS_ACKNOWLEDGED, GoodsReceipt::STATUS_APPROVED, GoodsReceipt::STATUS_RECEIVED])
            ->whereHas('lokasi', function($query) {
                // Only count GR received at sites (not at HO)
                // Assuming HO has id 18, adjust if different
                $query->where('id', '!=', 18);
            })
            ->with('details')
            ->get()
            ->sum(function($gr) {
                return $gr->details->sum('qty_received');
            });
    }

    public function getRemainingQuantity()
    {
        $orderedQty = $this->details->sum('qty_ordered');
        $deliveredQty = $this->getTotalDeliveredQuantity();
        $receivedQtyAtSites = $this->getTotalReceivedQuantityAtSites();

        // Calculate remaining quantity considering:
        // 1. Delivered via DO (to sites)
        // 2. Received at sites (final destination)
        // 3. GR at HO doesn't count as "consumed" - can still be delivered to sites
        $totalConsumedQty = max($deliveredQty, $receivedQtyAtSites);
        return max(0, $orderedQty - $totalConsumedQty);
    }

    public function getCompletionPercentage()
    {
        $orderedQty = $this->details->sum('qty_ordered');
        if ($orderedQty == 0) return 0;

        $deliveredQty = $this->getTotalDeliveredQuantity();
        return min(100, round(($deliveredQty / $orderedQty) * 100, 2));
    }

    // Notification methods
    public function shouldNotifyApprover()
    {
        return $this->status === self::STATUS_SUBMITTED &&
               $this->priority === self::PRIORITY_URGENT;
    }

    public function shouldNotifyCreator()
    {
        return in_array($this->status, [self::STATUS_APPROVED, self::STATUS_REJECTED]) &&
               $this->created_by !== auth()->id();
    }

    // Financial calculations
    public function getTotalWithTax()
    {
        return $this->calculated_grand_total;
    }

    public function getOutstandingAmount()
    {
        $totalInvoiced = $this->purchaseInvoices()
            ->where('status', '!=', 'cancelled')
            ->sum('total_amount');

        return max(0, $this->calculated_grand_total - $totalInvoiced);
    }

    // Relationship for Purchase Invoices
    public function purchaseInvoices()
    {
        return $this->hasMany(PurchaseInvoice::class, 'purchase_order_id');
    }

    public function goodsReceipts()
    {
        return $this->hasMany(GoodsReceipt::class, 'purchase_order_id');
    }

    /**
     * Check if PO has received Goods Receipt
     */
    public function hasReceivedGoodsReceipt()
    {
        return $this->goodsReceipts()
            ->whereIn('status', [
                GoodsReceipt::STATUS_SUBMITTED,
                GoodsReceipt::STATUS_ACKNOWLEDGED,
                GoodsReceipt::STATUS_APPROVED,
                GoodsReceipt::STATUS_RECEIVED
            ])
            ->exists();
    }

    /**
     * Check if PO items are in any Delivery Order
     */
    public function hasItemsInDeliveryOrder()
    {
        return $this->deliveryOrders()
            ->whereIn('status', ['draft', 'submitted', 'acknowledged', 'approved', 'in_transit', 'delivered', 'received'])
            ->exists();
    }

    /**
     * Check if PO has related Goods Receipt that prevents revision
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

    /**
     * Check if PO items are in any Goods Receipt
     */
    public function hasItemsInGoodsReceipt()
    {
        return $this->goodsReceipts()
            ->whereIn('status', ['draft', 'submitted', 'acknowledged', 'approved', 'received'])
            ->exists();
    }

    /**
     * Check if PO can be fully edited (no items in DO or GR)
     */
    public function canBeFullyEdited()
    {
        return !$this->hasItemsInDeliveryOrder() && !$this->hasItemsInGoodsReceipt();
    }

    /**
     * Check if PO can be used for DO creation
     */
    public function canBeUsedForDO()
    {
        // Check if PO status allows DO creation
        if (!in_array($this->status, [self::STATUS_APPROVED, self::STATUS_PROCESSED, self::STATUS_CLOSED])) {
            \Illuminate\Support\Facades\Log::info('PO canBeUsedForDO: Status check failed', [
                'po_id' => $this->id,
                'nomor_po' => $this->nomor_po,
                'status' => $this->status
            ]);
            return false;
        }

        // Check if PO has received Goods Receipt
        if (!$this->hasReceivedGoodsReceipt()) {
            \Illuminate\Support\Facades\Log::info('PO canBeUsedForDO: No GR found', [
                'po_id' => $this->id,
                'nomor_po' => $this->nomor_po,
                'gr_count' => $this->goodsReceipts()->count(),
                'gr_statuses' => $this->goodsReceipts()->pluck('status')->toArray()
            ]);
            return false;
        }

        // Check if there are remaining quantities to deliver
        // Use details-level check instead of PO-level check
        $hasRemainingQty = $this->details->filter(function($detail) {
            return $detail->getRemainingQuantity() > 0;
        })->count() > 0;
        
        if (!$hasRemainingQty) {
            \Illuminate\Support\Facades\Log::info('PO canBeUsedForDO: No remaining quantity', [
                'po_id' => $this->id,
                'nomor_po' => $this->nomor_po,
                'po_remaining_qty' => $this->getRemainingQuantity(),
                'details_count' => $this->details->count(),
                'details_remaining' => $this->details->map(function($d) {
                    return [
                        'id' => $d->id,
                        'nomor_part' => $d->nomor_part,
                        'qty_ordered' => $d->qty_ordered,
                        'remaining_qty' => $d->getRemainingQuantity()
                    ];
                })->toArray()
            ]);
            return false;
        }

        // Check if there are no active (in-progress) DOs
        if ($this->hasActiveDeliveryOrders()) {
            \Illuminate\Support\Facades\Log::info('PO canBeUsedForDO: Has active DO', [
                'po_id' => $this->id,
                'nomor_po' => $this->nomor_po,
                'active_do_count' => $this->deliveryOrders()
                    ->whereIn('status', ['draft', 'submitted', 'acknowledged', 'approved', 'in_transit'])
                    ->count()
            ]);
            return false;
        }

        \Illuminate\Support\Facades\Log::info('PO canBeUsedForDO: All checks passed', [
            'po_id' => $this->id,
            'nomor_po' => $this->nomor_po
        ]);

        return true;
    }

    /**
     * Check if PO can be invoiced (has remaining quantities)
     */
    public function canBeInvoiced()
    {
        return $this->details->some(function($detail) {
            return $detail->canBeInvoiced();
        });
    }

    /**
     * Check if PO is fully invoiced
     */
    public function isFullyInvoiced()
    {
        return $this->details->every(function($detail) {
            return $detail->isFullyInvoiced();
        });
    }

    /**
     * Check if PO is partially invoiced
     */
    public function isPartiallyInvoiced()
    {
        return $this->details->some(function($detail) {
            return $detail->isPartiallyInvoiced();
        });
    }

    /**
     * Get total remaining quantity that can be invoiced
     */
    public function getTotalRemainingQuantity()
    {
        return $this->details->sum(function($detail) {
            return $detail->remaining_quantity;
        });
    }

    /**
     * Get total invoiced quantity
     */
    public function getTotalInvoicedQuantity()
    {
        return $this->details->sum(function($detail) {
            return $detail->invoiced_quantity;
        });
    }
}
