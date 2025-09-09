#!/bin/bash

# Simple Database Backup Script for WMS
# Uses Laravel .env configuration

echo "🗄️  WMS Simple Database Backup"
echo "==============================="

# Load environment variables from .env file
if [ -f ".env" ]; then
    echo "📋 Loading configuration from .env file..."
    export $(grep -v '^#' .env | xargs)
else
    echo "❌ Error: .env file not found!"
    echo "   Please make sure you're running this script from the Laravel root directory"
    exit 1
fi

# Database configuration
DB_HOST=${DB_HOST:-"127.0.0.1"}
DB_PORT=${DB_PORT:-"3306"}
DB_DATABASE=${DB_DATABASE:-"wms"}
DB_USERNAME=${DB_USERNAME:-"root"}
DB_PASSWORD=${DB_PASSWORD:-""}

# Create backup directory
BACKUP_DIR="database_backups"
mkdir -p "$BACKUP_DIR"

# Generate backup filename
TIMESTAMP=$(date +"%Y%m%d_%H%M%S")
BACKUP_FILE="${BACKUP_DIR}/backup_${DB_DATABASE}_${TIMESTAMP}.sql"

echo "📊 Database: $DB_DATABASE"
echo "📁 Backup: $BACKUP_FILE"
echo ""

# Create backup
echo "📦 Creating backup..."
mysqldump \
    -h"$DB_HOST" \
    -P"$DB_PORT" \
    -u"$DB_USERNAME" \
    -p"$DB_PASSWORD" \
    --single-transaction \
    --routines \
    --triggers \
    --add-drop-database \
    --add-drop-table \
    --extended-insert \
    --quick \
    --lock-tables=false \
    --databases "$DB_DATABASE" > "$BACKUP_FILE"

if [ $? -eq 0 ]; then
    FILE_SIZE=$(du -h "$BACKUP_FILE" | cut -f1)
    echo "✅ Backup completed successfully!"
    echo "   📁 File: $BACKUP_FILE"
    echo "   📏 Size: $FILE_SIZE"
    echo ""
    echo "💡 To restore:"
    echo "   mysql -h$DB_HOST -P$DB_PORT -u$DB_USERNAME -p$DB_PASSWORD < $BACKUP_FILE"
else
    echo "❌ Backup failed!"
    exit 1
fi
