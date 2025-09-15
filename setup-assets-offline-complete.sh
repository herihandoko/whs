#!/bin/bash

# Script lengkap untuk setup assets offline (JS/CSS dari CDN)
echo "=== WMS Assets Offline Setup (Complete) ==="
echo ""

# 1. Download dependencies
echo "1. Downloading offline dependencies..."
./download-offline-dependencies.sh

# 2. Replace CDN references
echo ""
echo "2. Replacing CDN references with local files..."
./replace-cdn-references.sh

# 3. Clear Laravel cache
echo ""
echo "3. Clearing Laravel cache..."
php artisan view:clear
php artisan cache:clear

echo ""
echo "=== Assets Offline Setup Complete! ==="
echo ""
echo "Your WMS application now uses local assets instead of CDN."
echo "Database and other configurations remain unchanged."
echo ""
echo "To start the application:"
echo "  php artisan serve"
echo ""
echo "Access the application at: http://localhost:8000"
echo ""
echo "Note: All JS/CSS files are now served locally"
echo ""
echo "To restore CDN references later, run:"
echo "  ./restore-cdn-references.sh"
echo ""
echo "To cleanup offline assets, run:"
echo "  ./cleanup-offline-assets.sh"
