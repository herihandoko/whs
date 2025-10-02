<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseInvoiceDetail extends Model
{
    use HasFactory;

    protected $table = 'purchase_invoice_details';
    
    protected $fillable = [
        'purchase_invoice_id',
        'purchase_order_detail_id',
        'delivery_order_detail_id',
        'goods_receipt_detail_id',
        'sparepart_id',
        'nomor_part',
        'nama_part',
        'nama_merek',
        'satuan_id',
        'qty_invoiced',
        'qty_received',
        'unit_price',
        'ppn_percentage',
        'pph23_percentage',
        'ppn_amount',
        'pph23_amount',
        'discount_amount',
        'discount_percentage',
        'tax_amount',
        'tax_percentage',
        'subtotal',
        'total_price',
        'keterangan',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'qty_invoiced' => 'integer',
        'qty_received' => 'integer',
        'unit_price' => 'decimal:2',
        'ppn_percentage' => 'decimal:2',
        'pph23_percentage' => 'decimal:2',
        'ppn_amount' => 'decimal:2',
        'pph23_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'discount_percentage' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'tax_percentage' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    // Relationships
    public function purchaseInvoice()
    {
        return $this->belongsTo(PurchaseInvoice::class, 'purchase_invoice_id');
    }

    public function purchaseOrderDetail()
    {
        return $this->belongsTo(PurchaseOrderDetail::class, 'purchase_order_detail_id');
    }

    public function deliveryOrderDetail()
    {
        return $this->belongsTo(DeliveryOrderDetail::class, 'delivery_order_detail_id');
    }

    public function goodsReceiptDetail()
    {
        return $this->belongsTo(GoodsReceiptDetail::class, 'goods_receipt_detail_id');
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

    // Calculate total price
    public function calculateTotalPrice()
    {
        $subtotal = $this->qty_invoiced * $this->unit_price;
        $discountAmount = ($subtotal * $this->discount_percentage) / 100;
        $taxAmount = (($subtotal - $discountAmount) * $this->tax_percentage) / 100;
        $totalPrice = $subtotal - $discountAmount + $taxAmount;
        
        $this->update([
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'tax_amount' => $taxAmount,
            'total_price' => $totalPrice
        ]);
        
        return $totalPrice;
    }
}
