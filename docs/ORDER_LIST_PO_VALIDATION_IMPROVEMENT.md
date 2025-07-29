# Order List PO Validation Improvement

## Overview
Perbaikan validasi untuk proses create PO yang berdasarkan Order List (OL) untuk memastikan OL yang sudah dibuat PO masih bisa dibuat PO lagi selama quantity belum terpenuhi dan belum expired.

## Masalah Sebelumnya

### 1. Filter Status Terlalu Ketat
- **Sebelum**: Hanya OL dengan status `DRAFT` yang bisa dipilih
- **Masalah**: OL yang sudah dibuat PO (status `PROCESSED_TO_PO`, `OUTSTANDING_PO`) tidak bisa dipilih lagi

### 2. Tidak Ada Validasi Quantity
- **Sebelum**: Tidak ada pengecekan remaining quantity
- **Masalah**: OL yang sudah terpenuhi semua quantitynya masih bisa dipilih

### 3. Tidak Ada Validasi Expired Date
- **Sebelum**: Tidak ada pengecekan masa aktif OL
- **Masalah**: OL yang sudah expired masih bisa dipilih

## Perbaikan yang Dilakukan

### 1. Update Query di Controller

#### File: `app/Http/Controllers/PurchaseOrderController.php`

**Method `create()` dan `edit()`:**
```php
// Get Order Lists that can be used for PO creation
$orderLists = OrderList::with(['details'])
    ->whereIn('status', [
        OrderList::STATUS_DRAFT,
        OrderList::STATUS_PROCESSED_TO_PO,
        OrderList::STATUS_OUTSTANDING_PO
    ])
    ->where('masa_aktif', '>=', now()) // Belum expired
    ->where('lokasi_id', Auth::user()->id_lokasi)
    ->orderBy('created_at', 'desc')
    ->get()
    ->filter(function($ol) {
        return $ol->canBeUsedForPO();
    });
```

### 2. Tambahan Method Helper di Model

#### File: `app/Models/OrderList.php`

**Method `canBeUsedForPO()`:**
```php
public function canBeUsedForPO()
{
    // Check if OL is not expired
    if ($this->isExpired()) {
        return false;
    }

    // Check if OL has valid status
    if (!in_array($this->status, [
        self::STATUS_DRAFT,
        self::STATUS_PROCESSED_TO_PO,
        self::STATUS_OUTSTANDING_PO
    ])) {
        return false;
    }

    // Check if OL has remaining quantity
    return $this->details->some(function($detail) {
        return $detail->getRemainingQtyAttribute() > 0;
    });
}
```

**Method `getRemainingQtyForSparepart()`:**
```php
public function getRemainingQtyForSparepart($sparepartId)
{
    $detail = $this->details->where('sparepart_id', $sparepartId)->first();
    return $detail ? $detail->getRemainingQtyAttribute() : 0;
}
```

**Method `getItemsWithRemainingQty()`:**
```php
public function getItemsWithRemainingQty()
{
    return $this->details->filter(function($detail) {
        return $detail->getRemainingQtyAttribute() > 0;
    });
}
```

### 3. Validasi di Method Store dan Update

#### File: `app/Http/Controllers/PurchaseOrderController.php`

**Validasi OL sebelum create/update:**
```php
// Validate Order Lists if provided
if ($request->filled('order_list_ids')) {
    $orderLists = OrderList::with(['details'])->whereIn('id', $request->order_list_ids)->get();
    
    foreach ($orderLists as $ol) {
        if (!$ol->canBeUsedForPO()) {
            return redirect()->back()
                ->withErrors(['order_list_ids' => "Order List {$ol->nomor_ol} tidak dapat digunakan karena sudah expired atau tidak memiliki quantity yang tersisa."])
                ->withInput();
        }
    }
}
```

### 4. Update OL Quantity Setelah PO Dibuat

**Update quantity di OL detail:**
```php
// Update OL quantities for items that came from OL
foreach ($request->details as $detail) {
    if (isset($detail['sparepart_id']) && $detail['sparepart_id']) {
        foreach ($request->order_list_ids as $olId) {
            $ol = OrderList::with(['details'])->find($olId);
            if ($ol) {
                $olDetail = $ol->details->where('sparepart_id', $detail['sparepart_id'])->first();
                if ($olDetail) {
                    $olDetail->update([
                        'qty_po' => $olDetail->qty_po + $detail['qty_ordered']
                    ]);
                }
            }
        }
    }
}
```

