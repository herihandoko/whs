<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Traits\HasSync;

class OrderListPo extends Model
{
    use HasFactory, LogsActivity, HasSync;

    protected $table = 'order_list_po';
    
    protected $fillable = [
        'order_list_id',
        'order_list_detail_id',
        'nomor_po',
        'supplier_name',
        'qty_po',
        'tanggal_po',
        'is_offline_created',
        'sync_status',
        'created_at_sync',
        'updated_at_sync',
        'sync_hash'
    ];

    protected $casts = [
        'qty_po' => 'integer',
        'tanggal_po' => 'date',
    ];

    // Relationships
    public function orderList()
    {
        return $this->belongsTo(OrderList::class, 'order_list_id');
    }

    public function orderListDetail()
    {
        return $this->belongsTo(OrderListDetail::class, 'order_list_detail_id');
    }

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'nomor_po', 'nomor_po');
    }

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'order_list_id',
                'order_list_detail_id',
                'nomor_po',
                'supplier_name',
                'qty_po'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
} 