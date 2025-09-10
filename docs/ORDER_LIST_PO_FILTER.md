# Order List PO Filter

## Overview
Fitur ini menambahkan filter untuk Purchase Order (PO) di halaman List Order List, memungkinkan user untuk mencari Order List berdasarkan nomor PO yang terkait.

## Fitur yang Ditambahkan

### 1. Filter Field
- **Field "Nomor PO"** di halaman filter Order List
- **Autocomplete functionality** untuk memudahkan pencarian nomor PO
- **Search by PO number atau supplier name**

### 2. Backend Logic
- **Filter logic** di `OrderListController@index` method
- **Dual relationship check**:
  - `purchaseOrders` relationship (many-to-many)
  - `poItems` relationship (one-to-many)
- **Data collection** untuk autocomplete dari kedua relasi

### 3. Frontend Enhancement
- **Autocomplete input** dengan jQuery UI
- **Real-time search** dengan minimum 3 karakter
- **Display format**: `PO-001 - Supplier Name`

## Alur Kerja

1. User mengetik minimal 3 karakter di field "Nomor PO"
2. Sistem menampilkan dropdown dengan PO yang cocok
3. User memilih PO dari dropdown atau mengetik manual
4. Sistem melakukan filter Order List berdasarkan:
   - PO yang terkait melalui `purchaseOrders` relationship
   - PO yang terkait melalui `poItems` relationship
5. Hasil filter ditampilkan di tabel Order List

## Technical Implementation

### Controller Changes
```php
// Apply PO filter
if ($request->filled('nomor_po')) {
    $query->where(function($q) use ($request) {
        // Check in purchaseOrders relationship
        $q->whereHas('purchaseOrders', function($subQ) use ($request) {
            $subQ->where('nomor_po', 'like', '%' . $request->nomor_po . '%');
        })
        // Check in poItems relationship
        ->orWhereHas('poItems', function($subQ) use ($request) {
            $subQ->where('nomor_po', 'like', '%' . $request->nomor_po . '%');
        });
    });
}
```

### Data Collection
```php
// Get POs from purchaseOrders relationship
$purchaseOrderPos = DB::table('purchase_order_order_list')
    ->join('purchase_orders', 'purchase_order_order_list.purchase_order_id', '=', 'purchase_orders.id')
    ->select('purchase_orders.nomor_po', 'purchase_orders.supplier_name')
    ->distinct()
    ->get();

// Get POs from poItems relationship
$poItemPos = DB::table('order_list_po')
    ->select('nomor_po', 'supplier_name')
    ->distinct()
    ->get();

// Combine and deduplicate
$pos = $purchaseOrderPos->concat($poItemPos)
    ->unique('nomor_po')
    ->values();
```

### Frontend JavaScript
```javascript
// Initialize autocomplete for Nomor PO
$('input[name="nomor_po"]').autocomplete({
    source: function(request, response) {
        const term = request.term.toLowerCase();
        if (term.length < 3) {
            response([]);
            return;
        }
        
        const matches = pos.filter(po => 
            po.nomor_po.toLowerCase().includes(term) ||
            (po.supplier_name && po.supplier_name.toLowerCase().includes(term))
        ).map(po => ({
            label: `${po.nomor_po}${po.supplier_name ? ' - ' + po.supplier_name : ''}`,
            value: po.nomor_po
        }));
        
        response(matches.slice(0, 10)); // Limit to 10 results
    },
    minLength: 3,
    delay: 300,
    autoFocus: true
});
```

## File yang Dimodifikasi
- `resources/views/order-list/filter.blade.php` - Menambahkan field filter PO dan JavaScript autocomplete
- `app/Http/Controllers/OrderListController.php` - Menambahkan logika filter dan data collection

## Testing
Untuk menguji fitur ini:
1. Buka halaman Order List
2. Di bagian filter, ketik minimal 3 karakter di field "Nomor PO"
3. Pilih PO dari dropdown atau ketik manual
4. Klik "Cari" - seharusnya menampilkan Order List yang terkait dengan PO tersebut
5. Test dengan berbagai nomor PO untuk memastikan filter bekerja dengan benar

## Benefits
- **Improved searchability** - User dapat dengan mudah mencari Order List berdasarkan PO
- **Better user experience** - Autocomplete memudahkan pencarian
- **Comprehensive coverage** - Mencakup kedua relasi PO (purchaseOrders dan poItems)
- **Performance optimized** - Limit hasil autocomplete dan menggunakan index database
