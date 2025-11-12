<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Permission\Traits\HasRoles;
use Carbon\Carbon;
use App\Models\MasterDataLokasi;
use App\Models\OrderListRevisionHistory;
use App\Traits\HasSync;
use Illuminate\Support\Facades\DB;

class OrderList extends Model
{
    use HasFactory, SoftDeletes, LogsActivity, HasSync;

    protected $table = 'order_list';

    protected $fillable = [
        'nomor_ol',
        'unit_code',
        'unit_name',
        'serial_number',
        'category',
        'jenis_barang',
        'status',
        'tanggal_ol',
        'masa_aktif',
        'keterangan',
        'cancelled_reason',
        'revision_reason',
        'revision_number',
        'original_ol_id',
        'revised_by',
        'revised_at',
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
        'tanggal_ol' => 'date',
        'masa_aktif' => 'date',
        'revised_at' => 'datetime',
    ];

    // Status Constants
    const STATUS_DRAFT = 'draft';
    const STATUS_SUBMITTED = 'submitted';
    const STATUS_REVISION = 'revision';
    const STATUS_PROCESSED_TO_PO = 'processed_to_po';
    const STATUS_PROCESSED_TO_DO = 'processed_to_do';
    const STATUS_OUTSTANDING_PO = 'outstanding_po';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CLOSED = 'closed';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_EXPIRED = 'expired';

    // Category Constants
    const CATEGORY_URGENT = 'urgent';
    const CATEGORY_NORMAL = 'normal';

    // Status Labels
    public static function getStatusLabels()
    {
        return [
            self::STATUS_DRAFT => 'Draft',
            self::STATUS_SUBMITTED => 'Submitted',
            self::STATUS_REVISION => 'Revision',
            self::STATUS_PROCESSED_TO_PO => 'Processed to PO',
            self::STATUS_PROCESSED_TO_DO => 'Processed to DO',
            self::STATUS_OUTSTANDING_PO => 'Outstanding PO',
            self::STATUS_COMPLETED => 'Completed',
            self::STATUS_CLOSED => 'Closed',
            self::STATUS_CANCELLED => 'Cancelled',
            self::STATUS_EXPIRED => 'Expired',
        ];
    }

    // Category Labels
    public static function getCategoryLabels()
    {
        return [
            self::CATEGORY_URGENT => 'Urgent',
            self::CATEGORY_NORMAL => 'Normal',
        ];
    }

    // Get Status Label
    public function getStatusLabelAttribute()
    {
        return self::getStatusLabels()[$this->status] ?? $this->status;
    }

    // Get Category Label
    public function getCategoryLabelAttribute()
    {
        return self::getCategoryLabels()[$this->category] ?? $this->category;
    }

    // Status Badge Classes
    public function getStatusBadgeClassAttribute()
    {
        $classes = [
            self::STATUS_DRAFT => 'badge-light-secondary',
            self::STATUS_SUBMITTED => 'badge-light-info',
            self::STATUS_REVISION => 'badge-light-warning',
            self::STATUS_PROCESSED_TO_PO => 'badge-light-success',
            self::STATUS_PROCESSED_TO_DO => 'badge-light-success',
            self::STATUS_OUTSTANDING_PO => 'badge-light-warning',
            self::STATUS_COMPLETED => 'badge-light-primary',
            self::STATUS_CLOSED => 'badge-light-primary',
            self::STATUS_CANCELLED => 'badge-light-danger',
            self::STATUS_EXPIRED => 'badge-light-danger',
        ];

        return $classes[$this->status] ?? 'badge-light-secondary';
    }

    // Category Badge Classes
    public function getCategoryBadgeClassAttribute()
    {
        $classes = [
            self::CATEGORY_URGENT => 'badge-light-danger',
            self::CATEGORY_NORMAL => 'badge-light-info',
        ];

        return $classes[$this->category] ?? 'badge-light-secondary';
    }

    // Relationships
    public function details()
    {
        return $this->hasMany(OrderListDetail::class, 'order_list_id');
    }

