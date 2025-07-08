<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockOut extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_transaksi',
        'tanggal',
        'kelompok_id',
        'keterangan',
        'created_by',
    ];

    public function items()
    {
        return $this->hasMany(StockOutItem::class, 'stock_out_id');
    }

    public function kelompok()
    {
        return $this->belongsTo(ItemGroup::class, 'kelompok_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
