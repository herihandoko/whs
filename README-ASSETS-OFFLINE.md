# WMS Assets Offline Setup

Script untuk mengubah aplikasi WMS dari menggunakan CDN ke assets lokal (offline).

## Script yang Tersedia

### 1. Setup Assets Offline
```bash
./setup-assets-offline-complete.sh
```
- Download semua assets dari CDN ke folder lokal
- Replace semua referensi CDN dengan assets lokal
- Clear cache Laravel

### 2. Cek Status Assets
```bash
./check-assets-status.sh
```
- Menampilkan status apakah aplikasi menggunakan CDN atau assets lokal
- Menampilkan file-file yang ada di folder offline
- Menampilkan file view yang masih menggunakan CDN

### 3. Restore ke CDN
```bash
./restore-cdn-references.sh
```
- Mengembalikan semua referensi ke CDN
- Berguna jika ingin kembali menggunakan CDN

### 4. Cleanup Assets Offline
```bash
./cleanup-offline-assets.sh
```
- Menghapus folder assets offline
- Membersihkan file-file yang sudah di-download

## Assets yang Didownload

- **Select2**: CSS dan JS untuk dropdown select
- **SweetAlert2**: CSS dan JS untuk alert/notification
- **Font Awesome**: CSS untuk icons
- **Google Fonts**: Montserrat font (CSS + 7 font files TTF)
- **Nunito Font**: CSS + font files (WOFF2/WOFF)
- **Chart.js**: CSS dan JS untuk charts
- **jQuery**: JS library (jQuery 3.6.0 + jQuery UI)

## Lokasi Assets

Assets offline disimpan di: `public/assets/offline/`
- Font files: `public/assets/offline/fonts/`
- CSS/JS files: `public/assets/offline/`

## Catatan Penting

- ✅ Database tetap menggunakan MySQL (tidak berubah)
- ✅ Konfigurasi aplikasi tetap sama
- ✅ Hanya assets JS/CSS yang diubah ke lokal
- ✅ Tidak ada migrasi database
- ✅ Aplikasi tetap berfungsi normal

## Troubleshooting

Jika ada masalah, jalankan:
```bash
# Cek status
./check-assets-status.sh

# Restore ke CDN jika perlu
./restore-cdn-references.sh

# Cleanup dan setup ulang
./cleanup-offline-assets.sh
./setup-assets-offline-complete.sh
```
