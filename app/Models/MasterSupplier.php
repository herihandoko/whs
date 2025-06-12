<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterSupplier extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'master_supplier';
    
    protected $fillable = [
        'kode_supplier',
        'nama_supplier',
        'alamat',
        'kota',
        'propinsi',
        'negara',
        'kode_pos',
        'telepon',
        'email',
        'kontak_person',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deletedBy()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}
