<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class MasterJenisBarang extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'master_jenis_barang';
    protected $fillable = [
        'nama_jenis',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected static $logAttributes = ['*'];
    protected static $logName = 'master_jenis_barang';
    protected static $logOnlyDirty = true;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('master_jenis_barang');
    }

    /**
     * Set the nama_jenis attribute to uppercase.
     */
    public function setNamaJenisAttribute($value)
    {
        $this->attributes['nama_jenis'] = strtoupper($value);
    }
}
