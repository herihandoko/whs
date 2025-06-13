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
        'kode_biaya',
        'deskripsi',
        'nominal',
        'satuan',
        'aktif'
    ];

    protected $casts = [
        'nominal' => 'decimal:2',
        'aktif' => 'boolean'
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
}
