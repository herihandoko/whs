# Purchase Order OrderList Fix

## Overview
Memperbaiki masalah tampilan Order List (OL) number pada halaman print PDF Purchase Order dengan mengload relasi `orderLists` yang benar dan menampilkan data yang sesuai.

## Problem
`{{ $purchaseOrder->orderList->nomor_ol ?? '' }}` tidak muncul karena:
1. Relasi `orderList` tidak di-load dalam query
2. Relasi yang benar adalah `orderLists` (plural) bukan `orderList` (singular)
3. Ini adalah `belongsToMany` relationship, bukan `belongsTo`

## Changes Made

### 1. Controller Update
**File:** `app/Http/Controllers/PurchaseOrderController.php`

#### Load OrderLists Relationship
Menambahkan `orderLists` ke eager loading dalam kedua method print:

```php
// Before
$purchaseOrder = PurchaseOrder::with(['details.sparepart', 'supplier', 'creator', 'approver', 'acknowledger', 'lokasi'])->findOrFail($id);

// After
$purchaseOrder = PurchaseOrder::with(['details.sparepart', 'supplier', 'creator', 'approver', 'acknowledger', 'lokasi', 'orderLists'])->findOrFail($id);
```

#### Updated Methods
- `print($id)` - Method untuk PDF download
- `printBrowser($id)` - Method untuk browser view

### 2. View Update
**File:** `resources/views/purchase-order/print.blade.php` dan `resources/views/purchase-order/print-browser.blade.php`

#### Fix OrderList Display
Menggunakan relasi yang benar dan menampilkan multiple order lists:

```php
<!-- Before -->
@if($purchaseOrder->orderList)
<div style="text-align: right; font-size: 12px; margin-top: 20px; color: #666;">
    OL: {{ $purchaseOrder->orderList->nomor_ol ?? '' }}
</div>
@endif

<!-- After -->
@if($purchaseOrder->orderLists && $purchaseOrder->orderLists->count() > 0)
<div style="text-align: right; font-size: 12px; margin-top: 20px; color: #666;">
    OL: {{ $purchaseOrder->orderLists->pluck('nomor_ol')->implode(', ') }}
</div>
@endif
```

## Relationship Structure

### PurchaseOrder Model
```php
public function orderLists()
{
    return $this->belongsToMany(OrderList::class, 'purchase_order_order_list', 'purchase_order_id', 'order_list_id');
}
```

### Database Structure
- **Table:** `purchase_order_order_list` (pivot table)
- **Columns:** 
  - `purchase_order_id` - Foreign key ke purchase_orders
  - `order_list_id` - Foreign key ke order_lists
- **Relationship:** Many-to-Many (belongsToMany)

## Data Display Logic

### Single Order List
Jika hanya ada 1 Order List:
```
OL: OL-001/2025
```

### Multiple Order Lists
Jika ada beberapa Order Lists:
```
OL: OL-001/2025, OL-002/2025, OL-003/2025
```

### No Order Lists
Jika tidak ada Order Lists:
```
(div tidak ditampilkan)
```

## Benefits

### 1. Correct Data Loading
- **Eager Loading:** Menggunakan eager loading untuk performa yang lebih baik
- **Relationship:** Menggunakan relasi yang benar (orderLists)
- **Data Integrity:** Memastikan data ter-load dengan benar

### 2. Proper Display
- **Multiple OLs:** Menampilkan semua Order Lists yang terkait
- **Comma Separated:** Menggunakan comma untuk memisahkan multiple OLs
- **Conditional Display:** Hanya menampilkan jika ada data

### 3. Better Performance
- **Single Query:** Menggunakan eager loading untuk menghindari N+1 query
- **Efficient Loading:** Load semua relasi dalam satu query

## URL yang Diupdate

### Print PDF
- `https://wms.test/purchase-order/48/print`
- Sekarang menampilkan Order List numbers yang benar

### Browser Print
- `https://wms.test/purchase-order/48/print-browser`
- Layout yang konsisten dengan PDF

## Technical Notes

- Menggunakan `belongsToMany` relationship yang benar
- Eager loading untuk performa yang optimal
- Conditional rendering untuk menghindari error
- Comma-separated display untuk multiple OLs
- Clear cache setelah perubahan untuk memastikan update diterapkan

## Troubleshooting

### Jika masih tidak muncul:
1. **Check Database:** Pastikan ada data di tabel `purchase_order_order_list`
2. **Verify Relationship:** Pastikan relasi `orderLists` terdefinisi dengan benar
3. **Check Data:** Pastikan Order Lists memiliki `nomor_ol` yang valid
4. **Clear Cache:** Clear view cache setelah perubahan
5. **Debug Query:** Cek query yang dijalankan dengan `dd($purchaseOrder->orderLists)`
