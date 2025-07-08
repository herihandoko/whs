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
        'kelompok_id',
        'supplier_id',
        'peringatan_stock',
        'lokasi_id',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected $appends = ['current_stock'];

    public function lokasi()
    {
        return $this->belongsTo(MasterDataLokasi::class, 'lokasi_id');
    }

    public function kelompok()
    {
        return $this->belongsTo(MasterKelompok::class, 'kelompok_id');
    }

    public function supplier()
    {
        return $this->belongsTo(MasterSupplier::class, 'supplier_id');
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

    // Inventory relationship
    public function inventory()
    {
        return $this->hasMany(Inventory::class, 'sparepart_id');
    }

    public function inventoryByLocation($lokasiId = null)
    {
        $lokasiId = $lokasiId ?? auth()->user()->id_lokasi;
        return $this->hasOne(Inventory::class, 'sparepart_id')
            ->where('lokasi_id', $lokasiId);
    }

    // Get current stock quantity
    public function getCurrentStockAttribute()
    {
        return \App\Models\Inventory::getCurrentStock($this->id, $this->lokasi_id);
    }

    public function getCurrentStockByLocation($lokasiId)
    {
        return Inventory::getCurrentStock($this->id, $lokasiId);
    }

    // Check if sparepart is low stock
    public function isLowStock($lokasiId = null)
    {
        $lokasiId = $lokasiId ?? auth()->user()->id_lokasi;
        $inventory = $this->inventoryByLocation($lokasiId)->first();
        
        if (!$inventory) {
            return true; // No inventory record means low stock
        }
        
        return $inventory->isLowStock();
    }

    // Check if sparepart is out of stock
    public function isOutOfStock($lokasiId = null)
    {
        $lokasiId = $lokasiId ?? auth()->user()->id_lokasi;
        $inventory = $this->inventoryByLocation($lokasiId)->first();
        
        if (!$inventory) {
            return true; // No inventory record means out of stock
        }
        
        return $inventory->isOutOfStock();
    }

    // Get stock status
    public function getStockStatusAttribute($lokasiId = null)
    {
        $lokasiId = $lokasiId ?? auth()->user()->id_lokasi;
        $inventory = $this->inventoryByLocation($lokasiId)->first();
        
        if (!$inventory) {
            return 'out_of_stock';
        }
        
        return $inventory->stock_status;
    }

    public function getStockStatusTextAttribute($lokasiId = null)
    {
        $lokasiId = $lokasiId ?? auth()->user()->id_lokasi;
        $inventory = $this->inventoryByLocation($lokasiId)->first();
        
        if (!$inventory) {
            return 'Habis';
        }
        
        return $inventory->stock_status_text;
    }

    /**
     * Set the nomor_part attribute to uppercase.
     */
    public function setNomorPartAttribute($value)
    {
        $this->attributes['nomor_part'] = strtoupper($value);
    }

    /**
     * Set the nama_part attribute to uppercase.
     */
    public function setNamaPartAttribute($value)
    {
        $this->attributes['nama_part'] = strtoupper($value);
    }

    /**
     * Sparepart pengganti (interchange/substitute) untuk sparepart ini
     */
    public function interchanges()
    {
        return $this->belongsToMany(
            Sparepart::class,
            'sparepart_interchanges',
            'sparepart_id', // sparepart utama
            'interchange_id' // sparepart pengganti
        );
    }

    /**
     * Sparepart ini adalah pengganti untuk sparepart lain
     */
    public function isInterchangeOf()
    {
        return $this->belongsToMany(
            Sparepart::class,
            'sparepart_interchanges',
            'interchange_id', // sparepart pengganti
            'sparepart_id' // sparepart utama
        );
    }

    public function satuan()
    {
        return $this->belongsTo(\App\Models\MasterSatuan::class, 'satuan_id');
    }
}
