<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Permission;

class PermissionGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'display_name',
        'description',
        'icon',
        'sort_order'
    ];

    public function permissions()
    {
        return $this->hasMany(Permission::class, 'group_id');
    }

    public function getPermissionsByGroup()
    {
        return Permission::where('group_id', $this->id)->get();
    }
}
