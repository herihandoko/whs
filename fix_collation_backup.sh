#!/bin/bash

# Script untuk memperbaiki collation di file backup database
# Mengganti utf8mb4_0900_ai_ci dengan utf8mb4_unicode_ci

echo "=== WMS Database Backup Collation Fix ==="
echo "Memperbaiki collation yang tidak kompatibel..."
echo ""

# Path file backup
BACKUP_FILE="/Library/WebServer/wms/database_backups/backup_safe_db_wms_20250912_062132.sql"
FIXED_FILE="/Library/WebServer/wms/database_backups/backup_fixed_collation.sql"

# Cek apakah file backup ada
if [ ! -f "$BACKUP_FILE" ]; then
    echo "❌ Error: File backup tidak ditemukan: $BACKUP_FILE"
    exit 1
fi

echo "📁 File backup asli: $BACKUP_FILE"
echo "📁 File backup yang diperbaiki: $FIXED_FILE"
echo ""

# Buat backup dari file asli
cp "$BACKUP_FILE" "${BACKUP_FILE}.original"

# Perbaiki collation
echo "🔧 Memperbaiki collation..."
sed 's/utf8mb4_0900_ai_ci/utf8mb4_unicode_ci/g' "$BACKUP_FILE" > "$FIXED_FILE"

# Cek apakah ada perubahan
if diff -q "$BACKUP_FILE" "$FIXED_FILE" > /dev/null; then
    echo "⚠️  Tidak ada collation utf8mb4_0900_ai_ci yang ditemukan"
    echo "   File backup mungkin sudah menggunakan collation yang benar"
else
    echo "✅ Collation berhasil diperbaiki!"
    echo "   - utf8mb4_0900_ai_ci → utf8mb4_unicode_ci"
fi

echo ""
echo "📊 Informasi file:"
echo "   - File asli: $(ls -lh "$BACKUP_FILE" | awk '{print $5}')"
echo "   - File diperbaiki: $(ls -lh "$FIXED_FILE" | awk '{print $5}')"

echo ""
echo "🚀 Untuk restore database, gunakan perintah:"
echo "   mysql -h127.0.0.1 -P3306 -uroot -p --default-character-set=utf8mb4 < $FIXED_FILE"
echo ""
echo "   Atau melalui phpMyAdmin:"
echo "   1. Import file: $FIXED_FILE"
echo "   2. Pastikan charset: utf8mb4"
echo "   3. Pastikan collation: utf8mb4_unicode_ci"
echo ""
echo "✅ Selesai! File backup sudah diperbaiki."
