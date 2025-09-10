# Goods Receipt Quantity Validation

## Overview
Fitur ini memastikan bahwa quantity di Goods Receipt (GR) tidak melebihi quantity yang ada di Purchase Order (PO), termasuk untuk case pengiriman partial oleh supplier.

## Fitur yang Sudah Ada

### 1. Validasi di Create (Store Method)
- **Validasi quantity** sudah ada di method `store` untuk mencegah GR baru melebihi quantity PO
- **Perhitungan remaining quantity** dari semua GR yang sudah ada
- **Error message** yang informatif dengan detail item dan nomor PO

### 2. Validasi di Update (Update Method) - **BARU DITAMBAHKAN**
- **Validasi quantity** ditambahkan di method `update` untuk mencegah edit GR melebihi quantity PO
- **Perhitungan remaining quantity** yang mengecualikan GR yang sedang diedit
- **Error message** yang konsisten dengan create method

## Alur Kerja Validasi

### Case: 1 PO diproses menjadi 2x GR (Partial Delivery)

**Contoh:**
- Qty PO = 10
- GR 1 = 5 (berhasil)
- GR 2 = 7 (gagal - melebihi remaining qty)

**Validasi:**
1. **GR 1 (Create)**: 
   - Remaining qty = 10 - 0 = 10
   - Qty GR 1 = 5 ≤ 10 ✅ **Berhasil**

2. **GR 2 (Create)**:
   - Remaining qty = 10 - 5 = 5
   - Qty GR 2 = 7 > 5 ❌ **Gagal dengan error message**

3. **GR 1 (Edit)**:
   - Remaining qty = 10 - 0 (exclude GR 1) = 10
   - Qty GR 1 = 6 ≤ 10 ✅ **Berhasil**

## Technical Implementation

### Create Method Validation
```php
// Custom validation for PO quantity
if ($request->gr_source === 'po') {
    $purchaseOrder = PurchaseOrder::with(['details', 'goodsReceipts.details'])->findOrFail($request->purchase_order_id);
    
    foreach ($request->details as $index => $detailData) {
        if ($detailData['qty_received'] > 0) {
            $poDetail = $purchaseOrder->details->where('id', $detailData['item_id'])->first();
            if ($poDetail) {
                // Calculate total received qty for this detail
                $totalReceived = $purchaseOrder->goodsReceipts->sum(function($gr) use ($poDetail) {
                    return $gr->details->where('purchase_order_detail_id', $poDetail->id)->sum('qty_received');
                });
                
                $remainingQty = $poDetail->qty_ordered - $totalReceived;
                
                if ($detailData['qty_received'] > $remainingQty) {
                    return redirect()->back()
                        ->withErrors(['details.' . $index . '.qty_received' => "Quantity received ({$detailData['qty_received']}) cannot exceed remaining quantity ({$remainingQty}) for item {$poDetail->nama_part}. PO: {$purchaseOrder->nomor_po}"])
                        ->withInput();
                }
            }
        }
    }
}
```

### Update Method Validation (NEW)
```php
// Custom validation for PO quantity (for update)
if ($goodsReceipt->purchase_order_id) {
    $purchaseOrder = PurchaseOrder::with(['details', 'goodsReceipts.details'])->findOrFail($goodsReceipt->purchase_order_id);
    
    foreach ($request->details as $detailId => $detailData) {
        if ($detailData['qty_received'] > 0) {
            $grDetail = GoodsReceiptDetail::find($detailId);
            if ($grDetail && $grDetail->goods_receipt_id === $goodsReceipt->id) {
                $poDetail = $purchaseOrder->details->where('id', $grDetail->purchase_order_detail_id)->first();
                if ($poDetail) {
                    // Calculate total received qty for this detail from OTHER GRs (excluding current GR)
                    $totalReceivedFromOtherGRs = $purchaseOrder->goodsReceipts
                        ->where('id', '!=', $goodsReceipt->id) // Exclude current GR
                        ->sum(function($gr) use ($poDetail) {
                            return $gr->details->where('purchase_order_detail_id', $poDetail->id)->sum('qty_received');
                        });
                    
                    $remainingQty = $poDetail->qty_ordered - $totalReceivedFromOtherGRs;
                    
                    if ($detailData['qty_received'] > $remainingQty) {
                        return redirect()->back()
                            ->withErrors(['details.' . $detailId . '.qty_received' => "Quantity received ({$detailData['qty_received']}) cannot exceed remaining quantity ({$remainingQty}) for item {$poDetail->nama_part}. PO: {$purchaseOrder->nomor_po}"])
                            ->withInput();
                    }
                }
            }
        }
    }
}
```

## Error Messages

### Create Method
```
"Quantity received (7) cannot exceed remaining quantity (5) for item OIL FILTER. PO: 0001/PO-HO/25"
```

### Update Method
```
"Quantity received (8) cannot exceed remaining quantity (5) for item OIL FILTER. PO: 0001/PO-HO/25"
```

## Frontend Error Handling

### SweetAlert Integration
- **Error messages** ditampilkan menggunakan SweetAlert2
- **Form validation errors** ditampilkan di bawah input field
- **Session errors** ditampilkan sebagai alert di bagian atas halaman

### JavaScript Validation
- **Real-time validation** di frontend untuk memberikan feedback langsung
- **Quantity checking** sebelum submit form
- **Error highlighting** pada field yang bermasalah

## File yang Dimodifikasi
- `app/Http/Controllers/GoodsReceiptController.php` - Menambahkan validasi di method `update`

## Testing Scenarios

### Scenario 1: Partial Delivery
1. Buat PO dengan qty = 10
2. Buat GR 1 dengan qty = 5 ✅
3. Buat GR 2 dengan qty = 7 ❌ (Error: exceeds remaining qty)
4. Buat GR 2 dengan qty = 5 ✅

### Scenario 2: Edit GR
1. Buat PO dengan qty = 10
2. Buat GR 1 dengan qty = 5 ✅
3. Edit GR 1 menjadi qty = 8 ❌ (Error: exceeds remaining qty)
4. Edit GR 1 menjadi qty = 3 ✅

### Scenario 3: Multiple Items
1. Buat PO dengan 2 items: A=10, B=5
2. Buat GR 1: A=5, B=3 ✅
3. Buat GR 2: A=6, B=2 ❌ (Error: A exceeds remaining qty)
4. Buat GR 2: A=5, B=2 ✅

## Benefits
- **Data Integrity**: Mencegah over-receiving yang tidak valid
- **Partial Delivery Support**: Mendukung pengiriman partial dari supplier
- **User Experience**: Error message yang jelas dan informatif
- **Workflow Control**: Memastikan alur kerja yang benar
- **Audit Trail**: Mencatat semua perubahan quantity dengan detail
