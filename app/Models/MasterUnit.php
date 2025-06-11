<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterUnit extends Model
{
    use HasFactory;

    protected $table = 'master_unit';
    protected $fillable = ['kode_unit', 'nama_unit', 'merek', 'serial_number'];
} 