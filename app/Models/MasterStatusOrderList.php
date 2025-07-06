<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class MasterStatusOrderList extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'master_status_order_list';
    
    protected $fillable = [
        'status_name',
        'description',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected static $logAttributes = ['*'];
    protected static $logName = 'master_status_order_list';
    protected static $logOnlyDirty = true;

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deletedBy()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('master_status_order_list');
    }

    /**
     * Set the status_name attribute to uppercase.
     */
    public function setStatusNameAttribute($value)
    {
        $this->attributes['status_name'] = strtoupper($value);
    }
} 