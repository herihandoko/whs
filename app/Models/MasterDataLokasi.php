<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use App\Traits\HasSync;

class MasterDataLokasi extends Model
{
    use HasFactory, SoftDeletes, LogsActivity, HasSync;

    protected $table = 'master_data_lokasi';

    protected $fillable = [
        'lokasi_nama',
        'lokasi_initial',
        'lokasi_kota',
        'kode_pos',
        'lokasi_alamat',
        'lokasi_provinsi',
        'lokasi_negara',
        'lokasi_telepon',
        'lokasi_email',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at_sync',
        'updated_at_sync',
        'sync_status',
        'sync_hash',
        'is_offline_created'
    ];

    protected $dates = ['deleted_at'];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('master_data_lokasi');
    }

    /**
     * Get the roles that have access to this location.
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_locations', 'location_id', 'role_id');
    }

    // Relasi dengan user yang membuat data
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Relasi dengan user yang mengupdate data
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Relasi dengan user yang menghapus data
    public function deleter()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    // Scope untuk filter
    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['lokasi_nama'] ?? false, function ($query, $lokasi_nama) {
            return $query->where('lokasi_nama', 'like', '%' . $lokasi_nama . '%');
        });

        $query->when($filters['lokasi_kota'] ?? false, function ($query, $lokasi_kota) {
            return $query->where('lokasi_kota', 'like', '%' . $lokasi_kota . '%');
        });

        $query->when($filters['lokasi_provinsi'] ?? false, function ($query, $lokasi_provinsi) {
            return $query->where('lokasi_provinsi', 'like', '%' . $lokasi_provinsi . '%');
        });

        $query->when($filters['lokasi_negara'] ?? false, function ($query, $lokasi_negara) {
            return $query->where('lokasi_negara', 'like', '%' . $lokasi_negara . '%');
        });

        $query->when($filters['lokasi_kode_pos'] ?? false, function ($query, $lokasi_kode_pos) {
            return $query->where('lokasi_kode_pos', 'like', '%' . $lokasi_kode_pos . '%');
        });

        $query->when($filters['lokasi_telepon'] ?? false, function ($query, $lokasi_telepon) {
            return $query->where('lokasi_telepon', 'like', '%' . $lokasi_telepon . '%');
        });

        $query->when($filters['lokasi_email'] ?? false, function ($query, $lokasi_email) {
            return $query->where('lokasi_email', 'like', '%' . $lokasi_email . '%');
        });
    }

    /**
     * Set the lokasi_nama attribute to uppercase.
     */
    public function setLokasiNamaAttribute($value)
    {
        $this->attributes['lokasi_nama'] = strtoupper($value);
    }

    /**
     * Set the lokasi_initial attribute to uppercase.
     */
    public function setLokasiInitialAttribute($value)
    {
        $this->attributes['lokasi_initial'] = strtoupper($value);
    }
}
