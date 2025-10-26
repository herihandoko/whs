<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasSync;

class StockOutItem extends Model
{
    use HasFactory, HasSync;

    protected $fillable = [
        'stock_out_id',
        'sparepart_id',
        'satuan_id',
        'qty',
        'is_interchange',
        'keterangan',
        'is_offline_created',
        'sync_status',
        'created_at_sync',
        'updated_at_sync',
        'sync_hash'
    ];

    public function stockOut()
    {
        return $this->belongsTo(StockOut::class, 'stock_out_id');
    }

    public function sparepart()
    {
        return $this->belongsTo(Sparepart::class, 'sparepart_id');
    }

    public function satuan()
    {
        return $this->belongsTo(MasterSatuan::class, 'satuan_id');
    }
}
