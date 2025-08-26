# PO Closing Logic Move - GR to PI

## Overview
Memindahkan logika perubahan status PO menjadi Close dari Goods Receipt (GR) ke Purchase Invoice (PI). Sekarang PO akan menjadi Close setelah dibuatkan Purchase Invoice, bukan setelah GR.

## Problem
Logika sebelumnya mengubah status PO menjadi Close setelah GR di-submit, padahal seharusnya PO baru Close setelah dibuatkan Purchase Invoice untuk memastikan proses pembayaran sudah siap.

## Changes Made

### 1. Goods Receipt Controller
**File:** `app/Http/Controllers/GoodsReceiptController.php`

#### Comment PO Closing Logic in Store Method
Mengcomment logika PO closing di method `store()`:

```php
// COMMENTED: PO closing logic moved to Purchase Invoice
// $purchaseOrder = $goodsReceipt->purchaseOrder;
// if ($purchaseOrder) {
//     // Check if GR is submitted at the same location as PO (Pusat)
//     if ($goodsReceipt->receiving_lokasi_id === $purchaseOrder->lokasi_id) {
//         // Scenario 1: Supplier → Pusat
//         // Close PO directly
//         $purchaseOrder->update([
//             'status' => PurchaseOrder::STATUS_CLOSED,
//             'updated_by' => Auth::id(),
//         ]);
//         
//         activity()
//             ->performedOn($purchaseOrder)
//             ->log('Purchase Order closed after GR submitted at Pusat');
//             
//     } else {
//         // Scenario 2: Supplier → Cabang
//         // Set PO to pending confirmation
//         $purchaseOrder->update([
//             'status' => 'pending_confirmation',
//             'updated_by' => Auth::id(),
//         ]);
//         
//         activity()
//             ->performedOn($purchaseOrder)
//             ->log('Purchase Order pending confirmation from Cabang');
//     }
// }
```

#### Comment PO Closing Logic in Submit Method
Mengcomment logika PO closing di method `submit()`:

```php
// COMMENTED: PO closing logic moved to Purchase Invoice
// $purchaseOrder = $goodsReceipt->purchaseOrder;
// if ($purchaseOrder) {
//     // Check if GR is submitted at the same location as PO (Pusat)
//     if ($goodsReceipt->receiving_lokasi_id === $purchaseOrder->lokasi_id) {
//         // Scenario 1: Supplier → Pusat
//         // Close PO directly
//         $purchaseOrder->update([
//             'status' => PurchaseOrder::STATUS_CLOSED,
//             'updated_by' => Auth::id(),
//         ]);
//         
//         activity()
//             ->performedOn($purchaseOrder)
//             ->log('Purchase Order closed after GR submitted at Pusat');
//             
//     } else {
//         // Scenario 2: Supplier → Cabang
//         // Set PO to pending confirmation
//         $purchaseOrder->update([
//             'status' => 'pending_confirmation',
//             'updated_by' => Auth::id(),
//         ]);
//         
//         activity()
//             ->performedOn($purchaseOrder)
//             ->log('Purchase Order pending confirmation from Cabang');
//     }
// }
```

#### Remove PO Status Messages
Menghapus pesan status PO dari success messages:

```php
// COMMENTED: PO status message removed - moved to Purchase Invoice
// // Add message based on PO status
// if (isset($purchaseOrder)) {
//     if ($goodsReceipt->receiving_lokasi_id === $purchaseOrder->lokasi_id) {
//         $message .= ' Purchase Order telah ditutup.';
//     } else {
//         $message .= ' Purchase Order menunggu konfirmasi dari Pusat.';
//     }
// }
```

### 2. Purchase Invoice Controller
**File:** `app/Http/Controllers/PurchaseInvoiceController.php`

#### Add PO Closing Logic in Store Method
Menambahkan logika PO closing di method `store()`:

```php
// Handle PO closing logic - PO becomes CLOSED when Invoice is created
if ($purchaseOrder) {
    $purchaseOrder->update([
        'status' => PurchaseOrder::STATUS_CLOSED,
        'updated_by' => Auth::id(),
    ]);
    
    activity()
        ->performedOn($purchaseOrder)
        ->log('Purchase Order closed after Purchase Invoice created');
}
```

