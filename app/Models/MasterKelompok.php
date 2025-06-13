<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterKelompok extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'master_kelompok';

    protected $fillable = [
        'kode_kelompok',
        'nama_kelompok',
        'deskripsi',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected $dates = ['deleted_at'];
}
