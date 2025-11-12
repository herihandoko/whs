<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Traits\HasSync;

class PurchaseOrderDetail extends Model
{
    use HasFactory, SoftDeletes, LogsActivity, HasSync;

    protected $table = 'purchase_order_details';

    protected $fillable = [
        'purchase_order_id',
        'sparepart_id',
        'nomor_part',
        'nama_part',
        'nama_merek',
        'kode_merek',
        'nama_satuan',
        'kode_satuan',
        'qty_requested',
        'qty_ordered',
        'unit_price',
        'ppn_percentage',
        'pph23_percentage',
        'ppn_amount',
        'pph23_amount',
        'total_price',
        'keterangan',
        'is_non_inventory',
        'is_revision',
        'manual_nomor_part',
        'manual_nama_part',
        'manual_nama_merek',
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
        'qty_requested' => 'integer',
        'qty_ordered' => 'integer',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
        'is_non_inventory' => 'boolean',
        'is_revision' => 'boolean',
    ];

    // Relationships
    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'purchase_order_id');
    }

    public function sparepart()
    {
        return $this->belongsTo(Sparepart::class, 'sparepart_id');
    }

    public function satuan()
    {
        return $this->belongsTo(MasterSatuan::class, 'satuan_id');
    }

    /**
     * Get kode satuan from nama_satuan
     */
    public function getKodeSatuanAttribute()
    {
        if (!$this->nama_satuan) {
            return '-';
        }

        // Use cache to avoid repeated database queries
        $cacheKey = 'satuan_kode_' . md5($this->nama_satuan);

        return cache()->remember($cacheKey, 3600, function () {
            $satuan = \App\Models\MasterSatuan::where('nama_satuan', $this->nama_satuan)->first();
            return $satuan ? $satuan->kode_satuan : $this->nama_satuan;
        });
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

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'purchase_order_id',
                'sparepart_id',
                'nomor_part',
                'nama_part',
                'nama_merek',
                'kode_merek',
                'nama_satuan',
                'kode_satuan',
                'qty_requested',
                'qty_ordered',
                'unit_price',
                'total_price',
                'keterangan'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // Check if this is a non-inventory item
    public function isNonInventory()
    {
        return $this->is_non_inventory;
    }

    // Check if this detail is from a revision
    public function isRevision()
    {
        return $this->is_revision;
    }

    // Check if this detail can be edited (only qty_ordered and unit_price for revisions)
    public function canBeEdited()
    {
        return $this->purchaseOrder->status === 'draft';
    }

    // Check if specific field can be edited
    public function canEditField($field)
    {
        if (!$this->canBeEdited()) {
            return false;
        }

        // For revision details, only qty_ordered and unit_price can be edited
        if ($this->isRevision()) {
            return in_array($field, ['qty_ordered', 'unit_price']);
        }

        // For normal details, all fields can be edited in draft status
        return true;
    }

    // Get display nomor part (from sparepart or manual)
    public function getDisplayNomorPartAttribute()
    {
        if ($this->is_non_inventory) {
            return $this->manual_nomor_part;
        }
        return $this->nomor_part;
    }

    // Get display nama part (from sparepart or manual)
    public function getDisplayNamaPartAttribute()
    {
        if ($this->is_non_inventory) {
            return $this->manual_nama_part;
        }
        return $this->nama_part;
    }

    // Get display nama merek (from sparepart or manual)
    public function getDisplayNamaMerekAttribute()
    {
        if ($this->is_non_inventory) {
            return $this->manual_nama_merek;
        }
        return $this->nama_merek;
    }

    // Calculate total price
    public function calculateTotalPrice()
    {
        $this->total_price = $this->qty_ordered * $this->unit_price;
        $this->save();
        return $this->total_price;
    }

    // Relationship with Purchase Invoice Details
    public function purchaseInvoiceDetails()
    {
        return $this->hasMany(PurchaseInvoiceDetail::class, 'purchase_order_detail_id');
    }

    // Relationship with Delivery Order Details
    public function deliveryOrderDetails()
    {
        return $this->hasMany(\App\Models\DeliveryOrderDetail::class, 'purchase_order_detail_id');
    }

    // Get total quantity that has been invoiced
    public function getInvoicedQuantityAttribute()
    {
        return $this->purchaseInvoiceDetails()
            ->whereHas('purchaseInvoice', function($query) {
                $query->whereNotIn('status', ['draft', 'cancelled']);
            })
            ->sum('qty_invoiced');
    }

    // Get remaining quantity that can be invoiced
    public function getRemainingQuantityAttribute()
    {
        return max(0, $this->qty_ordered - $this->invoiced_quantity);
    }

    // Get remaining quantity that can be delivered
    public function getRemainingQuantity()
    {
        // Calculate total quantity that has been ordered through DOs
        // Use qty_ordered from DO details, not qty_delivered
        // Only count DO details that are not soft deleted and belong to DOs with valid statuses
        $orderedQty = $this->deliveryOrderDetails()
            ->whereHas('deliveryOrder', function($query) {
                // Include all DO statuses except draft, cancelled, and in-progress ones
                $query->whereNotIn('status', ['draft', 'cancelled', 'submitted', 'acknowledged', 'approved', 'in_transit']);
            })
            ->sum('qty_ordered');

        $remainingQty = max(0, $this->qty_ordered - $orderedQty);

        // Debug logging
        \Illuminate\Support\Facades\Log::info('PurchaseOrderDetail getRemainingQuantity', [
            'detail_id' => $this->id,
            'nomor_part' => $this->nomor_part,
            'qty_ordered' => $this->qty_ordered,
            'ordered_qty_from_do' => $orderedQty,
            'remaining_qty' => $remainingQty,
            'do_details_count' => $this->deliveryOrderDetails()->count(),
            'do_details_with_valid_status' => $this->deliveryOrderDetails()
                ->whereHas('deliveryOrder', function($query) {
                    $query->whereNotIn('status', ['draft', 'cancelled', 'submitted', 'acknowledged', 'approved', 'in_transit']);
                })
                ->count()
        ]);

        return $remainingQty;
    }

    // Check if this detail is fully invoiced
    public function isFullyInvoiced()
    {
        return $this->remaining_quantity <= 0;
    }

    // Check if this detail is partially invoiced
    public function isPartiallyInvoiced()
    {
        return $this->invoiced_quantity > 0 && $this->invoiced_quantity < $this->qty_ordered;
    }

    // Check if this detail can be invoiced
    public function canBeInvoiced()
    {
        return $this->remaining_quantity > 0;
    }

    // Boot method to auto-calculate total price
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($detail) {
            if ($detail->qty_ordered && $detail->unit_price) {
                $detail->total_price = $detail->qty_ordered * $detail->unit_price;
            }
        });

        static::saved(function ($detail) {
            // Update PO total amount
            if ($detail->purchaseOrder) {
                $detail->purchaseOrder->calculateTotalAmount();
            }
        });
    }
}
