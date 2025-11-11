<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Traits\HasSync;

class OrderListDetail extends Model
{
    use HasFactory, SoftDeletes, LogsActivity, HasSync;

    protected $table = 'order_list_detail';

    protected $fillable = [
        'order_list_id',
        'sparepart_id',
        'nomor_part',
        'nama_part',
        'nama_merek',
        'satuan_id',
        'jumlah_permintaan',
        'qty_po',
        'keterangan',
        'is_non_inventory',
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
        'jumlah_permintaan' => 'integer',
        'qty_po' => 'integer',
        'is_non_inventory' => 'boolean',
    ];

    // Relationships
    public function orderList()
    {
        return $this->belongsTo(OrderList::class, 'order_list_id');
    }

    public function sparepart()
    {
        return $this->belongsTo(Sparepart::class, 'sparepart_id');
    }

    public function satuan()
    {
        return $this->belongsTo(MasterSatuan::class, 'satuan_id');
    }

    public function poItems()
    {
        return $this->hasMany(OrderListPo::class, 'order_list_detail_id');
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
                'order_list_id',
                'sparepart_id',
                'nomor_part',
                'nama_part',
                'nama_merek',
                'satuan_id',
                'jumlah_permintaan',
                'qty_po',
                'keterangan'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // Boot method to auto-fill sparepart data
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($detail) {
            if ($detail->sparepart_id) {
                $sparepart = Sparepart::find($detail->sparepart_id);
                if ($sparepart) {
                    $detail->nomor_part = $sparepart->nomor_part;
                    $detail->nama_part = $sparepart->nama_part;

                    // Set default brand name to '-'
                    $detail->nama_merek = '-';
                }
            }
        });

        static::updating(function ($detail) {
            if ($detail->isDirty('sparepart_id')) {
                $sparepart = Sparepart::find($detail->sparepart_id);
                if ($sparepart) {
                    $detail->nomor_part = $sparepart->nomor_part;
                    $detail->nama_part = $sparepart->nama_part;

                    // Set default brand name to '-'
                    $detail->nama_merek = '-';
                }
            }
        });
    }

    // Get remaining quantity (jumlah_permintaan - qty_po)
    public function getRemainingQtyAttribute()
    {
        $remaining = $this->jumlah_permintaan - $this->qty_po;
        return max(0, $remaining); // Return 0 if negative
    }

    // Get remaining quantity for DO (jumlah_permintaan - total qty yang sudah di-DO)
    public function getRemainingQtyForDO()
    {
        $qtyRequested = $this->jumlah_permintaan;
        
        // Get total qty yang sudah di-deliver via DO dari OL ini
        $totalDeliveredQty = \App\Models\DeliveryOrderDetail::where('order_list_detail_id', $this->id)
            ->whereHas('deliveryOrder', function($query) {
                // Only count DO yang tidak cancelled
                $query->where('status', '!=', \App\Models\DeliveryOrder::STATUS_CANCELLED);
            })
            ->sum('qty_ordered');
        
        $remaining = $qtyRequested - $totalDeliveredQty;
        return max(0, $remaining); // Return 0 if negative
    }

    // Check if item is fully processed
    public function isFullyProcessed()
    {
        return $this->qty_po >= $this->jumlah_permintaan;
    }

    // Check if item is partially processed
    public function isPartiallyProcessed()
    {
        return $this->qty_po > 0 && $this->qty_po < $this->jumlah_permintaan;
    }

    // Check if item is non-inventory
    public function isNonInventory()
    {
        return $this->is_non_inventory;
    }

    // Get display nomor part (from sparepart or manual)
    public function getDisplayNomorPartAttribute()
    {
        return $this->is_non_inventory ? $this->manual_nomor_part : $this->nomor_part;
    }

    // Get display nama part (from sparepart or manual)
    public function getDisplayNamaPartAttribute()
    {
        return $this->is_non_inventory ? $this->manual_nama_part : $this->nama_part;
    }

    // Get display nama merek (from sparepart or manual)
    public function getDisplayNamaMerekAttribute()
    {
        return $this->is_non_inventory ? $this->manual_nama_merek : $this->nama_merek;
    }

    // Get processing status for this detail
    public function getProcessingStatus()
    {
        $qtyRequested = $this->jumlah_permintaan;
        $qtyPo = $this->qty_po ?? 0;
        $remainingQty = $this->remaining_qty ?? 0;

        // Check if there are any active (non-cancelled, non-rejected) POs for this detail
        $hasActivePO = false;
        $hasProcessedPO = false;
        $hasSubmittedPO = false;
        $activeQtyPo = 0;

        // Get all PO items related to this detail from order_list_po table
        $poItems = DB::table('order_list_po')
            ->where('order_list_detail_id', $this->id)
            ->get();

        foreach ($poItems as $poItem) {
            // Get the PO to check its status
            $po = \App\Models\PurchaseOrder::where('nomor_po', $poItem->nomor_po)->first();

            if ($po && !in_array($po->status, ['cancelled', 'rejected'])) {
                $hasActivePO = true;
                $activeQtyPo += $poItem->qty_po ?? 0;

                // Check specific PO status
                if ($po->status === \App\Models\PurchaseOrder::STATUS_PROCESSED) {
                    $hasProcessedPO = true;
                } elseif ($po->status === \App\Models\PurchaseOrder::STATUS_SUBMITTED) {
                    $hasSubmittedPO = true;
                }
            }
        }

        // If there are Submitted POs but no Processed POs, show as "Not Processed"
        if ($hasSubmittedPO && !$hasProcessedPO && $activeQtyPo > 0) {
            return [
                'status' => 'Not Processed',
                'badge_class' => 'bg-secondary',
                'title' => 'PO masih dalam status Submitted, item belum diproses'
            ];
        }

        // If there are active POs and at least one is Processed, use the active quantity
        if ($hasActivePO && $activeQtyPo > 0 && $hasProcessedPO) {
            $activeRemainingQty = $qtyRequested - $activeQtyPo;

            if ($activeQtyPo >= $qtyRequested && $activeRemainingQty <= 0) {
                // Fully processed - all requested quantity has been ordered via active PO
                return [
                    'status' => 'Fully Processed',
                    'badge_class' => 'bg-success',
                    'title' => "Item sudah diproses sepenuhnya via PO (Qty: {$activeQtyPo}/{$qtyRequested})"
                ];
            } elseif ($activeQtyPo > 0 && $activeRemainingQty > 0) {
                // Partially processed - some quantity has been ordered via active PO
                return [
                    'status' => 'Partially Processed',
                    'badge_class' => 'bg-warning',
                    'title' => "Item sudah diproses sebagian via PO (Qty: {$activeQtyPo}/{$qtyRequested}, Sisa: {$activeRemainingQty})"
                ];
            }
        }

        // Not processed - no active PO has been created for this item
        return [
            'status' => 'Not Processed',
            'badge_class' => 'bg-secondary',
            'title' => 'Item belum diproses via PO atau PO sudah di-cancel/reject'
        ];
    }
}
