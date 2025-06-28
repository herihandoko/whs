# Permission Model Fix Documentation

## Problem
Error: "Call to undefined relationship [group] on model [Spatie\Permission\Models\Permission]."

## Root Cause
Model `Permission` dari package Spatie tidak memiliki relasi `group` yang kita definisikan di controller dan view.

## Solution
Membuat model `Permission` custom yang extends dari Spatie Permission model dan menambahkan relasi `group`.

## Changes Made

### 1. Created Custom Permission Model
**File**: `app/Models/Permission.php`

```php
<?php

namespace App\Models;

use Spatie\Permission\Models\Permission as SpatiePermission;

class Permission extends SpatiePermission
{
    public function group()
    {
        return $this->belongsTo(PermissionGroup::class, 'group_id');
    }
}
```

### 2. Updated Controllers
Mengupdate semua controller yang menggunakan model Permission untuk menggunakan model custom:

- `app/Http/Controllers/PermissionController.php`
- `app/Http/Controllers/RoleController.php`
- `app/Http/Controllers/PermissionGroupController.php`

**Change**: 
```php
// Before
use Spatie\Permission\Models\Permission;

// After  
use App\Models\Permission;
```

### 3. Updated Models
Mengupdate model PermissionGroup untuk menggunakan model Permission custom:

**File**: `app/Models/PermissionGroup.php`

```php
// Before
use Spatie\Permission\Models\Permission;

// After
use App\Models\Permission;
```

### 4. Updated Seeders
Mengupdate seeder yang menggunakan model Permission:

- `database/seeders/PermissionGroupSeeder.php`
- `database/seeders/PermissionSeeder.php`
- `database/seeders/RoleAndPermissionSeeder.php`

**Change**:
```php
// Before
use Spatie\Permission\Models\Permission;

// After
use App\Models\Permission;
```

## How It Works

1. **Custom Model**: Model `App\Models\Permission` extends dari `Spatie\Permission\Models\Permission`
2. **Group Relation**: Menambahkan relasi `group()` yang merujuk ke `PermissionGroup` model
3. **Backward Compatibility**: Semua fungsi dari Spatie Permission tetap berfungsi
4. **Additional Features**: Sekarang bisa mengakses `$permission->group` untuk mendapatkan group permission

## Usage Examples

### In Controllers
```php
$permissions = Permission::with('group')->get();

foreach($permissions as $permission) {
    echo $permission->group->display_name; // Works now!
}
```

### In Views
```php
@foreach($permissions as $permission)
    {{ $permission->group ? $permission->group->display_name : 'Unassigned' }}
@endforeach
```

### In Seeders
```php
Permission::whereIn('name', $permissions)->update(['group_id' => $group->id]);
```

## Benefits

1. **Fixed Error**: Relasi `group` sekarang tersedia
2. **Maintains Compatibility**: Semua fitur Spatie Permission tetap berfungsi
3. **Clean Code**: Relasi didefinisikan dengan jelas di model
4. **Type Safety**: IDE dapat memberikan autocomplete untuk relasi group

## Testing

Setelah perubahan, halaman `/permissions` seharusnya bisa diakses tanpa error dan menampilkan permission yang dikelompokkan berdasarkan group.

## Notes

- Semua permission yang sudah ada tetap berfungsi
- Relasi `group` hanya tersedia jika permission memiliki `group_id`
- Permission tanpa `group_id` akan menampilkan "Unassigned" di view 