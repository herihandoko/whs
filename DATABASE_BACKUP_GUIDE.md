# Database Backup Guide

Panduan lengkap untuk melakukan backup database WMS dengan berbagai metode.

## 🚀 Metode Backup

### 1. **Script Backup Sederhana** (Recommended untuk penggunaan sehari-hari)

```bash
# Jalankan script backup sederhana
./backup_simple.sh
```

**Fitur:**
- ✅ Menggunakan konfigurasi dari `.env`
- ✅ Backup cepat dan mudah
- ✅ File backup dengan timestamp
- ✅ Informasi restore otomatis

### 2. **Script Backup Lengkap** (Recommended untuk backup penting)

```bash
# Jalankan script backup lengkap
./backup_database_complete.sh
```

**Fitur:**
- ✅ Backup komprehensif dengan semua opsi
- ✅ Informasi database detail
- ✅ Verifikasi backup
- ✅ File info terpisah
- ✅ Daftar backup terbaru

### 3. **Laravel Artisan Command** (Recommended untuk developer)

```bash
# Backup biasa
php artisan db:backup

# Backup dengan kompresi
php artisan db:backup --compress

# Backup struktur saja
php artisan db:backup --type=structure

# Backup data saja
php artisan db:backup --type=data

# Backup dengan nama file custom
php artisan db:backup --filename=my_backup
```

**Fitur:**
- ✅ Terintegrasi dengan Laravel
- ✅ Opsi kompresi (89.6% compression ratio)
- ✅ Multiple backup types (full, structure, data)
- ✅ Custom filename support
- ✅ Menyimpan di direktori `database_backups`
- ✅ Format output yang rapi

### 4. **Script Backup Original**

```bash
# Jalankan script backup original
./backup_database.sh
```

**Fitur:**
- ✅ Script backup yang sudah ada sebelumnya
- ✅ Konfigurasi environment variables
- ✅ Test koneksi database

## 📁 Lokasi Backup

Semua backup disimpan di direktori:
```
/Library/WebServer/wms/database_backups/
```

## 🔧 Konfigurasi Database

Script backup menggunakan konfigurasi dari file `.env`:

```env
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_wms
DB_USERNAME=root
DB_PASSWORD=Nd45mulh0
```

## 📋 Format File Backup

### Nama File:
- **Simple**: `backup_db_wms_20250909_085015.sql`
- **Complete**: `backup_complete_db_wms_20250909_085015.sql`
- **Info**: `backup_info_20250909_085015.txt`

### Isi Backup:
- ✅ Database structure (CREATE DATABASE, CREATE TABLE)
- ✅ Data lengkap (INSERT statements)
- ✅ Stored procedures dan functions
- ✅ Triggers
- ✅ Events
- ✅ Foreign key constraints

## 🔄 Restore Database

### Dari File Backup:

```bash
# Restore backup
mysql -h127.0.0.1 -P3306 -uroot -pNd45mulh0 < database_backups/backup_db_wms_20250909_085015.sql
```

### Dari File Backup Terkompresi:

```bash
# Restore backup terkompresi
gunzip -c database_backups/backup_complete_db_wms_20250909_085015.sql.gz | mysql -h127.0.0.1 -P3306 -uroot -pNd45mulh0
```

## 🛠️ Troubleshooting

### Error: "mysqldump command not found"
```bash
# Install MySQL client (macOS)
brew install mysql-client

# Atau tambahkan ke PATH
export PATH="/usr/local/opt/mysql-client/bin:$PATH"
```

### Error: "Cannot connect to database"
1. Periksa konfigurasi di `.env`
2. Pastikan MySQL server berjalan
3. Periksa username/password
4. Periksa host/port

### Error: "Permission denied"
```bash
# Berikan permission execute
chmod +x backup_simple.sh
chmod +x backup_database_complete.sh
```

## 📊 Monitoring Backup

### Lihat Backup Terbaru:
```bash
ls -la database_backups/*.sql | tail -5
```

### Lihat Ukuran Backup:
```bash
du -h database_backups/*.sql
```

### Lihat Info Backup:
```bash
cat database_backups/backup_info_*.txt
```

## 🔐 Keamanan

### Tips Keamanan:
1. **Jangan commit file `.env`** ke repository
2. **Backup file backup** ke lokasi aman
3. **Enkripsi backup** untuk data sensitif
4. **Test restore** secara berkala
5. **Hapus backup lama** untuk menghemat space

### Contoh Enkripsi Backup:
```bash
# Enkripsi backup
gpg --symmetric --cipher-algo AES256 backup_file.sql

# Dekripsi backup
gpg --decrypt backup_file.sql.gpg > backup_file.sql
```

## 📅 Jadwal Backup Otomatis

### Menggunakan Cron (Linux/macOS):

```bash
# Edit crontab
crontab -e

# Backup harian jam 2 pagi
0 2 * * * cd /Library/WebServer/wms && ./backup_simple.sh

# Backup mingguan dengan kompresi (Minggu jam 1 pagi)
0 1 * * 0 cd /Library/WebServer/wms && php artisan db:backup --compress
```

## 🎯 Rekomendasi

### Untuk Penggunaan Sehari-hari:
- Gunakan `./backup_simple.sh`

### Untuk Backup Penting:
- Gunakan `./backup_database_complete.sh`

### Untuk Development:
- Gunakan `php artisan db:backup`

### Untuk Production:
- Gunakan script dengan kompresi
- Jadwalkan backup otomatis
- Simpan backup di lokasi terpisah
- Test restore secara berkala

## 📞 Support

Jika mengalami masalah dengan backup, periksa:
1. Konfigurasi database di `.env`
2. Permission file script
3. Koneksi ke database
4. Space disk yang tersedia
5. Log error di terminal