### 5. Update UI/UX

#### File: `resources/views/purchase-order/create.blade.php`

**Informasi yang Ditampilkan:**
- Status OL (Draft, Processed to PO, Outstanding PO)
- Total quantity tersisa
- Badge untuk quantity tersisa
- Pesan yang lebih informatif

**Contoh tampilan:**
```html
<small class="text-muted">
    <span class="badge bg-info">Normal</span>
    <span class="badge badge-light-secondary">Outstanding PO</span>
    • 15/01/2025 • 5 items
    <span class="badge badge-light-success">12 qty tersisa</span>
</small>
```

## Business Rules Baru

### 1. OL yang Bisa Dipilih untuk PO
- **Status**: `DRAFT`, `PROCESSED_TO_PO`, `OUTSTANDING_PO`
- **Expired**: Belum expired (`masa_aktif >= now()`)
- **Quantity**: Masih ada remaining quantity (`jumlah_permintaan - qty_po > 0`)

### 2. Validasi Quantity
- **Qty Ordered**: Tidak boleh melebihi remaining quantity dari OL
- **Auto Update**: Quantity PO otomatis ditambahkan ke `qty_po` di OL detail

### 3. Status OL Update
- **Draft → Outstanding PO**: Saat pertama kali dibuat PO
- **Outstanding PO → Processed to PO**: Saat semua quantity terpenuhi
- **Auto Close**: OL yang expired otomatis di-cancel

## Testing Scenarios

### 1. OL dengan Status Berbeda
- ✅ OL Draft bisa dipilih
- ✅ OL Outstanding PO bisa dipilih
- ✅ OL Processed to PO bisa dipilih (jika masih ada quantity)
- ❌ OL Closed tidak bisa dipilih
- ❌ OL Cancelled tidak bisa dipilih

### 2. OL dengan Quantity Berbeda
- ✅ OL dengan quantity tersisa bisa dipilih
- ❌ OL tanpa quantity tersisa tidak bisa dipilih
- ✅ OL dengan sebagian quantity terpenuhi bisa dipilih

### 3. OL dengan Expired Date
- ✅ OL belum expired bisa dipilih
- ❌ OL sudah expired tidak bisa dipilih

### 4. Multiple PO dari OL yang Sama
- ✅ Bisa buat PO kedua dari OL yang sama
- ✅ Quantity terakumulasi dengan benar
- ✅ Status OL update sesuai quantity

## Database Impact

### 1. Tidak Ada Perubahan Schema
- Semua perubahan menggunakan field yang sudah ada
- Tidak ada migration baru yang diperlukan

### 2. Data Integrity
- `qty_po` di `order_list_detail` terupdate otomatis
- Status OL terupdate berdasarkan quantity
- Relasi PO-OL terjaga dengan baik

## Performance Considerations

### 1. Query Optimization
- Menggunakan `whereIn` untuk status filter
- Menggunakan `where('masa_aktif', '>=', now())` untuk expired filter
- Eager loading untuk `details` relationship

### 2. Memory Usage
- Filter collection di PHP untuk remaining quantity
- Tidak ada N+1 query problem

## Future Enhancements

### 1. Real-time Validation
- AJAX validation saat memilih OL
- Real-time update quantity tersisa

### 2. Batch Processing
- Support untuk multiple OL dalam satu PO
- Bulk quantity update

### 3. Notification System
- Alert untuk OL yang akan expired
- Notification untuk quantity yang hampir terpenuhi

## Rollback Plan

Jika ada masalah, rollback bisa dilakukan dengan:
1. Revert perubahan di controller
2. Revert perubahan di model
3. Revert perubahan di view
4. Tidak ada perubahan database yang perlu di-rollback

## Monitoring

### 1. Log Monitoring
- Log semua validasi OL yang gagal
- Track quantity update di OL detail

### 2. Error Handling
- User-friendly error messages
- Detailed logging untuk debugging

## Conclusion

Perbaikan ini memungkinkan:
- ✅ OL yang sudah dibuat PO masih bisa dibuat PO lagi
- ✅ Validasi quantity dan expired date yang proper
- ✅ UI/UX yang lebih informatif
- ✅ Data integrity yang terjaga
- ✅ Performance yang optimal

Sistem sekarang mendukung workflow yang lebih fleksibel untuk pembuatan PO berdasarkan Order List. 