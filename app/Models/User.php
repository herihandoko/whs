<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'jabatan',
        'jabatan_id',
        'id_lokasi',
        'is_attn',
        'signature',
        'avatar',
        'phone',
        'alamat'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_attn' => 'boolean',
    ];

    public function lokasi()
    {
        return $this->belongsTo(MasterDataLokasi::class, 'id_lokasi');
    }

    public function jabatan()
    {
        return $this->belongsTo(MasterJabatan::class, 'jabatan_id');
    }

    /**
     * Get jabatan name (from relationship or old field)
     */
    public function getJabatanNameAttribute()
    {
        // Jika jabatan_id ada dan relasi sudah dimuat serta object
        if ($this->jabatan_id && $this->relationLoaded('jabatan') && is_object($this->jabatan) && isset($this->jabatan->nama_jabatan)) {
            return $this->jabatan->nama_jabatan;
        }
        // Jika jabatan_id ada, coba ambil dari master
        if ($this->jabatan_id) {
            $jabatan = MasterJabatan::find($this->jabatan_id);
            if ($jabatan && isset($jabatan->nama_jabatan)) {
                return $jabatan->nama_jabatan;
            }
        }
        // Jika field jabatan lama berupa string
        if (isset($this->attributes['jabatan']) && is_string($this->attributes['jabatan']) && !empty($this->attributes['jabatan'])) {
            return $this->attributes['jabatan'];
        }
        // Fallback
        return '-';
    }

    /**
     * Get the entity's notifications.
     */
    public function notifications()
    {
        return $this->morphMany(\App\Models\Notification::class, 'notifiable')->orderBy('created_at', 'desc');
    }
}
