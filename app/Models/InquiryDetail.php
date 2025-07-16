<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InquiryDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'inquiry_id',
        'order_list_id',
        'order_list_detail_id',
        'sparepart_id',
        'qty',
        'satuan_id',
        'keterangan',
        'lokasi_id'
    ];

    public function inquiry()
    {
        return $this->belongsTo(Inquiry::class, 'inquiry_id');
    }

    public function sparepart()
    {
        return $this->belongsTo(\App\Models\Sparepart::class, 'sparepart_id');
    }

    public function satuan()
    {
        return $this->belongsTo(\App\Models\MasterSatuan::class, 'satuan_id');
    }

    public function lokasi()
    {
        return $this->belongsTo(\App\Models\MasterDataLokasi::class, 'lokasi_id');
    }

    public function orderList()
    {
        return $this->belongsTo(\App\Models\OrderList::class, 'order_list_id');
    }

    public function orderListDetail()
    {
        return $this->belongsTo(\App\Models\OrderListDetail::class, 'order_list_detail_id');
    }

    public function supplierFeedbacks()
    {
        return $this->hasMany(InquirySupplierFeedback::class, 'inquiry_detail_id');
    }
}
