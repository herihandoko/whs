<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InquirySuppliers extends Model
{
    use HasFactory;

    protected $table = 'inquiry_suppliers';

    protected $fillable = [
        'inquiry_id',
        'supplier_id',
        'lokasi_id',
        'brand',
        'price',
        'stock',
        'weight',
        'location',
    ];

    public function inquiry()
    {
        return $this->belongsTo(Inquiry::class, 'inquiry_id');
    }

    public function supplier()
    {
        return $this->belongsTo(\App\Models\MasterSupplier::class, 'supplier_id');
    }

    public function lokasi()
    {
        return $this->belongsTo(\App\Models\MasterDataLokasi::class, 'lokasi_id');
    }
}
