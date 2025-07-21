# Database Backup & Restore Commands

Dokumentasi lengkap untuk backup dan restore database WMS menggunakan console commands.

## 📋 Daftar Isi

- [Overview](#overview)
- [Backup Command](#backup-command)
- [Restore Command](#restore-command)
- [Contoh Penggunaan](#contoh-penggunaan)
- [Best Practices](#best-practices)
- [Troubleshooting](#troubleshooting)

## 🔍 Overview

Sistem WMS menyediakan console commands untuk backup dan restore database dengan berbagai opsi yang fleksibel. Commands ini menggunakan konfigurasi database dari Laravel dan mendukung berbagai format backup.

### Prerequisites
- MySQL/MariaDB server
- `mysqldump` dan `mysql` commands tersedia di system
- Akses database dengan privileges yang cukup

## 📦 Backup Command

### Command Signature
```bash
php artisan db:backup [options]
```

### Opsi yang Tersedia

| Opsi | Deskripsi | Default |
|------|-----------|---------|
| `--type=TYPE` | Tipe backup: `full`, `structure`, `data` | `full` |
| `--filename=NAME` | Nama file custom | Auto-generate |
| `--compress` | Kompres file dengan gzip | `false` |

### Tipe Backup

#### 1. Full Backup (Default)
```bash
php artisan db:backup
# atau
php artisan db:backup --type=full
```

**Includes:**
- ✅ Struktur tabel (CREATE TABLE)
- ✅ Data lengkap (INSERT statements)
- ✅ Stored procedures dan functions
- ✅ Triggers
- ✅ Events
- ✅ Foreign key constraints
- ✅ Indexes

#### 2. Structure Only
```bash
php artisan db:backup --type=structure
```

**Includes:**
- ✅ Struktur tabel (CREATE TABLE)
- ✅ Foreign key constraints
- ✅ Indexes
- ❌ Tidak include data

#### 3. Data Only
```bash
php artisan db:backup --type=data
```

**Includes:**
- ✅ Data lengkap (INSERT statements)
- ❌ Tidak include struktur

### Contoh Penggunaan Backup

```bash
# Full backup dengan nama custom
php artisan db:backup --filename=wms_production_backup

# Structure only untuk development
php artisan db:backup --type=structure --filename=wms_structure

# Data only untuk migration
php artisan db:backup --type=data --filename=wms_data_only

# Compressed backup untuk storage
php artisan db:backup --compress

# Kombinasi lengkap
php artisan db:backup --type=full --filename=wms_complete --compress
```

### Output Backup

```
Starting database backup...
Backing up full database (structure + data + routines + triggers + events)...
Executing: mysqldump -h 127.0.0.1 -P 3306 -u root -p*** --routines --triggers --events --single-transaction --add-drop-database --create-options db_wms > backup_db_wms_2025-07-21_00-51-44.sql
✅ Backup completed successfully!
📁 File: backup_db_wms_2025-07-21_00-51-44.sql
📊 Size: 438.32 KB
🕒 Timestamp: 2025-07-21_00-51-44

🗜️ Compression completed!
📁 Compressed file: backup_db_wms_2025-07-21_00-51-44.sql.gz
📊 Compressed size: 89.45 KB
🗜️ Compression ratio: 79.6%
```

## 🔄 Restore Command

### Command Signature
```bash
php artisan db:restore <file> [options]
```

### Opsi yang Tersedia

| Opsi | Deskripsi |
|------|-----------|
| `--force` | Force restore tanpa konfirmasi |
| `--dry-run` | Preview tanpa eksekusi |

### Safety Features

Command restore memiliki **double confirmation** untuk mencegah accidental restore:

```
⚠️ WARNING: This will overwrite the current database!
All existing data will be lost!

 Are you sure you want to continue? (yes/no) [no]:
 > yes

 Are you REALLY sure? This action cannot be undone! (yes/no) [no]:
 > yes
```

### Contoh Penggunaan Restore

```bash
# Restore dengan konfirmasi
php artisan db:restore backup_db_wms_20250721_004906.sql

# Force restore (tanpa konfirmasi)
php artisan db:restore backup_db_wms_20250721_004906.sql --force

# Dry run untuk preview
php artisan db:restore backup_db_wms_20250721_004906.sql --dry-run

# Restore compressed file
php artisan db:restore backup_db_wms_20250721_004906.sql.gz
```

### Output Restore

```
📁 Backup file: backup_db_wms_20250721_004906.sql
📊 File size: 438.32 KB
🕒 Modified: 2025-07-21 00:49:06
🗄️ Target database: db_wms

⚠️ WARNING: This will overwrite the current database!
All existing data will be lost!

 Are you sure you want to continue? (yes/no) [no]:
 > yes

 Are you REALLY sure? This action cannot be undone! (yes/no) [no]:
 > yes

🔄 Starting database restore...
Executing: mysql -h 127.0.0.1 -P 3306 -u root -p*** db_wms < backup_db_wms_20250721_004906.sql
✅ Database restore completed successfully!
⏱️ Duration: 2.34 seconds

🔍 Verifying restore...
📊 Tables restored: 45
```

## 📚 Contoh Penggunaan

### Scenario 1: Backup Production untuk Development

```bash
# Backup production database
php artisan db:backup --type=full --filename=production_backup --compress

# Restore ke development
php artisan db:restore production_backup_2025-07-21_00-51-44.sql.gz --force
```

### Scenario 2: Backup Struktur untuk Migration

```bash
# Backup struktur saja
php artisan db:backup --type=structure --filename=structure_backup

# Backup data saja
php artisan db:backup --type=data --filename=data_backup
```

### Scenario 3: Scheduled Backup

```bash
# Tambahkan ke crontab untuk backup otomatis
0 2 * * * cd /path/to/wms && php artisan db:backup --compress >> /var/log/wms_backup.log 2>&1
```

### Scenario 4: Testing Restore

```bash
# Dry run untuk test
php artisan db:restore backup_file.sql --dry-run

# Jika aman, restore dengan force
php artisan db:restore backup_file.sql --force
```

## 🛡️ Best Practices

### Backup Best Practices

1. **Regular Backup Schedule**
   ```bash
   # Daily backup
   0 2 * * * cd /path/to/wms && php artisan db:backup --compress
   
   # Weekly full backup
   0 3 * * 0 cd /path/to/wms && php artisan db:backup --type=full --compress
   ```

2. **Backup Retention**
   ```bash
   # Keep last 7 daily backups
   find /path/to/backups -name "backup_*.sql*" -mtime +7 -delete
   ```

3. **Compression untuk Storage**
   ```bash
   # Selalu gunakan compression untuk backup besar
   php artisan db:backup --compress
   ```

4. **Naming Convention**
   ```bash
   # Gunakan nama yang deskriptif
   php artisan db:backup --filename=wms_production_$(date +%Y%m%d)
   ```

### Restore Best Practices

1. **Always Test dengan Dry Run**
   ```bash
   php artisan db:restore backup_file.sql --dry-run
   ```

2. **Backup Sebelum Restore**
   ```bash
   # Backup current state sebelum restore
   php artisan db:backup --filename=before_restore_$(date +%Y%m%d)
   
   # Kemudian restore
   php artisan db:restore target_backup.sql
   ```

3. **Verify Restore**
   ```bash
   # Command otomatis verify jumlah tabel
   php artisan db:restore backup_file.sql
   ```

4. **Environment Check**
   ```bash
   # Pastikan environment yang benar
   php artisan env
   ```

## 🔧 Troubleshooting

### Common Issues

#### 1. Permission Denied
```bash
# Error: Permission denied untuk mysqldump
# Solution: Pastikan mysqldump ada di PATH
which mysqldump
```

#### 2. Database Connection Failed
```bash
# Error: Can't connect to MySQL server
# Solution: Check database config
php artisan config:show database.connections.mysql
```

#### 3. Insufficient Privileges
```bash
# Error: Access denied untuk user
# Solution: Grant privileges
GRANT SELECT, LOCK TABLES, SHOW VIEW, EVENT, TRIGGER ON db_wms.* TO 'user'@'localhost';
```

#### 4. File Not Found
```bash
# Error: Backup file not found
# Solution: Check file path dan permissions
ls -la backup_file.sql
```

#### 5. Restore Failed
```bash
# Error: Restore failed
# Solution: Check file integrity
head -10 backup_file.sql
tail -10 backup_file.sql
```

### Debug Commands

```bash
# Test database connection
php artisan tinker --execute="DB::connection()->getPdo();"

# Check backup file integrity
file backup_file.sql

# Check compressed file
gunzip -t backup_file.sql.gz

# View backup file structure
head -20 backup_file.sql
```

### Log Files

```bash
# Check Laravel logs
tail -f storage/logs/laravel.log

# Check system logs
tail -f /var/log/mysql/error.log
```

## 📞 Support

Jika mengalami masalah dengan backup/restore:

1. **Check logs**: `tail -f storage/logs/laravel.log`
2. **Test connection**: `php artisan tinker --execute="DB::connection()->getPdo();"`
3. **Verify file**: `file backup_file.sql`
4. **Check permissions**: `ls -la backup_file.sql`

## 🔄 Version History

- **v1.0** - Initial release dengan basic backup/restore
- **v1.1** - Added compression support
- **v1.2** - Added dry-run mode
- **v1.3** - Added verification dan safety features 