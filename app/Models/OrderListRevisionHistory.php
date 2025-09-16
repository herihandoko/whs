<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderListRevisionHistory extends Model
{
    use HasFactory;

    protected $table = 'order_list_revision_history';
    
    protected $fillable = [
        'order_list_id',
        'revision_number',
        'sparepart_id',
        'nomor_part',
        'nama_part',
        'nama_merek',
        'qty_requested_before',
        'qty_requested_after',
        'revision_reason',
        'revised_by',
        'revised_at'
    ];

    protected $casts = [
        'qty_requested_before' => 'integer',
        'qty_requested_after' => 'integer',
        'revised_at' => 'datetime',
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

    public function reviser()
    {
        return $this->belongsTo(User::class, 'revised_by');
    }

    // Get revision display
    public function getRevisionDisplayAttribute()
    {
        return "Revisi ke-{$this->revision_number}";
    }

    // Get changes summary
    public function getChangesSummaryAttribute()
    {
        $changes = [];
        
        if ($this->qty_requested_before != $this->qty_requested_after) {
            $changes[] = "Qty: {$this->qty_requested_before} → {$this->qty_requested_after}";
        }
        
        return implode(', ', $changes);
    }

    // Get quantity change
    public function getQuantityChangeAttribute()
    {
        return $this->qty_requested_after - $this->qty_requested_before;
    }

    // Get quantity change display
    public function getQuantityChangeDisplayAttribute()
    {
        $change = $this->quantity_change;
        if ($change > 0) {
            return "+{$change}";
        } elseif ($change < 0) {
            return "{$change}";
        } else {
            return "0";
        }
    }
}