<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class MasterJenisUnit extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'master_jenis_unit';
    protected $fillable = [
        'nama',
        'keterangan',
        'deleted_by'
    ];

    protected static $logAttributes = ['*'];
    protected static $logName = 'master_jenis_unit';
    protected static $logOnlyDirty = true;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('master_jenis_unit');
    }

    /**
     * Set the nama attribute to uppercase.
     */
    public function setNamaAttribute($value)
    {
        $this->attributes['nama'] = strtoupper($value);
    }
}
