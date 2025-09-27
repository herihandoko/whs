# Stock Management Permissions

## Overview
Permission untuk Stock Management telah ditambahkan ke sistem WMS untuk mengatur akses ke fitur stock management.

## Permissions yang Ditambahkan

### Stock Management Permissions
- `view_stock_management` - Melihat halaman stock management
- `create_stock_management` - Membuat stock management baru
- `edit_stock_management` - Mengedit stock management
- `delete_stock_management` - Menghapus stock management

## Role Assignments

### Super Admin
- ✅ view_stock_management
- ✅ create_stock_management
- ✅ edit_stock_management
- ✅ delete_stock_management

### Admin
- ✅ view_stock_management
- ✅ create_stock_management
- ✅ edit_stock_management
- ✅ delete_stock_management

### Manager
- ✅ view_stock_management
- ✅ create_stock_management
- ✅ edit_stock_management
- ✅ delete_stock_management

### Supervisor
- ✅ view_stock_management
- ✅ create_stock_management
- ✅ edit_stock_management
- ❌ delete_stock_management

### Site
- ✅ view_stock_management
- ✅ create_stock_management
- ✅ edit_stock_management
- ❌ delete_stock_management

### Staff Request
- ✅ view_stock_management
- ✅ create_stock_management
- ✅ edit_stock_management
- ❌ delete_stock_management

## Implementation

### Files Created/Modified
1. **StockManagementPermissionSeeder.php** - Seeder untuk menambahkan permission stock management
2. **PermissionGroupSeeder.php** - Updated untuk menambahkan stock management ke group inventory
3. **DatabaseSeeder.php** - Updated untuk memanggil StockManagementPermissionSeeder

### Database Changes
- 4 permission baru ditambahkan ke tabel `permissions`
- Permission diberikan ke 6 role yang sesuai
- Permission ditambahkan ke group `inventory`

## Usage

Untuk menggunakan permission ini di controller atau view:

```php
// In Controller
if (!auth()->user()->can('view_stock_management')) {
    abort(403, 'Unauthorized access');
}

// In Blade View
@can('view_stock_management')
    <!-- Stock Management content -->
@endcan

@can('create_stock_management')
    <a href="{{ route('stock-management.create') }}">Create New</a>
@endcan
```

## Running the Seeder

Permission sudah dijalankan dan tersimpan di database. Jika perlu menjalankan ulang:

```bash
php artisan db:seed --class=StockManagementPermissionSeeder
```

## Notes
- Permission ini mengikuti pola naming convention yang sama dengan permission lainnya
- Stock management permission dikelompokkan dalam group `inventory`
- Role `supervisor`, `site`, dan `staff-request` tidak memiliki permission `delete_stock_management` untuk keamanan
