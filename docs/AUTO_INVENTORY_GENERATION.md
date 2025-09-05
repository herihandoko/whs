# Auto Inventory Generation for New Locations

## Overview
Fitur ini secara otomatis menghasilkan record inventory untuk lokasi baru dan melengkapi inventory yang hilang pada lokasi yang sudah ada, berdasarkan inventory yang ada di lokasi HO (Head Office).

## Fitur
- **Auto-generate inventory untuk lokasi baru**: Ketika membuat lokasi baru, sistem akan otomatis membuat record inventory untuk semua sparepart yang ada di lokasi HO
- **Auto-generate missing inventory untuk lokasi existing**: Ketika update lokasi, sistem akan mengecek dan generate inventory yang belum ada (tidak akan generate ulang yang sudah ada)
- **Default values**: Inventory baru akan memiliki nilai default:
  - `quantity`: 0
  - `min_stock`: 5
  - `max_stock`: 20
  - `unit`: Mengambil dari inventory HO (default: 'PCS')
- **Smart duplicate prevention**: Hanya generate inventory yang belum ada, tidak akan duplicate
- **Transaction safety**: Menggunakan database transaction untuk memastikan konsistensi data
- **Error handling**: Jika terjadi error, semua perubahan akan di-rollback

## Implementasi

### File yang dimodifikasi:
- `app/Http/Controllers/MasterDataLokasiController.php`

### Method yang ditambahkan:
- `generateInventoryForNewLocation($newLocationId)`: Method private untuk generate inventory lokasi baru
- `generateMissingInventoryForLocation($locationId)`: Method private untuk generate inventory yang hilang pada lokasi existing

### Logic:

#### Untuk Lokasi Baru (Create):
1. Ketika lokasi baru dibuat, sistem akan:
   - Mencari lokasi HO berdasarkan `lokasi_initial = 'HO'`
   - Mengambil semua inventory yang ada di lokasi HO
   - Untuk setiap sparepart di HO, membuat record inventory baru di lokasi baru
   - Menggunakan nilai default yang telah ditentukan

#### Untuk Lokasi Existing (Update):
1. Ketika lokasi di-update, sistem akan:
   - Mencari lokasi HO berdasarkan `lokasi_initial = 'HO'`
   - Mengambil semua inventory yang ada di lokasi HO
   - Mengecek inventory yang sudah ada di lokasi tersebut
   - Hanya generate inventory untuk sparepart yang belum ada di lokasi tersebut
   - Tidak akan duplicate atau overwrite inventory yang sudah ada

### Error Handling:
- Jika lokasi HO tidak ditemukan, akan throw exception
- Jika terjadi error saat generate inventory, semua perubahan akan di-rollback
- Error akan di-log untuk debugging

## Usage
Fitur ini berjalan otomatis ketika:
1. **Create Lokasi**: User mengakses menu Lokasi (`/lokasi`), membuat lokasi baru, dan submit form create lokasi
2. **Update Lokasi**: User mengedit lokasi existing dan submit form update lokasi

Sistem akan otomatis generate inventory tanpa perlu intervensi manual.

## Logging
- **Success**: Log jumlah inventory yang berhasil digenerate
- **Error**: Log detail error yang terjadi
- **Info**: Log jika tidak ada inventory di HO untuk digenerate
- **Missing Inventory**: Log berapa banyak inventory yang hilang dan berhasil digenerate untuk lokasi existing

## Database Impact
- Menambah record di tabel `inventory` untuk setiap sparepart yang ada di HO
- Menggunakan bulk insert untuk performa yang lebih baik
- Tidak mempengaruhi data existing

## Dependencies
- Model `MasterDataLokasi`
- Model `Inventory`
- Model `Sparepart`
- Database transaction support
