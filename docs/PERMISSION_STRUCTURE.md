# Permission Structure Documentation

## Overview

Sistem permission telah diperbaiki untuk mengelompokkan permission per menu item, sehingga lebih mudah dipahami dan dikelola.

## Permission Group Structure

### 1. Master Data Group
Permission dalam group "Master Data" dikelompokkan per menu item:

#### Lokasi
- `view_lokasi` - Melihat data lokasi
- `create_lokasi` - Membuat data lokasi baru
- `edit_lokasi` - Mengedit data lokasi
- `delete_lokasi` - Menghapus data lokasi

#### Satuan
- `view_satuan` - Melihat data satuan
- `create_satuan` - Membuat data satuan baru
- `edit_satuan` - Mengedit data satuan
- `delete_satuan` - Menghapus data satuan

#### Unit
- `view_unit` - Melihat data unit
- `create_unit` - Membuat data unit baru
- `edit_unit` - Mengedit data unit
- `delete_unit` - Menghapus data unit

#### Merek
- `view_merek` - Melihat data merek
- `create_merek` - Membuat data merek baru
- `edit_merek` - Mengedit data merek
- `delete_merek` - Menghapus data merek

#### Jenis Barang
- `view_jenis_barang` - Melihat data jenis barang
- `create_jenis_barang` - Membuat data jenis barang baru
- `edit_jenis_barang` - Mengedit data jenis barang
- `delete_jenis_barang` - Menghapus data jenis barang

#### Posisi Barang
- `view_posisi_barang` - Melihat data posisi barang
- `create_posisi_barang` - Membuat data posisi barang baru
- `edit_posisi_barang` - Mengedit data posisi barang
- `delete_posisi_barang` - Menghapus data posisi barang

#### Supplier
- `view_supplier` - Melihat data supplier
- `create_supplier` - Membuat data supplier baru
- `edit_supplier` - Mengedit data supplier
- `delete_supplier` - Menghapus data supplier

#### Status Order
- `view_status_order` - Melihat data status order
- `create_status_order` - Membuat data status order baru
- `edit_status_order` - Mengedit data status order
- `delete_status_order` - Menghapus data status order

#### Jenis Unit
- `view_jenis_unit` - Melihat data jenis unit
- `create_jenis_unit` - Membuat data jenis unit baru
- `edit_jenis_unit` - Mengedit data jenis unit
- `delete_jenis_unit` - Menghapus data jenis unit

#### Biaya Tambahan
- `view_biaya_tambahan` - Melihat data biaya tambahan
- `create_biaya_tambahan` - Membuat data biaya tambahan baru
- `edit_biaya_tambahan` - Mengedit data biaya tambahan
- `delete_biaya_tambahan` - Menghapus data biaya tambahan

#### Kelompok
- `view_kelompok` - Melihat data kelompok
- `create_kelompok` - Membuat data kelompok baru
- `edit_kelompok` - Mengedit data kelompok
- `delete_kelompok` - Menghapus data kelompok

### 2. Other Groups

#### Dashboard
- `view_dashboard` - Melihat dashboard

#### User Management
- `view_users`, `create_users`, `edit_users`, `delete_users`
- `view_roles`, `create_roles`, `edit_roles`, `delete_roles`
- `view_permissions`, `create_permissions`, `edit_permissions`, `delete_permissions`
- `view_karyawan`, `create_karyawan`, `edit_karyawan`, `delete_karyawan`

#### Operations
- `view_work_order`, `create_work_order`, `edit_work_order`, `delete_work_order`
- `acknowledge_work_order`, `approve_work_order`
- `view_order_list`, `create_order_list`, `edit_order_list`, `delete_order_list`
- `submit_order_list`, `cancel_order_list`, `close_order_list`
- `view_purchase_order`, `create_purchase_order`, `edit_purchase_order`
- `acknowledge_purchase_order`, `approve_purchase_order`

#### Inventory
- `view_inventory`, `create_inventory`, `edit_inventory`, `delete_inventory`
- `view_sparepart`, `create_sparepart`, `edit_sparepart`, `delete_sparepart`

#### System
- `view_settings`, `edit_settings`, `manage_configs`
- `view_activities`

## Helper Functions

### parse_permission_name($permissionName)
Mengurai nama permission menjadi action dan menu item.

```php
$parsed = parse_permission_name('view_lokasi');
// Returns: ['action' => 'View', 'menu_item' => 'Lokasi', 'original' => 'view_lokasi']
```

### group_permissions_by_menu($permissions)
Mengelompokkan collection permission berdasarkan menu item.

```php
$menuItems = group_permissions_by_menu($permissions);
// Returns: ['Lokasi' => [Permission1, Permission2, ...], 'Satuan' => [Permission3, ...]]
```

## UI Improvements

### 1. Permission Index Page
- Permission dikelompokkan berdasarkan group dan menu item
- Menampilkan action (View, Create, Edit, Delete) dengan badge
- Filter berdasarkan group dan nama permission

### 2. Role Create/Edit Page
- Permission dikelompokkan per menu item dalam setiap group
- Menu item ditampilkan dengan nama yang jelas
- Action ditampilkan dengan badge berwarna

### 3. Role Index Page (Modal)
- Modal menampilkan permission yang dikelompokkan per menu item
- Lebih mudah memahami permission apa yang dimiliki role

## Benefits

1. **Clarity**: Permission sekarang jelas menunjukkan untuk menu apa
2. **Organization**: Permission dikelompokkan secara logis per menu item
3. **Usability**: Lebih mudah untuk admin mengelola permission
4. **Consistency**: Format yang konsisten di seluruh aplikasi
5. **Maintainability**: Kode lebih mudah dipelihara dengan helper functions

## Migration Notes

Jika ada permission lama yang tidak mengikuti format `action_menu_item`, mereka akan ditampilkan sebagai "Unassigned" group dan perlu dikelompokkan ulang. 