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
    if ($detail['order_list_detail_id']) {
        $olDetail = OrderListDetail::find($detail['order_list_detail_id']);
        if ($olDetail) {
            $olDetail->update([
                'qty_po' => ($olDetail->qty_po ?? 0) + $detail['qty_ordered']
            ]);
        }
    }
}
```

## Perbaikan Filtering OrderList untuk DO Creation

### Masalah
Sebelumnya, OrderList yang memiliki relasi dengan Purchase Order (PO) masih bisa dipilih sebagai source untuk Delivery Order (DO). Ini tidak sesuai dengan workflow yang benar karena:
- OL yang sudah dibuat PO seharusnya diproses melalui PO workflow
- Source DO seharusnya dari PO, bukan dari OL yang sudah ada PO

### Solusi
Menambahkan validasi di method `canBeUsedForDO()` untuk mengecek apakah OL memiliki relasi dengan PO.

#### File: `app/Models/OrderList.php`

**Method `canBeUsedForDO()` yang diperbaiki:**
```php
public function canBeUsedForDO()
{
    // Check basic conditions
    if ($this->status !== self::STATUS_SUBMITTED ||
        $this->isExpired() ||
        $this->status === self::STATUS_CANCELLED ||
        $this->status === self::STATUS_PROCESSED_TO_DO) {
        return false;
    }

    // Check if OL has relationship with PO - if yes, it should not be used for DO
    if ($this->hasPurchaseOrderRelationship()) {
        return false;
    }

    return true;
}

/**
 * Check if Order List has relationship with Purchase Order
 */
public function hasPurchaseOrderRelationship()
{
    return $this->purchaseOrders()->exists();
}
```

#### File: `app/Http/Controllers/DeliveryOrderController.php`

**Komentar yang diperjelas:**
```php
// Get Order Lists that can be used for DO creation (with stock availability check)
// Note: OL that have relationship with PO will be filtered out by canBeUsedForDO() method
// because they should be processed via PO workflow, not directly via DO
$orderLists = \App\Models\OrderList::with(['lokasi', 'details.sparepart'])
    ->whereIn('lokasi_id', $accessibleLocationIds)
    ->orderBy('created_at', 'desc')
    ->get()
    ->filter(function($ol) {
        // Only include OL that can be used for DO
        // This will automatically exclude OL that have PO relationship
        if (!$ol->canBeUsedForDO()) {
            return false;
        }

        // Check if all items in OL have stock in HO
        $inventoryService = app(\App\Services\InventoryService::class);
        return $inventoryService->checkOrderListStockInHO($ol);
    });
```

### Hasil
Dengan perbaikan ini:
1. **OL dengan PO**: Tidak akan muncul sebagai pilihan source untuk DO
2. **OL tanpa PO**: Tetap bisa dipilih sebagai source untuk DO (jika memenuhi syarat lain)
3. **Workflow yang Benar**: OL → PO → DO, bukan OL → DO langsung
4. **Konsistensi Data**: Menghindari duplikasi atau inkonsistensi dalam proses pengiriman

## Testing

### Test Case 1: OL tanpa PO
- **Input**: OL dengan status `SUBMITTED`, tidak expired, tidak ada relasi PO
- **Expected**: OL muncul di dropdown source DO
- **Result**: ✅ OL muncul

### Test Case 2: OL dengan PO
- **Input**: OL dengan status `SUBMITTED`, tidak expired, memiliki relasi PO
- **Expected**: OL tidak muncul di dropdown source DO
- **Result**: ✅ OL tidak muncul

### Test Case 3: OL expired
- **Input**: OL dengan status `SUBMITTED`, expired, tidak ada relasi PO
- **Expected**: OL tidak muncul di dropdown source DO
- **Result**: ✅ OL tidak muncul 