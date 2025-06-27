<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Carbon\Carbon;

class OrderList extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'order_list';
    
    protected $fillable = [
        'nomor_ol',
        'unit_code',
        'unit_name',
        'serial_number',
        'category',
        'status',
        'tanggal_ol',
        'masa_aktif',
        'keterangan',
        'cancelled_reason',
        'lokasi_id',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected $casts = [
        'tanggal_ol' => 'date',
        'masa_aktif' => 'date',
    ];

    // Status Constants
    const STATUS_DRAFT = 'draft';
    const STATUS_SUBMITTED = 'submitted';
    const STATUS_PROCESSED_TO_PO = 'processed_to_po';
    const STATUS_OUTSTANDING_PO = 'outstanding_po';
    const STATUS_CLOSED = 'closed';
    const STATUS_CANCELLED = 'cancelled';

    // Category Constants
    const CATEGORY_URGENT = 'urgent';
    const CATEGORY_NORMAL = 'normal';

    // Status Labels
    public static function getStatusLabels()
    {
        return [
            self::STATUS_DRAFT => 'Draft',
            self::STATUS_SUBMITTED => 'Submitted',
            self::STATUS_PROCESSED_TO_PO => 'Processed to PO',
            self::STATUS_OUTSTANDING_PO => 'Outstanding PO',
            self::STATUS_CLOSED => 'Closed',
            self::STATUS_CANCELLED => 'Cancelled',
        ];
    }

    // Category Labels
    public static function getCategoryLabels()
    {
        return [
            self::CATEGORY_URGENT => 'Urgent',
            self::CATEGORY_NORMAL => 'Normal',
        ];
    }

    // Get Status Label
    public function getStatusLabelAttribute()
    {
        return self::getStatusLabels()[$this->status] ?? $this->status;
    }

    // Get Category Label
    public function getCategoryLabelAttribute()
    {
        return self::getCategoryLabels()[$this->category] ?? $this->category;
    }

    // Status Badge Classes
    public function getStatusBadgeClassAttribute()
    {
        $classes = [
            self::STATUS_DRAFT => 'badge-light-secondary',
            self::STATUS_SUBMITTED => 'badge-light-info',
            self::STATUS_PROCESSED_TO_PO => 'badge-light-success',
            self::STATUS_OUTSTANDING_PO => 'badge-light-warning',
            self::STATUS_CLOSED => 'badge-light-primary',
            self::STATUS_CANCELLED => 'badge-light-danger',
        ];

        return $classes[$this->status] ?? 'badge-light-secondary';
    }

    // Category Badge Classes
    public function getCategoryBadgeClassAttribute()
    {
        $classes = [
            self::CATEGORY_URGENT => 'badge-light-danger',
            self::CATEGORY_NORMAL => 'badge-light-info',
        ];

        return $classes[$this->category] ?? 'badge-light-secondary';
    }

    // Relationships
    public function details()
    {
        return $this->hasMany(OrderListDetail::class, 'order_list_id');
    }

    public function lokasi()
    {
        return $this->belongsTo(MasterDataLokasi::class, 'lokasi_id');
    }

    public function workOrders()
    {
        return $this->belongsToMany(PermohonanBarang::class, 'order_list_work_order', 'order_list_id', 'permohonan_barang_id');
    }

    public function poItems()
    {
        return $this->hasMany(OrderListPo::class, 'order_list_id');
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
                'nomor_ol',
                'unit_code',
                'unit_name',
                'serial_number',
                'category',
                'status',
                'tanggal_ol',
                'masa_aktif',
                'keterangan',
                'cancelled_reason'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // Generate OL Number
    public static function generateOLNumber()
    {
        $year = date('y');
        $lastOL = self::whereYear('created_at', date('Y'))
                      ->orderBy('id', 'desc')
                      ->first();
        
        $sequence = $lastOL ? intval(substr($lastOL->nomor_ol, 0, 4)) + 1 : 1;
        
        return sprintf('%04d/OL-ADG/%s', $sequence, $year);
    }

    // Check if OL is expired
    public function isExpired()
    {
        return $this->masa_aktif && $this->masa_aktif->isPast();
    }

    // Check if OL can be cancelled
    public function canBeCancelled()
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_SUBMITTED, self::STATUS_OUTSTANDING_PO]);
    }

    // Check if OL can be submitted
    public function canBeSubmitted()
    {
        return $this->status === self::STATUS_DRAFT;
    }

    // Check if OL can be closed
    public function canBeClosed()
    {
        return in_array($this->status, [self::STATUS_PROCESSED_TO_PO, self::STATUS_OUTSTANDING_PO]);
    }

    // Auto close expired OLs
    public static function closeExpiredOLs()
    {
        $expiredOLs = self::where('masa_aktif', '<', now())
                          ->whereIn('status', [self::STATUS_DRAFT, self::STATUS_SUBMITTED])
                          ->get();

        foreach ($expiredOLs as $ol) {
            $ol->update([
                'status' => self::STATUS_CLOSED,
                'keterangan' => 'Auto closed due to expiration'
            ]);
        }

        return $expiredOLs->count();
    }

    // Scopes
    public function scopeDraft($query)
    {
        return $query->where('status', self::STATUS_DRAFT);
    }

    public function scopeSubmitted($query)
    {
        return $query->where('status', self::STATUS_SUBMITTED);
    }

    public function scopeProcessedToPo($query)
    {
        return $query->where('status', self::STATUS_PROCESSED_TO_PO);
    }

    public function scopeOutstandingPo($query)
    {
        return $query->where('status', self::STATUS_OUTSTANDING_PO);
    }

    public function scopeClosed($query)
    {
        return $query->where('status', self::STATUS_CLOSED);
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', self::STATUS_CANCELLED);
    }

    public function scopeUrgent($query)
    {
        return $query->where('category', self::CATEGORY_URGENT);
    }

    public function scopeNormal($query)
    {
        return $query->where('category', self::CATEGORY_NORMAL);
    }

    public function scopeByUnitCode($query, $unitCode)
    {
        return $query->where('unit_code', $unitCode);
    }

    public function scopeByLokasi($query)
    {
        return $query->where('lokasi_id', auth()->user()->id_lokasi);
    }
} 