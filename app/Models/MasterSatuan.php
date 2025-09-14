<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class MasterSatuan extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'master_satuan';
    
    protected $fillable = [
        'kode_satuan',
        'nama_satuan',
        'deskripsi',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected static $logAttributes = ['*'];
    protected static $logName = 'master_satuan';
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
            ->useLogName('master_satuan');
    }

    /**
     * Set the kode_satuan attribute to uppercase.
     */
    public function setKodeSatuanAttribute($value)
    {
        $this->attributes['kode_satuan'] = strtoupper($value);
    }

    /**
     * Set the nama_satuan attribute to uppercase.
     */
    public function setNamaSatuanAttribute($value)
    {
        $this->attributes['nama_satuan'] = strtoupper($value);
    }

    /**
     * Set the deskripsi attribute to be the same as nama_satuan.
     */
    public function setDeskripsiAttribute($value)
    {
        $this->attributes['deskripsi'] = strtoupper($value);
    }
} 