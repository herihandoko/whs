<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class OrderListDetail extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'order_list_detail';
    
    protected $fillable = [
        'order_list_id',
        'sparepart_id',
        'nomor_part',
        'nama_part',
        'nama_merek',
        'jumlah_permintaan',
        'qty_po',
        'keterangan',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected $casts = [
        'jumlah_permintaan' => 'integer',
        'qty_po' => 'integer',
    ];

    // Relationships
    public function orderList()
    {
        return $this->belongsTo(OrderList::class, 'order_list_id');
    }

    public function sparepart()
    {
        return $this->belongsTo(Sparepart::class, 'sparepart_id');
    }

    public function poItems()
    {
        return $this->hasMany(OrderListPo::class, 'order_list_detail_id');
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
                'order_list_id',
                'sparepart_id',
                'nomor_part',
                'nama_part',
                'nama_merek',
                'jumlah_permintaan',
                'qty_po',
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

    // Get remaining quantity (jumlah_permintaan - qty_po)
    public function getRemainingQtyAttribute()
    {
        return $this->jumlah_permintaan - $this->qty_po;
    }

    // Check if item is fully processed
    public function isFullyProcessed()
    {
        return $this->qty_po >= $this->jumlah_permintaan;
    }

    // Check if item is partially processed
    public function isPartiallyProcessed()
    {
        return $this->qty_po > 0 && $this->qty_po < $this->jumlah_permintaan;
    }
} 