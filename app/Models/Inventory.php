<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Traits\HasSync;

class Inventory extends Model
{
    use HasFactory, SoftDeletes, LogsActivity, HasSync;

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
        'deleted_by',
        'created_at_sync',
        'updated_at_sync',
        'sync_status',
        'sync_hash',
        'is_offline_created'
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

    // Scopes
    public function scopeByLokasi($query, $lokasiId = null)
    {
        if ($lokasiId) {
            return $query->where('lokasi_id', $lokasiId);
        }

        $user = auth()->user();
        if ($user && $user->id_lokasi) {
            return $query->where('lokasi_id', $user->id_lokasi);
        }

        return $query;
    }

    public function scopeInStock($query)
    {
        return $query->where('quantity', '>', 0);
    }

    public function scopeLowStock($query)
    {
        return $query->whereRaw('quantity <= min_stock');
    }

    public function scopeOutOfStock($query)
    {
        return $query->where('quantity', '<=', 0);
    }

    // Helper Methods
    public function isInStock()
    {
        return $this->quantity > 0;
    }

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
            return 'in_stock';
        }
    }

    public function getStockStatusLabelAttribute()
    {
        $labels = [
            'out_of_stock' => 'Out of Stock',
            'low_stock' => 'Low Stock',
            'in_stock' => 'In Stock'
        ];

        return $labels[$this->stock_status] ?? 'Unknown';
    }

    public function getStockStatusBadgeClassAttribute()
    {
        $classes = [
            'out_of_stock' => 'badge-light-danger',
            'low_stock' => 'badge-light-warning',
            'in_stock' => 'badge-light-success'
        ];

        return $classes[$this->stock_status] ?? 'badge-light-secondary';
    }

    // Stock Management Methods
    public function addStock($quantity, $keterangan = null)
    {
        $this->quantity += $quantity;
        $this->updated_by = auth()->id();
        $this->save();

        $logMessage = $keterangan ? "Added {$quantity} stock to inventory: {$keterangan}" : "Added {$quantity} stock to inventory";

        activity()
            ->performedOn($this)
            ->log($logMessage);

        return $this;
    }

    public function reduceStock($quantity, $keterangan = null)
    {
        if ($this->quantity < $quantity) {
            throw new \Exception("Insufficient stock. Available: {$this->quantity}, Requested: {$quantity}");
        }

        $this->quantity -= $quantity;
        $this->updated_by = auth()->id();
        $this->save();

        $logMessage = $keterangan ? "Reduced {$quantity} stock from inventory: {$keterangan}" : "Reduced {$quantity} stock from inventory";

        activity()
            ->performedOn($this)
            ->log($logMessage);

        return $this;
    }

    public function setStock($quantity)
    {
        $oldQuantity = $this->quantity;
        $this->quantity = $quantity;
        $this->updated_by = auth()->id();
        $this->save();

        $difference = $quantity - $oldQuantity;
        $action = $difference > 0 ? "Added {$difference}" : "Reduced " . abs($difference);

        activity()
            ->performedOn($this)
            ->log("{$action} stock to inventory");

        return $this;
    }
}
