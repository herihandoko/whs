# Cara Mengakses Dokumentasi dari Frontend

## Overview
Sistem dokumentasi telah diintegrasikan ke dalam aplikasi WMS, memungkinkan pengguna untuk mengakses dokumentasi langsung dari frontend tanpa perlu mengakses file secara manual.

## Cara Akses

### 1. Melalui Menu Sidebar
1. Login ke aplikasi WMS
2. Di sidebar kiri, cari menu **"Documentation"** (dengan icon buku)
3. Klik menu tersebut untuk membuka halaman dokumentasi

### 2. Melalui URL Langsung
- **Halaman Index**: `https://wms.test/documentation`
- **Dokumentasi Spesifik**: `https://wms.test/documentation/ORDER_LIST.md`
- **Download File**: `https://wms.test/documentation/ORDER_LIST.md/download`

## Fitur yang Tersedia

### 1. Halaman Index Dokumentasi
- Menampilkan daftar semua file dokumentasi (.md) dari folder `docs/`
- Informasi file: judul, tanggal modifikasi, ukuran file
- Tombol untuk view dan download

### 2. View Dokumentasi
- Menampilkan konten markdown yang sudah dikonversi ke HTML
- Styling yang rapi dan mudah dibaca
- Responsive design untuk mobile dan desktop
- Syntax highlighting untuk code blocks

### 3. Download Dokumentasi
- Download file markdown asli
- Berguna untuk backup atau editing offline

## File Dokumentasi yang Tersedia

### 1. ORDER_LIST.md
- Dokumentasi lengkap tentang fitur Order List
- Workflow, database structure, API endpoints
- Business rules dan integration points

### 2. PERMISSION_STRUCTURE.md
- Struktur permission yang baru
- Pengelompokan permission per menu item
- Helper functions dan usage examples

### 3. PERMISSION_IMPROVEMENT_EXAMPLES.md
- Contoh sebelum dan sesudah perbaikan
- Screenshot dan perbandingan tampilan

### 4. PERMISSION_MODEL_FIX.md
- Dokumentasi perbaikan model Permission
- Solusi untuk error relasi group

### 5. INVENTORY_SYSTEM.md
- Dokumentasi sistem inventory
- Stock management dan tracking

### 6. MENU_STRUCTURE.md
- Struktur menu aplikasi
- Permission dan grouping

## Contoh Penggunaan

### Mengakses ORDER_LIST.md
```
URL: https://wms.test/documentation/ORDER_LIST.md
```

**Hasil**: Halaman yang menampilkan dokumentasi Order List dengan:
- Header dengan judul "Order List (OL) - Warehouse Management System"
- Konten yang sudah diformat dengan baik
- Tombol untuk kembali ke index dan download

### Mengakses Semua Dokumentasi
```
URL: https://wms.test/documentation
```

**Hasil**: Halaman yang menampilkan:
- Card untuk setiap file dokumentasi
- Informasi file (judul, ukuran, tanggal modifikasi)
- Tombol untuk view dan download

## Keuntungan

1. **Akses Mudah**: Tidak perlu mengakses file system
2. **Tampilan Rapi**: Markdown dikonversi ke HTML yang indah
3. **Responsive**: Bisa diakses dari mobile dan desktop
4. **Terintegrasi**: Bagian dari aplikasi WMS
5. **Download**: Bisa download file asli untuk editing

## Permission

Saat ini dokumentasi dapat diakses oleh semua user yang sudah login (middleware auth). Jika diperlukan, bisa ditambahkan permission khusus untuk mengakses dokumentasi.

## Technical Details

### Controller
- `DocumentationController`: Menangani request dokumentasi
- Method `index()`: Menampilkan daftar file
- Method `show()`: Menampilkan konten file
- Method `download()`: Download file

### Views
- `documentation/index.blade.php`: Halaman index
- `documentation/show.blade.php`: Halaman view dokumentasi

### Routes
- `GET /documentation`: Index page
- `GET /documentation/{filename}`: Show specific documentation
- `GET /documentation/{filename}/download`: Download file

### Markdown to HTML Conversion
- Basic conversion untuk headers, bold, italic, code blocks
- Support untuk lists, links, dan tables
- Custom CSS untuk styling yang rapi

## Troubleshooting

### Jika halaman tidak muncul
1. Pastikan sudah login ke aplikasi
2. Cek apakah route sudah terdaftar: `php artisan route:list | grep documentation`
3. Pastikan file dokumentasi ada di folder `docs/`

### Jika styling tidak muncul
1. Pastikan CSS dan JS sudah dimuat dengan benar
2. Cek browser console untuk error
3. Refresh halaman dengan Ctrl+F5

### Jika file tidak ditemukan
1. Pastikan nama file benar (case sensitive)
2. Pastikan file berekstensi `.md`
3. Cek apakah file ada di folder `docs/` 