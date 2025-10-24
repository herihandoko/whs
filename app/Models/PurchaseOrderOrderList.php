<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasSync;

class PurchaseOrderOrderList extends Model
{
    use HasFactory, HasSync;

    protected $table = 'purchase_order_order_list';

    protected $fillable = [
        'purchase_order_id',
        'order_list_id',
        'created_at_sync',
        'updated_at_sync',
        'sync_status',
        'sync_hash',
        'is_offline_created'
    ];

    // Relationships
    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'purchase_order_id');
    }

    public function orderList()
    {
        return $this->belongsTo(OrderList::class, 'order_list_id');
    }
}
