# Database Backup Information

## Latest Backup Details
- **Database Name**: db_wms
- **Backup Date**: 22 August 2025
- **Backup Time**: 05:34:19 WIB

## Previous Backup Details
- **Database Name**: db_wms
- **Backup Date**: 21 August 2025
- **Backup Time**: 09:08:17 WIB

## Latest Backup Files Created

### 1. Full Backup (Structure + Data)
- **File**: `backup_db_wms_20250822_053411.sql.gz`
- **Size**: ~29KB (compressed)
- **Original Size**: ~293KB
- **Content**: Complete database structure and all data
- **Compression**: Gzipped for storage efficiency

### 2. Structure Only Backup
- **File**: `backup_structure_db_wms_20250822_053419.sql`
- **Size**: 111KB
- **Content**: Database structure only (tables, indexes, foreign keys, triggers, stored procedures, events)
- **Use Case**: For development/testing environments

## Previous Backup Files

### 1. Full Backup (Structure + Data)
- **File**: `backup_db_wms_20250821_090801.sql.gz`
- **Size**: 33KB (compressed)
- **Original Size**: ~290KB
- **Content**: Complete database structure and all data
- **Compression**: Gzipped for storage efficiency

### 2. Structure Only Backup
- **File**: `structure_db_wms_20250821_090817.sql`
- **Size**: 109KB
- **Content**: Database structure only (tables, indexes, foreign keys, triggers, stored procedures, events)
- **Use Case**: For development/testing environments

## Backup Commands Used

### Full Backup Command
```bash
mysqldump -h 127.0.0.1 -u root -pNd45mulh0 db_wms \
  --single-transaction \
  --routines \
  --triggers \
  --events \
  --add-drop-database \
  --create-options \
  > database_backups/backup_db_wms_$(date +%Y%m%d_%H%M%S).sql
```

### Structure Only Backup Command
```bash
mysqldump -h 127.0.0.1 -u root -pNd45mulh0 db_wms \
  --no-data \
  --single-transaction \
  --routines \
  --triggers \
  --events \
  --add-drop-database \
  --create-options \
  > database_backups/structure_db_wms_$(date +%Y%m%d_%H%M%S).sql
```

## Restore Instructions

### Restore Latest Full Backup
```bash
# Decompress first (if using .gz file)
gunzip backup_db_wms_20250822_053411.sql.gz

# Restore to database
mysql -h 127.0.0.1 -u root -p db_wms < backup_db_wms_20250822_053411.sql
```

### Restore Latest Structure Only
```bash
mysql -h 127.0.0.1 -u root -p db_wms < backup_structure_db_wms_20250822_053419.sql
```

### Restore Previous Full Backup
```bash
# Decompress first (if using .gz file)
gunzip backup_db_wms_20250821_090801.sql.gz

# Restore to database
mysql -h 127.0.0.1 -u root -p db_wms < backup_db_wms_20250821_090801.sql
```

### Restore Previous Structure Only
```bash
mysql -h 127.0.0.1 -u root -p db_wms < structure_db_wms_20250821_090817.sql
```

## Database Information
- **Host**: 127.0.0.1
- **Database**: db_wms
- **Username**: root
- **Charset**: utf8mb4
- **Collation**: utf8mb4_unicode_ci

## Backup Features Included
- ✅ Complete database structure
- ✅ All table data
- ✅ Indexes and foreign keys
- ✅ Stored procedures and functions
- ✅ Triggers
- ✅ Events
- ✅ Database creation options
- ✅ Transaction-safe backup (--single-transaction)

## Notes
- Backup created using mysqldump utility
- Compressed backup saves ~89% storage space
- All backups are transaction-safe and consistent
- Backup includes all database objects for complete restoration

## Next Backup Recommendation
- Schedule regular backups (daily/weekly)
- Consider automated backup scripts
- Store backups in multiple locations for redundancy
- Test restore procedures periodically
