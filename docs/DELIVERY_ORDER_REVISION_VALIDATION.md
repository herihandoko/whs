# Delivery Order Revision Validation

## Overview
Fitur ini menambahkan validasi untuk mencegah revisi Delivery Order (DO) yang sudah dibuatkan Goods Receipt (GR).

## Fitur yang Ditambahkan

### 1. Model DeliveryOrder
- **Method `hasRelatedGoodsReceipt()`**: Mengecek apakah DO memiliki relasi dengan GR
- **Method `getRelatedGRNumbers()`**: Mengambil nomor GR yang terkait dengan DO

### 2. Controller DeliveryOrderController
- **Method `checkRevisionEligibility()`**: Endpoint AJAX untuk mengecek kelayakan revisi
- **Method `edit()`**: Diperbarui dengan validasi tambahan untuk GR

### 3. Frontend (JavaScript)
- **Index Page**: Button "Revisi" sekarang mengecek kelayakan sebelum redirect ke edit page
- **Show Page**: Button "Revisi" sekarang mengecek kelayakan sebelum redirect ke edit page
- **SweetAlert**: Menampilkan pesan error jika DO tidak dapat direvisi

## Alur Kerja

1. User klik button "Revisi" di halaman Delivery Order (index atau show)
2. JavaScript melakukan AJAX call ke endpoint `check-revision-eligibility`
3. Backend mengecek:
   - Status DO apakah bisa direvisi
   - Apakah DO memiliki relasi dengan GR
4. Jika ada GR terkait:
   - Menampilkan SweetAlert dengan pesan error
   - Menyebutkan nomor GR yang terkait
   - Meminta user untuk cancel GR terlebih dahulu
5. Jika tidak ada GR terkait:
   - Redirect ke halaman edit DO

## Pesan Error
```
"Delivery Order tidak dapat direvisi karena sudah dibuatkan GR dengan nomor: GR-001, GR-002. Harap cancel GR tersebut terlebih dahulu."
```

## Route Baru
```
GET delivery-order/{delivery_order}/check-revision-eligibility
```

## File yang Dimodifikasi
- `app/Models/DeliveryOrder.php`
- `app/Http/Controllers/DeliveryOrderController.php`
- `routes/web.php`
- `resources/views/delivery-order/index.blade.php`
- `resources/views/delivery-order/show.blade.php`

## Technical Implementation

### Model Changes
```php
/**
 * Check if DO has related Goods Receipt that prevents revision
 */
public function hasRelatedGoodsReceipt()
{
    $hasGR = $this->goodsReceipts()->exists();
    
    return [
        'has_gr' => $hasGR,
        'gr_numbers' => $hasGR ? $this->getRelatedGRNumbers() : []
    ];
}

/**
 * Get related GR numbers
 */
public function getRelatedGRNumbers()
{
    return $this->goodsReceipts()->pluck('nomor_gr')->unique()->toArray();
}
```

### Controller Changes
```php
/**
 * Check if Delivery Order can be revised (AJAX endpoint)
 */
public function checkRevisionEligibility(DeliveryOrder $deliveryOrder)
{
    // Check basic revision eligibility
    if (!$deliveryOrder->canBeRevised()) {
        return response()->json([
            'can_revise' => false,
            'message' => 'Delivery Order tidak dapat direvisi karena status tidak sesuai!'
        ]);
    }
    
    // Check if DO has related GR
    $relatedData = $deliveryOrder->hasRelatedGoodsReceipt();
    
    if ($relatedData['has_gr']) {
        $message = 'Delivery Order tidak dapat direvisi karena sudah dibuatkan GR dengan nomor: ' . implode(', ', $relatedData['gr_numbers']) . '. Harap cancel GR tersebut terlebih dahulu.';
        
        return response()->json([
            'can_revise' => false,
            'message' => $message,
            'related_data' => $relatedData
        ]);
    }
    
    return response()->json([
        'can_revise' => true,
        'message' => 'Delivery Order dapat direvisi.'
    ]);
}
```

### Frontend JavaScript
```javascript
// Function to check DO revision eligibility
function checkDORevisionEligibility(doId) {
    // Check revision eligibility first
    fetch('{{ url("delivery-order") }}/' + doId + '/check-revision-eligibility')
        .then(response => response.json())
        .then(data => {
            if (data.can_revise) {
                // Redirect to edit page
                window.location.href = '{{ url("delivery-order") }}/' + doId + '/edit';
            } else {
                // Show SweetAlert with error message
                Swal.fire({
                    title: 'Tidak Dapat Direvisi',
                    text: data.message,
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                title: 'Error',
                text: 'Terjadi kesalahan saat mengecek kelayakan revisi.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        });
}
```

## Testing
Untuk menguji fitur ini:
1. Buat Delivery Order dengan status yang bisa direvisi
2. Buat Goods Receipt yang terkait dengan DO tersebut
3. Coba klik button "Revisi" - seharusnya muncul SweetAlert dengan pesan error
4. Cancel GR yang terkait
5. Coba klik button "Revisi" lagi - seharusnya redirect ke halaman edit

## Benefits
- **Data Integrity**: Mencegah revisi DO yang sudah diproses di GR
- **User Experience**: Memberikan feedback yang jelas tentang mengapa DO tidak bisa direvisi
- **Workflow Control**: Memastikan alur kerja yang benar (cancel GR dulu sebelum revisi DO)
- **Error Prevention**: Mencegah konflik data antara DO dan GR