    public function lokasi()
    {
        return $this->belongsTo(MasterDataLokasi::class, 'lokasi_id');
    }

    public function unit()
    {
        return $this->belongsTo(MasterUnit::class, 'unit_code', 'kode_unit');
    }

    public function workOrders()
    {
        return $this->belongsToMany(PermohonanBarang::class, 'order_list_work_order', 'order_list_id', 'permohonan_barang_id');
    }

    public function poItems()
    {
        return $this->hasMany(OrderListPo::class, 'order_list_id');
    }

    public function activePoItems()
    {
        return $this->hasMany(OrderListPo::class, 'order_list_id')
            ->whereHas('purchaseOrder', function($query) {
                $query->whereNotIn('status', ['cancelled', 'rejected']);
            });
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function attender()
    {
        return $this->belongsTo(User::class, 'created_by')->select('id', 'name')->where('is_attn', 1);
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deleter()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function revisionHistory()
    {
        return $this->hasMany(OrderListRevisionHistory::class, 'order_list_id');
    }

    public function originalOL()
    {
        return $this->belongsTo(OrderList::class, 'original_ol_id');
    }

    public function reviser()
    {
        return $this->belongsTo(User::class, 'revised_by');
    }

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'nomor_ol',
                'unit_code',
                'unit_name',
                'serial_number',
                'category',
                'status',
                'tanggal_ol',
                'masa_aktif',
                'keterangan',
                'cancelled_reason',
                'requested_by',
                'acknowledged_by'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // Generate OL Number
    public static function generateOLNumber()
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

        // Get last OL for current year and location
        $lastOL = self::whereYear('created_at', date('Y'))
                      ->where('lokasi_id', $currentUser ? $currentUser->id_lokasi : null)
                      ->orderBy('id', 'desc')
                      ->first();

        $sequence = 1;
        if ($lastOL) {
            // Extract sequence number from existing OL number
            $parts = explode('/', $lastOL->nomor_ol);
            if (count($parts) >= 1) {
                $sequence = intval($parts[0]) + 1;
            }
        }

        return sprintf('%04d/OL-%s/%s', $sequence, $lokasiInitial, $year);
    }

    // Check if OL is expired
    public function isExpired()
    {
        return $this->masa_aktif && $this->masa_aktif->isPast();
    }

    // Check if OL can be cancelled
    public function canBeCancelled()
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_SUBMITTED, self::STATUS_PROCESSED_TO_PO, self::STATUS_OUTSTANDING_PO]);
    }

    // Check if OL can be revised
    public function canBeRevised()
    {
        return in_array($this->status, [
            self::STATUS_DRAFT,
            self::STATUS_SUBMITTED,
            self::STATUS_REVISION
        ]);
    }

    // Check if OL has related PO or DO that prevents revision
    public function hasRelatedPOOrDO()
    {
        $hasPO = $this->purchaseOrders()->exists() || $this->poItems()->exists();
        $hasDO = $this->deliveryOrders()->exists();

        return [
            'has_po' => $hasPO,
            'has_do' => $hasDO,
            'has_any' => $hasPO || $hasDO,
            'po_numbers' => $hasPO ? $this->getRelatedPONumbers() : [],
            'do_numbers' => $hasDO ? $this->getRelatedDONumbers() : []
        ];
    }

    // Get related PO numbers
    public function getRelatedPONumbers()
    {
        $poNumbers = [];

        // Get PO numbers from purchaseOrders relationship
        $purchaseOrders = $this->purchaseOrders()->pluck('nomor_po')->toArray();
        $poNumbers = array_merge($poNumbers, $purchaseOrders);

        // Get PO numbers from poItems relationship
        $poItems = $this->poItems()->pluck('nomor_po')->unique()->toArray();
        $poNumbers = array_merge($poNumbers, $poItems);

        return array_unique(array_filter($poNumbers));
    }

    // Get related DO numbers
    public function getRelatedDONumbers()
    {
        return $this->deliveryOrders()->pluck('nomor_do')->unique()->toArray();
    }

    // Check if OL can be submitted
    public function canBeSubmitted()
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_REVISION]);
    }

    // Submit OL to HO
    public function submit()
    {
        if ($this->canBeSubmitted()) {
            $this->update(['status' => self::STATUS_SUBMITTED]);
            return true;
        }
        return false;
    }

    // Request revision for OL
    public function requestRevision($revisionReason = null)
    {
        if ($this->canBeRevised()) {
            $updateData = ['status' => self::STATUS_REVISION];
            if ($revisionReason) {
                $updateData['revision_reason'] = $revisionReason;
            }
            $this->update($updateData);
            return true;
        }
        return false;
    }

    // Check if OL can be closed
    public function canBeClosed()
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_SUBMITTED, self::STATUS_REVISION, self::STATUS_PROCESSED_TO_PO, self::STATUS_OUTSTANDING_PO]);
    }

    // Auto close expired OLs
    public static function closeExpiredOLs()
    {
        $expiredOLs = self::where('masa_aktif', '<', now())
                         ->whereIn('status', [self::STATUS_DRAFT, self::STATUS_SUBMITTED])
                         ->get();

        foreach ($expiredOLs as $ol) {
            $ol->update([
                'status' => self::STATUS_EXPIRED,
                'cancelled_reason' => 'Order List expired automatically based on masa_aktif'
            ]);
        }

        return $expiredOLs->count();
    }

    // Scope for filtering by location
    public function scopeByLokasi($query)
    {
        $user = auth()->user();
        if ($user && $user->id_lokasi) {
            $query->where('lokasi_id', $user->id_lokasi);
        }
        return $query;
    }

    /**
     * Check if Order List can be used for DO creation
     */
    public function canBeUsedForDO()
    {
        // Debug logging untuk setiap kondisi
        $statusCheck = $this->status === self::STATUS_SUBMITTED;
        $expiredCheck = !$this->isExpired();
        $cancelledCheck = $this->status !== self::STATUS_CANCELLED;
        $poRelationshipCheck = !$this->hasPurchaseOrderRelationship();
        
        // Check if there's remaining qty for DO (allow multiple DOs)
        $hasRemainingQty = $this->details->some(function($detail) {
            return $detail->getRemainingQtyForDO() > 0;
        });

        \Illuminate\Support\Facades\Log::info('OrderList canBeUsedForDO check', [
            'ol_id' => $this->id,
            'nomor_ol' => $this->nomor_ol,
            'status' => $this->status,
            'status_check' => $statusCheck,
            'expired' => $this->isExpired(),
            'expired_check' => $expiredCheck,
            'cancelled_check' => $cancelledCheck,
            'po_relationship_check' => $poRelationshipCheck,
            'has_remaining_qty' => $hasRemainingQty,
            'final_result' => $statusCheck && $expiredCheck && $cancelledCheck && $poRelationshipCheck && $hasRemainingQty
        ]);

        // Check basic conditions
        if (!$statusCheck) {
            return false;
        }

        if (!$expiredCheck) {
            return false;
        }

        if (!$cancelledCheck) {
            return false;
        }

        // Check if OL has relationship with PO - if yes, it should not be used for DO
        if (!$poRelationshipCheck) {
            return false;
        }

        // Check if there's remaining qty for DO (allow multiple DOs as long as there's remaining qty)
        if (!$hasRemainingQty) {
            return false;
        }

        return true;
    }

    /**
     * Check if Order List has relationship with Purchase Order
     */
    public function hasPurchaseOrderRelationship()
    {
        return $this->purchaseOrders()->exists();
    }

    /**
     * Check if Order List can be used for PO creation
     */
    public function canBeUsedForPO()
    {
        // Check if OL is not expired
        if ($this->isExpired()) {
            return false;
        }

        // Check if OL has valid status
        if (!in_array($this->status, [
            // self::STATUS_DRAFT,
            self::STATUS_SUBMITTED,
            self::STATUS_PROCESSED_TO_PO,
            self::STATUS_OUTSTANDING_PO
        ])) {
            return false;
        }

        // Check if OL has remaining quantity
        return $this->details->some(function($detail) {
            return $detail->getRemainingQtyAttribute() > 0;
        });
    }

    /**
     * Get Processing Status based on PO status and quantity
     * This method considers both quantity processed and PO status
     */
    public function getProcessingStatus()
    {
        // First check if OL is expired based on masa_aktif
        if ($this->isExpired()) {
            return [
                'status' => 'Expired',
                'badge_class' => 'bg-danger',
                'title' => 'Order List sudah expired berdasarkan masa aktif'
            ];
        }

        // Check if this OL has been processed via DO workflow
        $hasDO = $this->deliveryOrders()->exists();
        $hasGR = false;
        if ($hasDO) {
            $do = $this->deliveryOrders()->first();
            $hasGR = \App\Models\GoodsReceipt::where('delivery_order_id', $do->id)->exists();

            // Debug logging
            \Illuminate\Support\Facades\Log::info('OrderList getProcessingStatus - DO workflow check', [
                'ol_id' => $this->id,
                'ol_nomor' => $this->nomor_ol,
                'hasDO' => $hasDO,
                'do_id' => $do ? $do->id : null,
                'do_nomor' => $do ? $do->nomor_do : null,
                'hasGR' => $hasGR,
                'gr_count' => $do ? \App\Models\GoodsReceipt::where('delivery_order_id', $do->id)->count() : 0
            ]);
        }

        // For DO workflow, use status-based logic
        if ($hasDO) {
            if ($hasGR) {
                // Check if GR is completed (same location as OL receiving location)
                $do = $this->deliveryOrders()->first();
                $gr = \App\Models\GoodsReceipt::where('delivery_order_id', $do->id)->first();

                if ($gr && $gr->receiving_lokasi_id == $this->lokasi_id) {
                    // Check if all quantities are received
                    $allItemsReceived = true;
                    $totalRequested = 0;
                    $totalReceived = 0;

                    foreach ($this->details as $detail) {
                        $totalRequested += $detail->jumlah_permintaan;
                        $receivedQty = $gr->details->where('sparepart_id', $detail->sparepart_id)->sum('qty_received');
                        $totalReceived += $receivedQty;

                        if ($receivedQty < $detail->jumlah_permintaan) {
                            $allItemsReceived = false;
                        }
                    }

                    if ($allItemsReceived && $totalReceived >= $totalRequested) {
                        // All items fully received - Order List is completed
                        return [
                            'status' => 'Completed',
                            'badge_class' => 'bg-primary',
                            'title' => "Order List sudah selesai - semua barang sudah diterima (Qty: {$totalReceived}/{$totalRequested})"
                        ];
                    } else {
                        // Partially received
                        return [
                            'status' => 'Partially Received',
                            'badge_class' => 'bg-warning',
                            'title' => "Order List sudah diproses - barang sebagian diterima (Qty: {$totalReceived}/{$totalRequested})"
                        ];
                    }
                } else {
                    // GR exists but different location or cross-location
                    return [
                        'status' => 'Processed',
                        'badge_class' => 'bg-success',
                        'title' => 'Order List sudah diproses menjadi DO dan GR'
                    ];
                }
            } else {
                return [
                    'status' => 'Processed to DO',
                    'badge_class' => 'bg-info',
                    'title' => 'Order List sudah diproses menjadi DO'
                ];
            }
        } else {
            // For PO workflow, check both quantity and PO status
            $totalItems = $this->details->count();
            $fullyProcessed = 0;
            $partiallyProcessed = 0;
            $hasProcessedPO = false;
            $hasDraftPO = false;

            // Check PO status for this OL
            $relatedPOs = $this->purchaseOrders;
            $hasSubmittedPO = false;
            foreach ($relatedPOs as $po) {
                if ($po->status === \App\Models\PurchaseOrder::STATUS_PROCESSED) {
                    $hasProcessedPO = true;
                } elseif ($po->status === \App\Models\PurchaseOrder::STATUS_DRAFT) {
                    $hasDraftPO = true;
                } elseif ($po->status === \App\Models\PurchaseOrder::STATUS_SUBMITTED) {
                    $hasSubmittedPO = true;
                }
            }

            // Count processed quantities
            foreach($this->details as $detail) {
                $qtyPo = $detail->qty_po ?? 0;
                $qtyRequested = $detail->jumlah_permintaan;

                if($qtyPo >= $qtyRequested) {
                    $fullyProcessed++;
                } elseif($qtyPo > 0) {
                    $partiallyProcessed++;
                }
            }

            $notProcessed = $totalItems - $fullyProcessed - $partiallyProcessed;

            // If there are POs but all are still Draft or Submitted, show as "Not Processed"
            if (($hasDraftPO || $hasSubmittedPO) && !$hasProcessedPO && ($fullyProcessed > 0 || $partiallyProcessed > 0)) {
                $statusText = $hasSubmittedPO ? 'Submitted' : 'Draft';
                return [
                    'status' => 'Not Processed',
                    'badge_class' => 'bg-secondary',
                    'title' => "PO masih dalam status {$statusText}, belum diproses"
                ];
            }

            // If there are Submitted POs but no Processed POs, show as "Not Processed"
            if ($hasSubmittedPO && !$hasProcessedPO && ($fullyProcessed > 0 || $partiallyProcessed > 0)) {
                return [
                    'status' => 'Not Processed',
                    'badge_class' => 'bg-secondary',
                    'title' => 'PO masih dalam status Submitted, belum diproses'
                ];
            }

            // If there are Processed POs, use quantity-based logic
            if ($hasProcessedPO) {
                if($fullyProcessed == $totalItems) {
                    return [
                        'status' => 'Processed',
                        'badge_class' => 'bg-success',
                        'title' => 'Semua items sudah diproses via PO yang sudah Processed'
                    ];
                } elseif($fullyProcessed > 0 || $partiallyProcessed > 0) {
                    return [
                        'status' => 'Partially Processed',
                        'badge_class' => 'bg-warning',
                        'title' => "$fullyProcessed fully, $partiallyProcessed partial, $notProcessed not processed via PO"
                    ];
                }
            }

            // Default: Not Processed
            return [
                'status' => 'Not Processed',
                'badge_class' => 'bg-secondary',
                'title' => 'Belum ada items yang diproses'
            ];
        }
    }

    /**
     * Get related Purchase Orders
     */
    public function purchaseOrders()
    {
        return $this->belongsToMany(PurchaseOrder::class, 'purchase_order_order_list', 'order_list_id', 'purchase_order_id');
    }

    public function deliveryOrders()
    {
        return $this->hasMany(DeliveryOrder::class, 'order_list_id');
    }

    /**
     * Check if order list has non-inventory items
     */
    public function hasNonInventoryItems()
    {
        return $this->details()->where('is_non_inventory', true)->exists();
    }

    /**
     * Get order list type (Inventory, Non-Inventory, or Mixed)
     */
    public function getOrderListType()
    {
        $hasInventory = $this->details()->where('is_non_inventory', false)->exists();
        $hasNonInventory = $this->details()->where('is_non_inventory', true)->exists();

        if ($hasInventory && $hasNonInventory) {
            return [
                'type' => 'Mixed',
                'badge_class' => 'bg-warning',
                'title' => 'Mengandung item inventory dan non-inventory'
            ];
        } elseif ($hasNonInventory) {
            return [
                'type' => 'Non-Inventory',
                'badge_class' => 'bg-info',
                'title' => 'Semua item adalah non-inventory'
            ];
        } else {
            return [
                'type' => 'Inventory',
                'badge_class' => 'bg-success',
                'title' => 'Semua item adalah inventory'
            ];
        }
    }

    // Get remaining quantity for specific sparepart
    public function getRemainingQtyForSparepart($sparepartId)
    {
        $detail = $this->details->where('sparepart_id', $sparepartId)->first();
        return $detail ? $detail->getRemainingQtyAttribute() : 0;
    }

    // Get all items with remaining quantity
    public function getItemsWithRemainingQty()
    {
        return $this->details->filter(function($detail) {
            return $detail->getRemainingQtyAttribute() > 0;
        });
    }

    // Revision methods
    public function isRevision()
    {
        return $this->revision_number > 0;
    }

    public function isOriginal()
    {
        return $this->revision_number == 0;
    }

    public function getRevisionDisplayAttribute()
    {
        if ($this->revision_number == 0) {
            return "Original";
        } else {
            return "Revisi ke-{$this->revision_number}";
        }
    }

    public function createRevision($revisionReason = null, $updatedDetails = [])
    {
        DB::beginTransaction();

        try {
            // Increment revision number
            $this->revision_number = $this->revision_number + 1;
            $this->save();

            // Save revision history for each detail
            if (!empty($updatedDetails)) {
                // Save revision history for each detail that was changed
                foreach ($updatedDetails as $detailId => $changes) {
                    $detail = $this->details()->find($detailId);
                    if ($detail) {
                        OrderListRevisionHistory::create([
                            'order_list_id' => $this->id,
                            'revision_number' => $this->revision_number,
                            'sparepart_id' => $detail->sparepart_id,
                            'nomor_part' => $detail->nomor_part,
                            'nama_part' => $detail->nama_part,
                            'nama_merek' => $detail->sparepart->nama_merek ?? null,
                            'qty_requested_before' => $detail->jumlah_permintaan,
                            'qty_requested_after' => $changes['jumlah_permintaan'] ?? $detail->jumlah_permintaan,
                            'revision_reason' => $revisionReason,
                            'revised_by' => auth()->id(),
                            'revised_at' => now(),
                        ]);

                        // Update the detail
                        $oldQty = $detail->jumlah_permintaan;
                        $newQty = $changes['jumlah_permintaan'] ?? $detail->jumlah_permintaan;

                        $detail->update([
                            'jumlah_permintaan' => $newQty,
                            'keterangan' => $changes['keterangan'] ?? $detail->keterangan,
                        ]);

                        \Log::info('Order List Revision - Detail updated in database', [
                            'detail_id' => $detail->id,
                            'old_qty' => $oldQty,
                            'new_qty' => $newQty,
                            'updated_at' => $detail->updated_at
                        ]);
                    }
                }
            } else {
                // If no specific details changed, save revision history for all details
                foreach ($this->details as $detail) {
                    OrderListRevisionHistory::create([
                        'order_list_id' => $this->id,
                        'revision_number' => $this->revision_number,
                        'sparepart_id' => $detail->sparepart_id,
                        'nomor_part' => $detail->nomor_part,
                        'nama_part' => $detail->nama_part,
                        'nama_merek' => $detail->sparepart->nama_merek ?? null,
                        'qty_requested_before' => $detail->jumlah_permintaan,
                        'qty_requested_after' => $detail->jumlah_permintaan, // No change
                        'revision_reason' => $revisionReason,
                        'revised_by' => auth()->id(),
                        'revised_at' => now(),
                    ]);
                }
            }

            // Update revision info
            $this->update([
                'revision_reason' => $revisionReason,
                'revised_by' => auth()->id(),
                'revised_at' => now(),
            ]);

            DB::commit();
            return true;

        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    // Get all revisions (including original)
    public function getAllRevisions()
    {
        if ($this->isOriginal()) {
            // If this is original, get all revisions
            return OrderList::where('original_ol_id', $this->id)
                           ->orWhere('id', $this->id)
                           ->orderBy('revision_number')
                           ->get();
        } else {
            // If this is a revision, get original and all revisions
            $originalId = $this->original_ol_id ?? $this->id;
            return OrderList::where('original_ol_id', $originalId)
                           ->orWhere('id', $originalId)
                           ->orderBy('revision_number')
                           ->get();
        }
    }
}
