<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_inquiry',
        'tanggal_inquiry',
        'category',
        'keterangan',
        'unit_code',
        'unit_name',
        'serial_number',
        'lokasi_id',
        'created_by'
    ];

    public function details()
    {
        return $this->hasMany(InquiryDetail::class, 'inquiry_id');
    }

    public function suppliers()
    {
        return $this->belongsToMany(\App\Models\MasterSupplier::class, 'inquiry_suppliers', 'inquiry_id', 'supplier_id');
    }

    public function lokasi()
    {
        return $this->belongsTo(\App\Models\MasterDataLokasi::class, 'lokasi_id');
    }

    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    // Generate Inquiry Number
    public static function generateNomorInquiry()
    {
        $year = date('y');
        $month = date('m');
        $currentUser = auth()->user();
        
        // Get user's location initial
        $lokasiInitial = 'ADG'; // Default fallback
        if ($currentUser && $currentUser->id_lokasi) {
            $lokasi = MasterDataLokasi::find($currentUser->id_lokasi);
            if ($lokasi && $lokasi->lokasi_initial) {
                $lokasiInitial = $lokasi->lokasi_initial;
            }
        }
        
        // Get last Inquiry for current year and location
        $lastInquiry = self::whereYear('created_at', date('Y'))
                           ->where('lokasi_id', $currentUser ? $currentUser->id_lokasi : null)
                           ->orderBy('id', 'desc')
                           ->first();
        
        $sequence = 1;
        if ($lastInquiry) {
            // Extract sequence number from existing Inquiry number
            $parts = explode('/', $lastInquiry->nomor_inquiry);
            if (count($parts) >= 1) {
                $sequence = intval($parts[0]) + 1;
            }
        }
        
        return sprintf('%04d/INQ-%s/%s/%s', $sequence, $lokasiInitial, $month, $year);
    }
}
