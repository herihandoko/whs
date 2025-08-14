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
        'satuan_id',
        'jumlah_permintaan',
        'qty_po',
        'keterangan',
        'is_non_inventory',
        'manual_nomor_part',
        'manual_nama_part',
        'manual_nama_merek',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected $casts = [
        'jumlah_permintaan' => 'integer',
        'qty_po' => 'integer',
        'is_non_inventory' => 'boolean',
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

    public function satuan()
    {
        return $this->belongsTo(MasterSatuan::class, 'satuan_id');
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
                'satuan_id',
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
                    
                    // Set default brand name to '-'
                    $detail->nama_merek = '-';
                }
            }
        });

        static::updating(function ($detail) {
            if ($detail->isDirty('sparepart_id')) {
                $sparepart = Sparepart::find($detail->sparepart_id);
                if ($sparepart) {
                    $detail->nomor_part = $sparepart->nomor_part;
                    $detail->nama_part = $sparepart->nama_part;
                    
                    // Set default brand name to '-'
                    $detail->nama_merek = '-';
                }
            }
        });
    }

    // Get remaining quantity (jumlah_permintaan - qty_po)
    public function getRemainingQtyAttribute()
    {
        $remaining = $this->jumlah_permintaan - $this->qty_po;
        return max(0, $remaining); // Return 0 if negative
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

    // Check if item is non-inventory
    public function isNonInventory()
    {
        return $this->is_non_inventory;
    }

    // Get display nomor part (from sparepart or manual)
    public function getDisplayNomorPartAttribute()
    {
        return $this->is_non_inventory ? $this->manual_nomor_part : $this->nomor_part;
    }

    // Get display nama part (from sparepart or manual)
    public function getDisplayNamaPartAttribute()
    {
        return $this->is_non_inventory ? $this->manual_nama_part : $this->nama_part;
    }

    // Get display nama merek (from sparepart or manual)
    public function getDisplayNamaMerekAttribute()
    {
        return $this->is_non_inventory ? $this->manual_nama_merek : $this->nama_merek;
    }
} 