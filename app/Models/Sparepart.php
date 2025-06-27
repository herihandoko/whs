<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Sparepart extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'master_sparepart';

    protected $fillable = [
        'nomor_part',
        'nama_part',
        'ukuran_sparepart',
        'description_sparepart',
        'merek_id',
        'jenis_id',
        'kelompok_id',
        'supplier_id',
        'peringatan_stock',
        'satuan_id',
        'lokasi_id',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    public function lokasi()
    {
        return $this->belongsTo(MasterDataLokasi::class, 'lokasi_id');
    }

    public function merek()
    {
        return $this->belongsTo(MasterMerek::class, 'merek_id');
    }

    public function jenis()
    {
        return $this->belongsTo(MasterJenisBarang::class, 'jenis_id');
    }

    public function kelompok()
    {
        return $this->belongsTo(MasterKelompok::class, 'kelompok_id');
    }

    public function supplier()
    {
        return $this->belongsTo(MasterSupplier::class, 'supplier_id');
    }

    public function satuan()
    {
        return $this->belongsTo(MasterSatuan::class, 'satuan_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deleter()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('master_sparepart');
    }

    public function scopeByLokasi($query)
    {
        return $query->where('lokasi_id', auth()->user()->id_lokasi);
    }
}
