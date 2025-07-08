<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class MasterUnit extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'master_unit';
    
    protected $fillable = [
        'kode_unit',
        'nama_unit',
        'kode_merek',
        'id_jenis_unit',
        'serial_number',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected static $logAttributes = ['*'];
    protected static $logName = 'master_unit';
    protected static $logOnlyDirty = true;

    public function merek()
    {
        return $this->belongsTo(MasterMerek::class, 'kode_merek', 'kode_merek');
    }

    public function jenisUnit()
    {
        return $this->belongsTo(MasterJenisUnit::class, 'id_jenis_unit');
    }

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

    public function lokasi()
    {
        return $this->belongsTo(\App\Models\MasterDataLokasi::class, 'lokasi_id');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('master_unit');
    }

    /**
     * Set the kode_unit attribute to uppercase.
     */
    public function setKodeUnitAttribute($value)
    {
        $this->attributes['kode_unit'] = strtoupper($value);
    }

    /**
     * Set the nama_unit attribute to uppercase.
     */
    public function setNamaUnitAttribute($value)
    {
        $this->attributes['nama_unit'] = strtoupper($value);
    }

    /**
     * Set the serial_number attribute to uppercase.
     */
    public function setSerialNumberAttribute($value)
    {
        $this->attributes['serial_number'] = strtoupper($value);
    }
} 