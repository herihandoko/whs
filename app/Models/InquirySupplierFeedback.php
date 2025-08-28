<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InquirySupplierFeedback extends Model
{
    use HasFactory;

    protected $table = 'inquiry_supplier_feedbacks';

    protected $fillable = [
        'inquiry_id',
        'supplier_id',
        'inquiry_detail_id',
        'brand',
        'price',
        'stock',
        'weight',
        'satuan',
        'location',
        'keterangan',
    ];

    public function inquiry()
    {
        return $this->belongsTo(Inquiry::class, 'inquiry_id');
    }

    public function supplier()
    {
        return $this->belongsTo(\App\Models\MasterSupplier::class, 'supplier_id');
    }

    public function inquiryDetail()
    {
        return $this->belongsTo(InquiryDetail::class, 'inquiry_detail_id');
    }
}
