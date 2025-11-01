<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Traits\HasSync;

class PurchaseOrderBiayaTambahan extends Model
{
    use HasFactory, SoftDeletes, LogsActivity, HasSync;

    protected $table = 'purchase_order_biaya_tambahan';

    protected $fillable = [
        'purchase_order_id',
        'master_biaya_tambahan_id',
        'nama_biaya',
        'nominal',
        'keterangan',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'nominal' => 'float',
    ];

    protected static $logAttributes = ['*'];
    protected static $logName = 'purchase_order_biaya_tambahan';
    protected static $logOnlyDirty = true;

    // Relationships
    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'purchase_order_id');
    }

    public function masterBiayaTambahan()
    {
        return $this->belongsTo(MasterBiayaTambahan::class, 'master_biaya_tambahan_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'purchase_order_id',
                'master_biaya_tambahan_id',
                'nama_biaya',
                'nominal',
                'keterangan'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
