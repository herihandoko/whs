# Database Collation Fix Guide

## Masalah yang Terjadi

Error saat restore database:
```
#1273 - Unknown collation: 'utf8mb4_0900_ai_ci'
```

## Penyebab

1. **File backup dibuat dengan MySQL 8.0+** yang menggunakan collation `utf8mb4_0900_ai_ci`
2. **MySQL server target menggunakan versi yang lebih lama** (5.7 atau sebelumnya) yang tidak mendukung collation ini
3. **Laravel menggunakan `utf8mb4_unicode_ci`** yang kompatibel dengan semua versi MySQL

## Solusi

### 1. Menggunakan Script Otomatis

Jalankan script yang sudah disediakan:
```bash
./fix_collation_backup.sh
```

Script ini akan:
- Membuat backup dari file asli
- Mengganti semua `utf8mb4_0900_ai_ci` dengan `utf8mb4_unicode_ci`
- Membuat file baru: `backup_fixed_collation.sql`

### 2. Restore Database

#### Via Command Line:
```bash
mysql -h127.0.0.1 -P3306 -uroot -p --default-character-set=utf8mb4 < /Library/WebServer/wms/database_backups/backup_fixed_collation.sql
```

#### Via phpMyAdmin:
1. Buka phpMyAdmin
2. Pilih tab "Import"
3. Upload file: `backup_fixed_collation.sql`
4. Pastikan:
   - Character set: `utf8mb4`
   - Collation: `utf8mb4_unicode_ci`
5. Klik "Go"

### 3. Verifikasi

Setelah restore, cek apakah database berhasil:
```sql
SHOW DATABASES;
USE db_wms;
SHOW TABLES;
```

## Collation yang Digunakan

| Versi MySQL | Collation Default | Status |
|-------------|-------------------|---------|
| 5.7.x | `utf8mb4_unicode_ci` | ✅ Kompatibel |
| 8.0.x | `utf8mb4_0900_ai_ci` | ❌ Tidak kompatibel dengan versi lama |
| 8.0.x (Laravel) | `utf8mb4_unicode_ci` | ✅ Kompatibel |

## Pencegahan

Untuk backup selanjutnya, gunakan perintah dengan collation yang kompatibel:
```bash
mysqldump -h127.0.0.1 -P3306 -uroot -p \
  --default-character-set=utf8mb4 \
  --collation=utf8mb4_unicode_ci \
  --single-transaction \
  --routines \
  --triggers \
  --events \
  --add-drop-database \
  --extended-insert \
  db_wms > backup_compatible.sql
```

## File yang Terlibat

- **File asli**: `backup_safe_db_wms_20250912_062132.sql`
- **File diperbaiki**: `backup_fixed_collation.sql`
- **Script fix**: `fix_collation_backup.sh`
- **Backup asli**: `backup_safe_db_wms_20250912_062132.sql.original`

## Troubleshooting

### Jika masih error:
1. Cek versi MySQL: `SELECT VERSION();`
2. Cek collation yang didukung: `SHOW COLLATION LIKE 'utf8mb4%';`
3. Pastikan menggunakan file `backup_fixed_collation.sql`

### Jika ada masalah charset:
```bash
mysql -h127.0.0.1 -P3306 -uroot -p --default-character-set=utf8mb4 -e "SET NAMES utf8mb4; SOURCE /Library/WebServer/wms/database_backups/backup_fixed_collation.sql;"
```
