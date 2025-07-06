<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class ItemGroupItem extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'item_group_items';
    
    protected $fillable = [
        'item_group_id',
        'sparepart_id',
        'is_default',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('item_group_items');
    }

    // Relasi dengan item group
    public function itemGroup()
    {
        return $this->belongsTo(ItemGroup::class, 'item_group_id');
    }

    // Relasi dengan sparepart
    public function sparepart()
    {
        return $this->belongsTo(Sparepart::class, 'sparepart_id');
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
}
