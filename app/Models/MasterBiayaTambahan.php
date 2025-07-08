<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class MasterBiayaTambahan extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'master_biaya_tambahan';

    protected $fillable = [
        'nama_biaya',
        'deskripsi',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected $casts = [
        // removed 'nominal' and 'aktif'
    ];

    protected static $logAttributes = ['*'];
    protected static $logName = 'master_biaya_tambahan';
    protected static $logOnlyDirty = true;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('master_biaya_tambahan');
    }

    /**
     * Set the nama_biaya attribute to uppercase.
     */
    public function setNamaBiayaAttribute($value)
    {
        $this->attributes['nama_biaya'] = strtoupper($value);
    }
}
