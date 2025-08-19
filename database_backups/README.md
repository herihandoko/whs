# Database Backup - db_wms

## Backup Information

**Database Name:** db_wms  
**Backup Date:** 19 August 2025  
**Backup Time:** 01:56:47 (WIB)  

## Files

1. **backup_db_wms_20250819_015647.sql** (261 KB)
   - Full database backup in plain text SQL format
   - Contains complete structure and data
   - Includes stored procedures and triggers

2. **backup_db_wms_20250819_015723.sql.gz** (31 KB)
   - Compressed version of the same backup
   - 88% compression ratio
   - Recommended for storage and transfer

## Backup Contents

✅ **Complete Database Structure**
- All tables with indexes and constraints
- Foreign key relationships
- Stored procedures and functions
- Triggers

✅ **Complete Data**
- All records from all tables
- User data, permissions, and roles
- Master data (lokasi, sparepart, unit, etc.)
- Transaction data (order list, stock opname, etc.)

✅ **Configuration**
- Character sets and collations
- MySQL version compatibility
- Proper restore instructions

## Restoration Instructions

### Method 1: Using Plain SQL File
```bash
mysql -u root -p < backup_db_wms_20250819_015647.sql
```

### Method 2: Using Compressed File
```bash
gunzip < backup_db_wms_20250819_015723.sql.gz | mysql -u root -p
```

### Method 3: Step by Step
```bash
# 1. Create database (if not exists)
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS db_wms;"

# 2. Restore from backup
mysql -u root -p db_wms < backup_db_wms_20250819_015647.sql
```

## Backup Command Used

```bash
mysqldump -u root -pNd45mulh0 \
  --routines \
  --triggers \
  --single-transaction \
  --add-drop-database \
  --create-options \
  db_wms > backup_db_wms_$(date +%Y%m%d_%H%M%S).sql
```

## Options Explained

- `--routines`: Include stored procedures and functions
- `--triggers`: Include database triggers
- `--single-transaction`: Consistent backup without locking tables
- `--add-drop-database`: Add DROP DATABASE statement
- `--create-options`: Include CREATE DATABASE options

## Verification

To verify the backup integrity:
```bash
# Check file size and content
ls -lah backup_db_wms_*.sql*

# Verify SQL syntax
mysql -u root -p --force < backup_db_wms_20250819_015647.sql
```

## Security Note

⚠️ **Important:** The backup contains sensitive data including user passwords (hashed) and business information. Store securely and limit access.

## Next Steps

1. **Test Restoration:** Restore to a test environment first
2. **Verify Data:** Check that all tables and data are intact
3. **Update Permissions:** Ensure proper user permissions after restore
4. **Schedule Regular Backups:** Set up automated backup schedule

---
**Created:** 19 August 2025  
**By:** System Administrator  
**Location:** /Library/WebServer/wms/database_backups/
