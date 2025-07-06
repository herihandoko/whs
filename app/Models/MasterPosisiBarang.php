<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class MasterPosisiBarang extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'master_posisi_barang';
    
    protected $fillable = [
        'nama',
        'description',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected static $logAttributes = ['*'];
    protected static $logName = 'master_posisi_barang';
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
            ->useLogName('master_posisi_barang');
    }

    /**
     * Set the nama attribute to uppercase.
     */
    public function setNamaAttribute($value)
    {
        $this->attributes['nama'] = strtoupper($value);
    }
}
