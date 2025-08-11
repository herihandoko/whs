<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Permission\Models\Role as SpatieRole;
use App\Traits\HasLocations;

class Role extends SpatieRole
{
    use HasFactory, HasLocations;

    protected $fillable = [
        'name',
        'guard_name',
        'display_name',
        'description'
    ];
}
