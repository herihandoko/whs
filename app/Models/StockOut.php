<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockOut extends Model
{
    use HasFactory;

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

    public function canBeApproved()
    {
        return $this->status === self::STATUS_SUBMITTED;
    }

    public function canBeRejected()
    {
        return $this->status === self::STATUS_SUBMITTED;
    }

    public function canBeCancelled()
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_SUBMITTED]);
    }

    public static function getStatusLabels()
    {
        return [
            self::STATUS_DRAFT => 'Draft',
            self::STATUS_SUBMITTED => 'Submitted',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected',
            self::STATUS_CANCELLED => 'Cancelled',
        ];
    }
}
