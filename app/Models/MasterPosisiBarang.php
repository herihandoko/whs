<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterPosisiBarang extends Model
{
    use HasFactory;

    protected $table = 'master_posisi_barang';
    protected $fillable = ['nama'];
}
