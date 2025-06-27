<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Inventory extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'inventory';
    
    protected $fillable = [
        'sparepart_id',
        'lokasi_id',
        'quantity',
        'min_stock',
        'max_stock',
        'unit',
        'keterangan',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected $casts = [
        'quantity' => 'integer',
        'min_stock' => 'integer',
        'max_stock' => 'integer',
    ];

    // Relationships
    public function sparepart()
    {
        return $this->belongsTo(Sparepart::class, 'sparepart_id');
    }

    public function lokasi()
    {
        return $this->belongsTo(MasterDataLokasi::class, 'lokasi_id');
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

    // Scopes
    public function scopeByLokasi($query, $lokasiId = null)
    {
        if ($lokasiId) {
            return $query->where('lokasi_id', $lokasiId);
        }
        return $query;
    }

    public function scopeAvailable($query)
    {
        return $query->whereRaw('quantity > min_stock');
    }

    public function scopeLowStock($query)
    {
        return $query->whereRaw('quantity <= min_stock');
    }

    public function scopeOutOfStock($query)
    {
        return $query->where('quantity', 0);
    }

    // Methods
    public function isLowStock()
    {
        return $this->quantity <= $this->min_stock;
    }

    public function isOutOfStock()
    {
        return $this->quantity <= 0;
    }

    public function getStockStatusAttribute()
    {
        if ($this->isOutOfStock()) {
            return 'out_of_stock';
        } elseif ($this->isLowStock()) {
            return 'low_stock';
        } else {
            return 'available';
        }
    }

    public function getStockStatusTextAttribute()
    {
        switch ($this->stock_status) {
            case 'out_of_stock':
                return 'Habis';
            case 'low_stock':
                return 'Stok Menipis';
            default:
                return 'Tersedia';
        }
    }

    // Stock operations
    public function addStock($quantity, $keterangan = null)
    {
        $this->increment('quantity', $quantity);
        
        // Log the stock addition
        activity()
            ->performedOn($this)
            ->log("Stock added: +{$quantity} {$this->unit}");
    }

    public function reduceStock($quantity, $keterangan = null)
    {
        if ($this->quantity >= $quantity) {
            $this->decrement('quantity', $quantity);
            
            // Log the stock reduction
            activity()
                ->performedOn($this)
                ->log("Stock reduced: -{$quantity} {$this->unit}");
                
            return true;
        }
        
        return false; // Insufficient stock
    }

    public function setStock($quantity, $keterangan = null)
    {
        $oldQuantity = $this->quantity;
        $this->update(['quantity' => $quantity]);
        
        // Log the stock change
        $difference = $quantity - $oldQuantity;
        $action = $difference > 0 ? "Stock added: +{$difference}" : "Stock reduced: {$difference}";
        activity()
            ->performedOn($this)
            ->log($action . " {$this->unit}");
    }

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'sparepart_id',
                'lokasi_id',
                'quantity',
                'min_stock',
                'max_stock',
                'unit',
                'keterangan'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // Static methods
    public static function getStockBySparepartAndLocation($sparepartId, $lokasiId)
    {
        return static::where('sparepart_id', $sparepartId)
            ->where('lokasi_id', $lokasiId)
            ->first();
    }

    public static function getCurrentStock($sparepartId, $lokasiId)
    {
        $inventory = static::getStockBySparepartAndLocation($sparepartId, $lokasiId);
        return $inventory ? $inventory->quantity : 0;
    }

    public static function createOrUpdateStock($sparepartId, $lokasiId, $quantity, $minStock = 0, $maxStock = null)
    {
        return static::updateOrCreate(
            ['sparepart_id' => $sparepartId, 'lokasi_id' => $lokasiId],
            [
                'quantity' => $quantity,
                'min_stock' => $minStock,
                'max_stock' => $maxStock,
                'created_by' => auth()->id()
            ]
        );
    }
}
