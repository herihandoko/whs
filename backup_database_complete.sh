#!/bin/bash

# Complete Database Backup Script for WMS
# This script creates a comprehensive backup of the database with all data
# Uses Laravel configuration from .env file

echo "🗄️  WMS Complete Database Backup Script"
echo "========================================"

# Get current timestamp for filename
TIMESTAMP=$(date +"%Y%m%d_%H%M%S")

# Load environment variables from .env file
if [ -f ".env" ]; then
    echo "📋 Loading configuration from .env file..."
    export $(grep -v '^#' .env | xargs)
else
    echo "⚠️  Warning: .env file not found, using default values"
fi

# Database configuration from environment variables
DB_HOST=${DB_HOST:-"127.0.0.1"}
DB_PORT=${DB_PORT:-"3306"}
DB_DATABASE=${DB_DATABASE:-"wms"}
DB_USERNAME=${DB_USERNAME:-"root"}
DB_PASSWORD=${DB_PASSWORD:-""}

# Backup directory
BACKUP_DIR="/Library/WebServer/wms/database_backups"
BACKUP_FILE="${BACKUP_DIR}/backup_complete_${DB_DATABASE}_${TIMESTAMP}.sql"
BACKUP_INFO_FILE="${BACKUP_DIR}/backup_info_${TIMESTAMP}.txt"

# Create backup directory if it doesn't exist
mkdir -p "$BACKUP_DIR"

echo "📊 Database Configuration:"
echo "   Host: $DB_HOST"
echo "   Port: $DB_PORT"
echo "   Database: $DB_DATABASE"
echo "   Username: $DB_USERNAME"
echo "   Backup File: $BACKUP_FILE"
echo ""

# Check if mysqldump is available
if ! command -v mysqldump &> /dev/null; then
    echo "❌ Error: mysqldump command not found!"
    echo "   Please install MySQL client tools or add MySQL to your PATH"
    exit 1
fi

# Test database connection
echo "🔍 Testing database connection..."
if ! mysql -h"$DB_HOST" -P"$DB_PORT" -u"$DB_USERNAME" -p"$DB_PASSWORD" -e "SELECT 1;" "$DB_DATABASE" &> /dev/null; then
    echo "❌ Error: Cannot connect to database!"
    echo "   Please check your database credentials and connection settings"
    echo ""
    echo "💡 Make sure your .env file contains correct database settings:"
    echo "   DB_HOST=your_host"
    echo "   DB_PORT=your_port"
    echo "   DB_DATABASE=your_database"
    echo "   DB_USERNAME=your_username"
    echo "   DB_PASSWORD=your_password"
    exit 1
fi

echo "✅ Database connection successful!"
echo ""

# Get database information
echo "📈 Gathering database information..."
DB_SIZE=$(mysql -h"$DB_HOST" -P"$DB_PORT" -u"$DB_USERNAME" -p"$DB_PASSWORD" -e "SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS 'DB Size in MB' FROM information_schema.tables WHERE table_schema='$DB_DATABASE';" -s -N)
TABLE_COUNT=$(mysql -h"$DB_HOST" -P"$DB_PORT" -u"$DB_USERNAME" -p"$DB_PASSWORD" -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='$DB_DATABASE';" -s -N)

echo "   Database Size: ${DB_SIZE} MB"
echo "   Table Count: $TABLE_COUNT"
echo ""

# Create backup
echo "📦 Creating comprehensive database backup..."
echo "   This may take a few minutes depending on database size..."

# Create backup info file
cat > "$BACKUP_INFO_FILE" << EOF
WMS Database Backup Information
===============================
Backup Date: $(date)
Database: $DB_DATABASE
Host: $DB_HOST:$DB_PORT
Username: $DB_USERNAME
Database Size: ${DB_SIZE} MB
Table Count: $TABLE_COUNT
Backup File: $BACKUP_FILE

Backup Options Used:
- Single transaction (consistent backup)
- All routines (stored procedures, functions)
- All triggers
- All events
- Drop database/table statements
- Extended insert (faster restore)
- Lock tables disabled (non-blocking)

Restore Command:
mysql -h$DB_HOST -P$DB_PORT -u$DB_USERNAME -p$DB_PASSWORD < $BACKUP_FILE
EOF

# Run mysqldump with comprehensive options
mysqldump \
    --host="$DB_HOST" \
    --port="$DB_PORT" \
    --user="$DB_USERNAME" \
    --password="$DB_PASSWORD" \
    --single-transaction \
    --routines \
    --triggers \
    --events \
    --add-drop-database \
    --add-drop-table \
    --add-locks \
    --disable-keys \
    --extended-insert \
    --quick \
    --lock-tables=false \
    --complete-insert \
    --comments \
    --dump-date \
    --databases "$DB_DATABASE" > "$BACKUP_FILE" 2>/dev/null

# Check if backup was successful
if [ $? -eq 0 ]; then
    # Get file size
    FILE_SIZE=$(du -h "$BACKUP_FILE" | cut -f1)
    
    echo "✅ Database backup completed successfully!"
    echo "   📁 Backup file: $BACKUP_FILE"
    echo "   📁 Info file: $BACKUP_INFO_FILE"
    echo "   📏 File size: $FILE_SIZE"
    echo ""
    
    # Show backup file info
    echo "📋 Backup Information:"
    echo "   Created: $(date)"
    echo "   Database: $DB_DATABASE"
    echo "   Location: $BACKUP_FILE"
    echo "   Size: $FILE_SIZE"
    echo "   Tables: $TABLE_COUNT"
    echo "   Database Size: ${DB_SIZE} MB"
    echo ""
    
    # List recent backups
    echo "📚 Recent backups in $BACKUP_DIR:"
    ls -la "$BACKUP_DIR"/*.sql 2>/dev/null | tail -5 | while read line; do
        echo "   $line"
    done
    
    # Show backup verification
    echo ""
    echo "🔍 Backup Verification:"
    if grep -q "CREATE DATABASE" "$BACKUP_FILE"; then
        echo "   ✅ Database creation statement found"
    else
        echo "   ⚠️  Database creation statement not found"
    fi
    
    if grep -q "CREATE TABLE" "$BACKUP_FILE"; then
        echo "   ✅ Table creation statements found"
    else
        echo "   ⚠️  Table creation statements not found"
    fi
    
    if grep -q "INSERT INTO" "$BACKUP_FILE"; then
        echo "   ✅ Data insert statements found"
    else
        echo "   ⚠️  Data insert statements not found"
    fi
    
else
    echo "❌ Error: Database backup failed!"
    echo "   Please check the error messages above"
    exit 1
fi

echo ""
echo "🎉 Complete backup process finished!"
echo ""
echo "💡 To restore this backup:"
echo "   mysql -h$DB_HOST -P$DB_PORT -u$DB_USERNAME -p$DB_PASSWORD < $BACKUP_FILE"
echo ""
echo "💡 To view backup info:"
echo "   cat $BACKUP_INFO_FILE"
echo ""
echo "💡 To compress backup (optional):"
echo "   gzip $BACKUP_FILE"
