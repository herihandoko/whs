<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class MasterDataLokasi extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'master_data_lokasi';
    
    protected $fillable = [
        'lokasi_nama',
        'lokasi_initial',
        'lokasi_kota',
        'country_supplier',
        'city_supplier',
        'province_supplier',
        'kode_pos',
        'lokasi_alamat'
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('master_data_lokasi');
    }
}