#### Update Success Message
Menambahkan pesan bahwa PO telah ditutup:

```php
$message = 'Purchase Invoice berhasil dibuat.';
if ($purchaseOrder) {
    $message .= ' Purchase Order telah ditutup.';
}
```

## Workflow Changes

### Before (Old Workflow)
```
1. PO Created → Draft/Submitted
2. PO Approved → Approved
3. GR Created & Submitted → PO Status: CLOSED ❌
4. PI Created → PO already closed
```

### After (New Workflow)
```
1. PO Created → Draft/Submitted
2. PO Approved → Approved
3. GR Created & Submitted → PO Status: Approved ✅
4. PI Created → PO Status: CLOSED ✅
```

## Benefits

### 1. Better Process Flow
- **Logical Sequence:** PO Close setelah Invoice dibuat, bukan setelah GR
- **Payment Ready:** Memastikan proses pembayaran sudah siap sebelum PO Close
- **Invoice Tracking:** PO tetap bisa dibuatkan Invoice sebelum Close

### 2. Improved Data Integrity
- **No Premature Closing:** PO tidak Close sebelum Invoice dibuat
- **Complete Documentation:** Invoice sebagai bukti pembayaran sebelum PO Close
- **Audit Trail:** Log aktivitas yang lebih jelas dan logis

### 3. Enhanced User Experience
- **Clear Status:** Status PO yang lebih jelas dan konsisten
- **Better Feedback:** Pesan yang informatif tentang status PO
- **Workflow Clarity:** Alur kerja yang lebih mudah dipahami

## Technical Implementation

### 1. Goods Receipt Changes
- **Commented Logic:** Logika PO closing di-comment, tidak dihapus
- **Preserved Code:** Kode tetap ada untuk referensi dan rollback jika diperlukan
- **Clean Messages:** Pesan success yang lebih sederhana

### 2. Purchase Invoice Changes
- **New Logic:** Logika PO closing ditambahkan di method store
- **Activity Log:** Log aktivitas yang mencatat perubahan status
- **Success Message:** Pesan yang memberitahu user tentang status PO

### 3. Database Impact
- **No Schema Changes:** Tidak ada perubahan struktur database
- **Status Consistency:** Status PO yang lebih konsisten
- **Data Integrity:** Data yang lebih akurat dan logis

## Migration Notes

### Existing Data
- **PO Status:** PO yang sudah Close tetap Close
- **GR Data:** Data GR tetap valid dan tidak terpengaruh
- **PI Data:** Data PI tetap valid dan konsisten

### Backward Compatibility
- **Commented Code:** Kode lama tetap ada untuk referensi
- **Easy Rollback:** Bisa di-uncomment jika diperlukan
- **No Breaking Changes:** Tidak ada perubahan yang merusak fungsionalitas

## Testing Scenarios

### 1. GR Creation
- **Create GR:** PO status tetap Approved, tidak berubah ke Close
- **Submit GR:** PO status tetap Approved, tidak berubah ke Close
- **Success Message:** Pesan yang tidak menyebutkan status PO

### 2. PI Creation
- **Create PI:** PO status berubah dari Approved ke Close
- **Success Message:** Pesan yang memberitahu PO telah ditutup
- **Activity Log:** Log aktivitas yang mencatat perubahan status

### 3. Workflow Integration
- **PO → GR → PI:** Alur kerja yang benar dan logis
- **Status Tracking:** Status PO yang konsisten di setiap tahap
- **User Feedback:** Pesan yang informatif di setiap tahap

## Future Considerations

### 1. Additional Validations
- **GR Requirement:** Memastikan GR sudah dibuat sebelum PI
- **Status Checks:** Validasi status PO sebelum membuat PI
- **Business Rules:** Aturan bisnis yang lebih spesifik

### 2. Enhanced Features
- **Auto-Close Rules:** Aturan otomatis untuk menutup PO
- **Notification System:** Notifikasi untuk perubahan status PO
- **Dashboard Updates:** Update dashboard untuk status PO

### 3. Performance Optimization
- **Efficient Queries:** Query yang lebih efisien untuk status PO
- **Caching Strategy:** Strategi caching untuk data PO
- **Background Jobs:** Job background untuk update status
