<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasSync;

class StockOut extends Model
{
    use HasFactory, HasSync;

    // Status constants
    const STATUS_DRAFT = 'draft';
    const STATUS_SUBMITTED = 'submitted';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';
    const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'nomor_transaksi',
        'nomor_barang_keluar',
        'tanggal',
        'unit_id',
        'kelompok_id',
        'lokasi_id',
        'keterangan',
        'status',
        'created_by',
        'is_offline_created',
        'sync_status',
        'created_at_sync',
        'updated_at_sync',
        'sync_hash'
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function items()
    {
        return $this->hasMany(StockOutItem::class, 'stock_out_id');
    }

    public function kelompok()
    {
        return $this->belongsTo(ItemGroup::class, 'kelompok_id');
    }

    public function lokasi()
    {
        return $this->belongsTo(MasterDataLokasi::class, 'lokasi_id');
    }

    public function unit()
    {
        return $this->belongsTo(MasterUnit::class, 'unit_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function canBeSubmitted()
    {
        return $this->status === self::STATUS_DRAFT;
    }

    public function canBeCancelled()
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_APPROVED]);
    }

    public static function getStatusLabels()
    {
        return [
            self::STATUS_DRAFT => 'Draft',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_CANCELLED => 'Cancelled',
        ];
    }
}
