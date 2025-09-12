# WMS Offline Setup Guide

Panduan lengkap untuk mengkonfigurasi WMS (Warehouse Management System) agar dapat berjalan secara offline tanpa koneksi internet.

## 📋 Daftar Isi

1. [Persyaratan Sistem](#persyaratan-sistem)
2. [Setup Otomatis](#setup-otomatis)
3. [Setup Manual](#setup-manual)
4. [Konfigurasi Database](#konfigurasi-database)
5. [Konfigurasi Mail](#konfigurasi-mail)
6. [Dependencies Offline](#dependencies-offline)
7. [Troubleshooting](#troubleshooting)

## 🖥️ Persyaratan Sistem

- **PHP**: 8.2 atau lebih tinggi
- **Composer**: Terinstall
- **SQLite**: Extension PHP (biasanya sudah include)
- **Web Server**: Apache/Nginx atau PHP built-in server

## 🚀 Setup Otomatis

### Langkah 1: Jalankan Script Setup
```bash
# Berikan permission execute
chmod +x setup-offline.sh

# Jalankan setup otomatis
./setup-offline.sh
```

Script ini akan:
- Download semua dependencies offline
- Replace referensi CDN dengan file lokal
- Setup database SQLite
- Konfigurasi mail untuk offline
- Generate application key
- Run migrations dan seeders
- Optimize aplikasi

### Langkah 2: Start Aplikasi
```bash
php artisan serve
```

Akses aplikasi di: `http://localhost:8000`

## 🔧 Setup Manual

Jika setup otomatis gagal, ikuti langkah manual berikut:

### 1. Download Dependencies
```bash
./download-offline-dependencies.sh
```

### 2. Replace CDN References
```bash
./replace-cdn-references.sh
```

### 3. Setup Database SQLite
```bash
# Buat file database SQLite
touch database/database.sqlite
chmod 664 database/database.sqlite
```

### 4. Konfigurasi Environment
```bash
# Copy template environment
cp env-offline-template.txt .env

# Generate application key
php artisan key:generate
```

### 5. Update Konfigurasi
```bash
# Copy konfigurasi offline
cp config/database-offline.php config/database.php
cp config/mail-offline.php config/mail.php
cp config/cache-offline.php config/cache.php
```

### 6. Install Dependencies & Migrate
```bash
# Install PHP dependencies
composer install --no-dev --optimize-autoloader

# Run migrations
php artisan migrate --force

# Seed database (optional)
php artisan db:seed --force
```

### 7. Optimize Aplikasi
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 🗄️ Konfigurasi Database

### SQLite (Recommended untuk Offline)
```env
DB_CONNECTION=sqlite
DB_DATABASE=/path/to/your/database.sqlite
```

### MySQL Lokal (Alternatif)
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wms_offline
DB_USERNAME=root
DB_PASSWORD=your_password
```

## 📧 Konfigurasi Mail

Untuk mode offline, email akan disimpan dalam log file:

```env
MAIL_MAILER=log
MAIL_FROM_ADDRESS="noreply@localhost"
MAIL_FROM_NAME="WMS Offline"
```

Email akan tersimpan di: `storage/logs/laravel.log`

## 📦 Dependencies Offline

Aplikasi menggunakan dependencies lokal berikut:

### CSS Libraries
- **Select2**: `public/assets/offline/select2.min.css`
- **Select2 Bootstrap Theme**: `public/assets/offline/select2-bootstrap-5-theme.min.css`
- **SweetAlert2**: `public/assets/offline/sweetalert2.min.css`
- **Font Awesome**: `public/assets/offline/font-awesome.min.css`
- **Google Fonts**: `public/assets/offline/montserrat.css`

### JavaScript Libraries
- **Select2**: `public/assets/offline/select2.min.js`
- **SweetAlert2**: `public/assets/offline/sweetalert2.min.js`

## 🔄 Switching Mode

### Dari Online ke Offline
```bash
# Backup konfigurasi online
cp config/database.php config/database-online.php
cp config/mail.php config/mail-online.php

# Apply konfigurasi offline
cp config/database-offline.php config/database.php
cp config/mail-offline.php config/mail.php

# Update .env
# Set DB_CONNECTION=sqlite
# Set MAIL_MAILER=log
```

### Dari Offline ke Online
```bash
# Restore konfigurasi online
cp config/database-online.php config/database.php
cp config/mail-online.php config/mail.php

# Update .env sesuai kebutuhan online
```

## 🐛 Troubleshooting

### Error: SQLite database not found
```bash
# Pastikan file database ada dan memiliki permission yang benar
ls -la database/database.sqlite
chmod 664 database/database.sqlite
```

### Error: CDN resources not loading
```bash
# Pastikan dependencies sudah didownload
ls -la public/assets/offline/

# Re-run script download jika perlu
./download-offline-dependencies.sh
```

### Error: Permission denied
```bash
# Berikan permission yang tepat
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/
chmod 664 database/database.sqlite
```

### Error: Composer dependencies
```bash
# Clear composer cache dan reinstall
composer clear-cache
composer install --no-dev --optimize-autoloader
```

### Error: Application key not set
```bash
# Generate application key
php artisan key:generate
```

## 📝 Catatan Penting

1. **Backup Data**: Selalu backup database sebelum switching mode
2. **File Permissions**: Pastikan storage dan cache memiliki permission yang tepat
3. **Email Logging**: Email akan tersimpan di log file, bukan dikirim
4. **Performance**: Mode offline mungkin lebih lambat karena tidak ada CDN caching
5. **Updates**: Dependencies offline perlu diupdate manual jika ada versi baru

## 🔗 File Konfigurasi

- `config/database-offline.php` - Konfigurasi database untuk offline
- `config/mail-offline.php` - Konfigurasi mail untuk offline  
- `config/cache-offline.php` - Konfigurasi cache untuk offline
- `env-offline-template.txt` - Template environment variables
- `public/assets/offline/` - Dependencies offline

## 📞 Support

Jika mengalami masalah, periksa:
1. Log file di `storage/logs/laravel.log`
2. Permission file dan direktori
3. Konfigurasi PHP dan extension yang diperlukan
4. Versi PHP dan Composer yang kompatibel
