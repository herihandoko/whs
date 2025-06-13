<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class MasterKelompok extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'master_kelompok';

    protected $fillable = [
        'kode_kelompok',
        'nama_kelompok',
        'deskripsi',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected $dates = ['deleted_at'];

    protected static $logAttributes = ['*'];
    protected static $logName = 'master_kelompok';
    protected static $logOnlyDirty = true;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('master_kelompok');
    }
}
