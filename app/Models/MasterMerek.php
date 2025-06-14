<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class MasterMerek extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;
    
    protected $table = 'master_merek';
    protected $fillable = [
        'kode_merek',
        'nama_merek',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected static $logAttributes = ['*'];
    protected static $logName = 'master_merek';
    protected static $logOnlyDirty = true;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('master_merek');
    }
}
