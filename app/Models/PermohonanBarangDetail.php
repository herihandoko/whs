<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class PermohonanBarangDetail extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'permohonan_barang_detail';
    
    protected $fillable = [
        'permohonan_id',
        'no_item',
        'sparepart_id',
        'nomor_part',
        'nama_part',
        'nama_merek',
        'sisa_barang',
        'jumlah_permintaan',
        'keterangan',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected $casts = [
        'sisa_barang' => 'integer',
        'jumlah_permintaan' => 'integer',
    ];

    // Relationships
    public function permohonan()
    {
        return $this->belongsTo(PermohonanBarang::class, 'permohonan_id');
    }

    public function sparepart()
    {
        return $this->belongsTo(Sparepart::class, 'sparepart_id');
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

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'permohonan_id',
                'no_item',
                'sparepart_id',
                'nomor_part',
                'nama_part',
                'nama_merek',
                'sisa_barang',
                'jumlah_permintaan',
                'keterangan'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // Boot method to auto-fill sparepart data
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($detail) {
            if ($detail->sparepart_id) {
                $sparepart = Sparepart::find($detail->sparepart_id);
                if ($sparepart) {
                    $detail->nomor_part = $sparepart->nomor_part;
                    $detail->nama_part = $sparepart->nama_part;
                    
                    // Get brand name from MasterMerek
                    if ($sparepart->merek_id) {
                        $merek = MasterMerek::find($sparepart->merek_id);
                        if ($merek) {
                            $detail->nama_merek = $merek->nama_merek;
                        }
                    }
                }
            }
        });

        static::updating(function ($detail) {
            if ($detail->isDirty('sparepart_id')) {
                $sparepart = Sparepart::find($detail->sparepart_id);
                if ($sparepart) {
                    $detail->nomor_part = $sparepart->nomor_part;
                    $detail->nama_part = $sparepart->nama_part;
                    
                    // Get brand name from MasterMerek
                    if ($sparepart->merek_id) {
                        $merek = MasterMerek::find($sparepart->merek_id);
                        if ($merek) {
                            $detail->nama_merek = $merek->nama_merek;
                        }
                    }
                }
            }
        });
    }
}
