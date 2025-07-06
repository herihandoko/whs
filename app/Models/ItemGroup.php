<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class ItemGroup extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'item_groups';
    
    protected $fillable = [
        'name',
        'description',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected $dates = ['deleted_at'];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('item_groups');
    }

    // Relasi dengan item group items
    public function items()
    {
        return $this->hasMany(ItemGroupItem::class, 'item_group_id');
    }

    // Relasi dengan spareparts melalui item group items
    public function spareparts()
    {
        return $this->belongsToMany(Sparepart::class, 'item_group_items', 'item_group_id', 'sparepart_id')
                    ->withPivot('is_default')
                    ->withTimestamps();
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
        $query->when($filters['name'] ?? false, function ($query, $name) {
            return $query->where('name', 'like', '%' . $name . '%');
        });

        $query->when($filters['description'] ?? false, function ($query, $description) {
            return $query->where('description', 'like', '%' . $description . '%');
        });
    }

    /**
     * Set the name attribute to uppercase.
     */
    public function setNameAttribute($value)
    {
        $this->attributes['name'] = strtoupper($value);
    }
}
