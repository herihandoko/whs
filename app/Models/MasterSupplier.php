<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use App\Traits\HasSync;

class MasterSupplier extends Model
{
    use HasFactory, SoftDeletes, LogsActivity, HasSync;

    protected $table = 'master_supplier';

    protected $fillable = [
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
        'deleted_by',
        'created_at_sync',
        'updated_at_sync',
        'sync_status',
        'sync_hash',
        'is_offline_created'
    ];

    protected static $logAttributes = ['*'];
    protected static $logName = 'master_supplier';
    protected static $logOnlyDirty = true;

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

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('master_supplier');
    }

    /**
     * Set the nama_supplier attribute to uppercase.
     */
    public function setNamaSupplierAttribute($value)
    {
        $this->attributes['nama_supplier'] = strtoupper($value);
    }
}
