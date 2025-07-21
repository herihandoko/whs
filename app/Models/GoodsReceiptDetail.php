<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class GoodsReceiptDetail extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'goods_receipt_details';
    
    protected $fillable = [
        'goods_receipt_id',
        'delivery_order_detail_id',
        'purchase_order_detail_id',
        'sparepart_id',
        'nomor_part',
        'nama_part',
        'nama_merek',
        'satuan_id',
        'qty_ordered',
        'qty_delivered',
        'qty_received',
        'qty_inspected',
        'qty_accepted',
        'qty_rejected',
        'unit_price',
        'total_price',
        'inspection_status',
        'inspection_notes',
        'keterangan',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected $casts = [
        'qty_ordered' => 'integer',
        'qty_delivered' => 'integer',
        'qty_received' => 'integer',
        'qty_inspected' => 'integer',
        'qty_accepted' => 'integer',
        'qty_rejected' => 'integer',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    // Inspection Status Constants
    const INSPECTION_STATUS_PENDING = 'pending';
    const INSPECTION_STATUS_PASSED = 'passed';
    const INSPECTION_STATUS_FAILED = 'failed';
    const INSPECTION_STATUS_PARTIAL = 'partial';

    // Inspection Status Labels
    public static function getInspectionStatusLabels()
    {
        return [
            self::INSPECTION_STATUS_PENDING => 'Pending',
            self::INSPECTION_STATUS_PASSED => 'Passed',
            self::INSPECTION_STATUS_FAILED => 'Failed',
            self::INSPECTION_STATUS_PARTIAL => 'Partial',
        ];
    }

    // Get Inspection Status Label
    public function getInspectionStatusLabelAttribute()
    {
        return self::getInspectionStatusLabels()[$this->inspection_status] ?? $this->inspection_status;
    }

    // Inspection Status Badge Classes
    public function getInspectionStatusBadgeClassAttribute()
    {
        $classes = [
            self::INSPECTION_STATUS_PENDING => 'bg-secondary',
            self::INSPECTION_STATUS_PASSED => 'bg-success',
            self::INSPECTION_STATUS_FAILED => 'bg-danger',
            self::INSPECTION_STATUS_PARTIAL => 'bg-warning',
        ];

        return $classes[$this->inspection_status] ?? 'bg-secondary';
    }

    // Relationships
    public function goodsReceipt()
    {
        return $this->belongsTo(GoodsReceipt::class, 'goods_receipt_id');
    }

    public function deliveryOrderDetail()
    {
        return $this->belongsTo(DeliveryOrderDetail::class, 'delivery_order_detail_id');
    }

    public function purchaseOrderDetail()
    {
        return $this->belongsTo(PurchaseOrderDetail::class, 'purchase_order_detail_id');
    }

    public function sparepart()
    {
        return $this->belongsTo(Sparepart::class, 'sparepart_id');
    }

    public function satuan()
    {
        return $this->belongsTo(MasterSatuan::class, 'satuan_id');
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
                'goods_receipt_id',
                'sparepart_id',
                'nomor_part',
                'nama_part',
                'qty_ordered',
                'qty_delivered',
                'qty_received',
                'qty_inspected',
                'qty_accepted',
                'qty_rejected',
                'unit_price',
                'total_price',
                'inspection_status',
                'inspection_notes',
                'keterangan'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // Calculate total price
    public function calculateTotalPrice()
    {
        $this->total_price = $this->qty_accepted * $this->unit_price;
        $this->save();
        return $this->total_price;
    }

    // Check if item is fully delivered
    public function isFullyDelivered()
    {
        return $this->qty_delivered >= $this->qty_ordered;
    }

    // Check if item is fully received
    public function isFullyReceived()
    {
        return $this->qty_received >= $this->qty_delivered;
    }

    // Check if item is fully inspected
    public function isFullyInspected()
    {
        return $this->qty_inspected >= $this->qty_received;
    }

    // Check if item is fully accepted
    public function isFullyAccepted()
    {
        return $this->qty_accepted >= $this->qty_inspected;
    }

    // Get remaining quantity to deliver
    public function getRemainingToDeliver()
    {
        return max(0, $this->qty_ordered - $this->qty_delivered);
    }

    // Get remaining quantity to receive
    public function getRemainingToReceive()
    {
        return max(0, $this->qty_delivered - $this->qty_received);
    }

    // Get remaining quantity to inspect
    public function getRemainingToInspect()
    {
        return max(0, $this->qty_received - $this->qty_inspected);
    }

    // Get remaining quantity to accept
    public function getRemainingToAccept()
    {
        return max(0, $this->qty_inspected - $this->qty_accepted);
    }

    // Update inspection status based on quantities
    public function updateInspectionStatus()
    {
        if ($this->qty_inspected == 0) {
            $this->inspection_status = self::INSPECTION_STATUS_PENDING;
        } elseif ($this->qty_accepted == $this->qty_inspected && $this->qty_rejected == 0) {
            $this->inspection_status = self::INSPECTION_STATUS_PASSED;
        } elseif ($this->qty_accepted == 0 && $this->qty_rejected == $this->qty_inspected) {
            $this->inspection_status = self::INSPECTION_STATUS_FAILED;
        } else {
            $this->inspection_status = self::INSPECTION_STATUS_PARTIAL;
        }
        
        $this->save();
        return $this->inspection_status;
    }
} 