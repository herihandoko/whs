#!/bin/bash

# Script untuk mengecek status assets (CDN atau offline)
echo "=== WMS Assets Status Check ==="
echo ""

# Cek apakah folder offline assets ada
if [ -d "public/assets/offline" ]; then
    echo "✅ Offline assets directory exists"
    echo "   Location: public/assets/offline"
    
    # Cek file-file yang ada
    echo "   Files found:"
    ls -la public/assets/offline/ | grep -v "^total" | awk '{print "   - " $9 " (" $5 " bytes)"}'
else
    echo "❌ Offline assets directory not found"
fi

echo ""

# Cek apakah ada referensi CDN di view files
echo "Checking CDN references in view files..."
cdn_count=$(find resources/views -name "*.blade.php" -exec grep -l "https://cdn\|https://fonts.googleapis.com" {} \; | wc -l)

if [ $cdn_count -gt 0 ]; then
    echo "❌ Found $cdn_count view files with CDN references"
    echo "   Files with CDN references:"
    find resources/views -name "*.blade.php" -exec grep -l "https://cdn\|https://fonts.googleapis.com" {} \; | sed 's/^/   - /'
else
    echo "✅ No CDN references found in view files"
fi

echo ""

# Cek apakah ada referensi offline assets
echo "Checking offline assets references in view files..."
offline_count=$(find resources/views -name "*.blade.php" -exec grep -l "assets/offline" {} \; | wc -l)

if [ $offline_count -gt 0 ]; then
    echo "✅ Found $offline_count view files with offline assets references"
    echo "   Files with offline assets:"
    find resources/views -name "*.blade.php" -exec grep -l "assets/offline" {} \; | sed 's/^/   - /'
else
    echo "❌ No offline assets references found in view files"
fi

echo ""
echo "=== Status Summary ==="
if [ -d "public/assets/offline" ] && [ $offline_count -gt 0 ] && [ $cdn_count -eq 0 ]; then
    echo "🎯 Status: OFFLINE MODE - All assets are served locally"
elif [ ! -d "public/assets/offline" ] && [ $offline_count -eq 0 ] && [ $cdn_count -gt 0 ]; then
    echo "🌐 Status: CDN MODE - All assets are served from CDN"
else
    echo "⚠️  Status: MIXED MODE - Some assets are local, some are from CDN"
fi
