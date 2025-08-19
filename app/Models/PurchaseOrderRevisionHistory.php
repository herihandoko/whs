<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrderRevisionHistory extends Model
{
    use HasFactory;

    protected $table = 'purchase_order_revision_history';
    
    protected $fillable = [
        'purchase_order_id',
        'revisi_no',
        'sparepart_id',
        'nomor_part',
        'nama_part',
        'nama_merek',
        'qty_requested',
        'qty_ordered_before',
        'qty_ordered_after',
        'unit_price_before',
        'unit_price_after',
        'total_price_before',
        'total_price_after',
        'revision_reason',
        'revised_by',
        'revised_at'
    ];

    protected $casts = [
        'qty_requested' => 'integer',
        'qty_ordered_before' => 'integer',
        'qty_ordered_after' => 'integer',
        'unit_price_before' => 'decimal:2',
        'unit_price_after' => 'decimal:2',
        'total_price_before' => 'decimal:2',
        'total_price_after' => 'decimal:2',
        'revised_at' => 'datetime',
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

    public function reviser()
    {
        return $this->belongsTo(User::class, 'revised_by');
    }

    // Get revision display
    public function getRevisionDisplayAttribute()
    {
        return "Revisi ke-{$this->revisi_no}";
    }

    // Get changes summary
    public function getChangesSummaryAttribute()
    {
        $changes = [];
        
        if ($this->qty_ordered_before != $this->qty_ordered_after) {
            $changes[] = "Qty: {$this->qty_ordered_before} → {$this->qty_ordered_after}";
        }
        
        if ($this->unit_price_before != $this->unit_price_after) {
            $changes[] = "Price: " . number_format($this->unit_price_before, 0, ',', '.') . " → " . number_format($this->unit_price_after, 0, ',', '.');
        }
        
        return implode(', ', $changes);
    }
}
