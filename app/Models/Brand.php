<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_brand',
        'keterangan',
    ];

    /**
     * Set the nama_brand attribute to uppercase.
     */
    public function setNamaBrandAttribute($value)
    {
        $this->attributes['nama_brand'] = strtoupper($value);
    }
}
