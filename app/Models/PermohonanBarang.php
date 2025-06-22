<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class PermohonanBarang extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'permohonan_barang';
    
    protected $fillable = [
        'tanggal_periode',
        'keperluan',
        'periode_bulan',
        'nomor_permohonan',
        'requested_by',
        'requested_at',
        'acknowledged_by',
        'acknowledged_at',
        'approved_by',
        'approved_at',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected $casts = [
        'tanggal_periode' => 'date',
        'requested_at' => 'datetime',
        'acknowledged_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    // Relationships
    public function details()
    {
        return $this->hasMany(PermohonanBarangDetail::class, 'permohonan_id');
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
                'tanggal_periode',
                'keperluan',
                'periode_bulan',
                'nomor_permohonan',
                'requested_by',
                'requested_at',
                'acknowledged_by',
                'acknowledged_at',
                'approved_by',
                'approved_at'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // Generate WO Number
    public static function generateWONumber()
    {
        $year = date('y');
        $lastWO = self::whereYear('created_at', date('Y'))
                      ->orderBy('id', 'desc')
                      ->first();
        
        $sequence = $lastWO ? intval(substr($lastWO->nomor_permohonan, 0, 4)) + 1 : 1;
        
        return sprintf('%04d/WO-ADG/%s', $sequence, $year);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->whereNull('approved_by');
    }

    public function scopeApproved($query)
    {
        return $query->whereNotNull('approved_by');
    }

    public function scopeAcknowledged($query)
    {
        return $query->whereNotNull('acknowledged_by');
    }
}
