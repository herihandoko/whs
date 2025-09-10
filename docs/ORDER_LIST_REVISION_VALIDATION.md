# Order List Revision Validation

## Overview
Fitur ini menambahkan validasi untuk mencegah revisi Order List (OL) yang sudah dibuatkan Purchase Order (PO) atau Delivery Order (DO).

## Fitur yang Ditambahkan

### 1. Model OrderList
- **Method `hasRelatedPOOrDO()`**: Mengecek apakah OL memiliki relasi dengan PO atau DO
- **Method `getRelatedPONumbers()`**: Mengambil nomor PO yang terkait dengan OL
- **Method `getRelatedDONumbers()`**: Mengambil nomor DO yang terkait dengan OL

### 2. Controller OrderListController
- **Method `checkRevisionEligibility()`**: Endpoint AJAX untuk mengecek kelayakan revisi
- **Method `requestRevision()`**: Diperbarui dengan validasi tambahan untuk PO/DO

### 3. Frontend (JavaScript)
- **Index Page**: Button "Revisi" sekarang mengecek kelayakan sebelum menampilkan modal
- **Show Page**: Button "Revisi" sekarang mengecek kelayakan sebelum menampilkan modal
- **SweetAlert**: Menampilkan pesan error jika OL tidak dapat direvisi

## Alur Kerja

1. User klik button "Revisi" di halaman Order List (index atau show)
2. JavaScript melakukan AJAX call ke endpoint `check-revision-eligibility`
3. Backend mengecek:
   - Status OL apakah `submitted`
   - Apakah OL memiliki relasi dengan PO atau DO
4. Jika ada PO/DO terkait:
   - Menampilkan SweetAlert dengan pesan error
   - Menyebutkan nomor PO/DO yang terkait
   - Meminta user untuk cancel PO/DO terlebih dahulu
5. Jika tidak ada PO/DO terkait:
   - Menampilkan modal revisi seperti biasa

## Pesan Error
```
"Order List tidak dapat direvisi karena sudah dibuatkan PO dengan nomor: PO-001, PO-002 dan DO dengan nomor: DO-001. Harap cancel PO/DO tersebut terlebih dahulu."
```

## Route Baru
```
GET order-list/{id}/check-revision-eligibility
```

## File yang Dimodifikasi
- `app/Models/OrderList.php`
- `app/Http/Controllers/OrderListController.php`
- `routes/web.php`
- `resources/views/order-list/index.blade.php`
- `resources/views/order-list/show.blade.php`

## Testing
Untuk menguji fitur ini:
1. Buat Order List dengan status `submitted`
2. Buat PO atau DO yang terkait dengan OL tersebut
3. Coba klik button "Revisi" - seharusnya muncul SweetAlert dengan pesan error
4. Cancel PO/DO yang terkait
5. Coba klik button "Revisi" lagi - seharusnya modal revisi muncul
