<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterLokasi extends Model
{
    protected $fillable = [
        'lokasi_nama',
        'lokasi_initial',
        'lokasi_kota',
        'kode_pos',
        'lokasi_alamat',
        'created_by',
        'updated_by',
        'deleted_by'
    ];
} 