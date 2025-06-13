<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterBiayaTambahan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'master_biaya_tambahan';

    protected $fillable = [
        'nama_biaya',
        'kode_biaya',
        'deskripsi',
        'nominal',
        'satuan',
        'aktif'
    ];

    protected $casts = [
        'nominal' => 'decimal:2',
        'aktif' => 'boolean'
    ];
}
