<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class PurchaseOrderDetail extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'purchase_order_details';
    
    protected $fillable = [
        'purchase_order_id',
        'sparepart_id',
        'nomor_part',
        'nama_part',
        'nama_merek',
        'nama_satuan',
        'qty_requested',
        'qty_ordered',
        'unit_price',
        'total_price',
        'keterangan',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected $casts = [
        'qty_requested' => 'integer',
        'qty_ordered' => 'integer',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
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
                'qty_requested',
                'qty_ordered',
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
        $this->total_price = $this->qty_ordered * $this->unit_price;
        $this->save();
        return $this->total_price;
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