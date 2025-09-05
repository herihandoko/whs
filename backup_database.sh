#!/bin/bash

# Database Backup Script for WMS
# This script creates a backup of the database in .sql format

echo "🗄️  WMS Database Backup Script"
echo "================================"

# Get current timestamp for filename
TIMESTAMP=$(date +"%Y%m%d_%H%M%S")

# Default database configuration (can be overridden by environment variables)
DB_HOST=${DB_HOST:-"127.0.0.1"}
DB_PORT=${DB_PORT:-"3306"}
DB_DATABASE=${DB_DATABASE:-"wms"}
DB_USERNAME=${DB_USERNAME:-"root"}
DB_PASSWORD=${DB_PASSWORD:-""}

# Backup directory
BACKUP_DIR="/Library/WebServer/wms/database_backups"
BACKUP_FILE="${BACKUP_DIR}/backup_db_${DB_DATABASE}_${TIMESTAMP}.sql"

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
    echo "💡 You can set environment variables:"
    echo "   export DB_HOST=your_host"
    echo "   export DB_PORT=your_port"
    echo "   export DB_DATABASE=your_database"
    echo "   export DB_USERNAME=your_username"
    echo "   export DB_PASSWORD=your_password"
    exit 1
fi

echo "✅ Database connection successful!"
echo ""

# Create backup
echo "📦 Creating database backup..."
echo "   This may take a few minutes depending on database size..."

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
    --databases "$DB_DATABASE" > "$BACKUP_FILE"

# Check if backup was successful
if [ $? -eq 0 ]; then
    # Get file size
    FILE_SIZE=$(du -h "$BACKUP_FILE" | cut -f1)
    
    echo "✅ Database backup completed successfully!"
    echo "   📁 Backup file: $BACKUP_FILE"
    echo "   📏 File size: $FILE_SIZE"
    echo ""
    
    # Show backup file info
    echo "📋 Backup Information:"
    echo "   Created: $(date)"
    echo "   Database: $DB_DATABASE"
    echo "   Location: $BACKUP_FILE"
    echo "   Size: $FILE_SIZE"
    echo ""
    
    # List recent backups
    echo "📚 Recent backups in $BACKUP_DIR:"
    ls -la "$BACKUP_DIR"/*.sql 2>/dev/null | tail -5 | while read line; do
        echo "   $line"
    done
    
else
    echo "❌ Error: Database backup failed!"
    echo "   Please check the error messages above"
    exit 1
fi

echo ""
echo "🎉 Backup process completed!"
echo "💡 To restore this backup, use:"
echo "   mysql -h$DB_HOST -P$DB_PORT -u$DB_USERNAME -p$DB_PASSWORD < $BACKUP_FILE"
