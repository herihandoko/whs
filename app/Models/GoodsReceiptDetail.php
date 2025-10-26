<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Traits\HasSync;

class GoodsReceiptDetail extends Model
{
    use HasFactory, SoftDeletes, LogsActivity, HasSync;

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
        'unit_price',
        'total_price',
        'keterangan',
        'created_by',
        'updated_by',
        'deleted_by',
        'is_offline_created',
        'sync_status',
        'created_at_sync',
        'updated_at_sync',
        'sync_hash'
    ];

    protected $casts = [
        'qty_ordered' => 'integer',
        'qty_delivered' => 'integer',
        'qty_received' => 'integer',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];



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
                'unit_price',
                'total_price',
                'keterangan'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // Calculate total price
    public function calculateTotalPrice()
    {
        $this->total_price = $this->qty_received * $this->unit_price;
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


} 