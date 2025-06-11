<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterDataLokasi extends Model
{
    use HasFactory;

    protected $table = 'master_data_lokasi';
    
    protected $fillable = [
        'lokasi_nama',
        'lokasi_initial',
        'lokasi_kota',
        'country_supplier',
        'city_supplier',
        'province_supplier',
        'kode_pos',
        'lokasi_alamat'
    ];
}
