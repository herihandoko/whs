#!/bin/bash

# Script untuk setup WMS agar bisa berjalan offline
echo "=== WMS Offline Setup ==="
echo ""

# 1. Download dependencies
echo "1. Downloading offline dependencies..."
./download-offline-dependencies.sh

# 2. Replace CDN references
echo ""
echo "2. Replacing CDN references with local files..."
./replace-cdn-references.sh

# 3. Create SQLite database
echo ""
echo "3. Creating SQLite database..."
touch database/database.sqlite
chmod 664 database/database.sqlite

# 4. Copy offline configuration files
echo ""
echo "4. Setting up offline configuration..."
cp config/database-offline.php config/database.php
cp config/mail-offline.php config/mail.php
cp config/cache-offline.php config/cache.php

# 5. Create .env file for offline
echo ""
echo "5. Creating .env file for offline mode..."
if [ ! -f .env ]; then
    cp env-offline-template.txt .env
    echo "Generated .env file from template"
    echo "IMPORTANT: Please update APP_KEY in .env file by running: php artisan key:generate"
else
    echo ".env file already exists. Please manually update it with offline settings."
fi

# 6. Install dependencies
echo ""
echo "6. Installing PHP dependencies..."
composer install --no-dev --optimize-autoloader

# 7. Generate application key
echo ""
echo "7. Generating application key..."
php artisan key:generate

# 8. Run migrations
echo ""
echo "8. Running database migrations..."
php artisan migrate --force

# 9. Seed database (optional)
echo ""
echo "9. Seeding database with initial data..."
php artisan db:seed --force

# 10. Clear and cache config
echo ""
echo "10. Optimizing application..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo ""
echo "=== Setup Complete! ==="
echo ""
echo "Your WMS application is now configured for offline use."
echo ""
echo "To start the application:"
echo "  php artisan serve"
echo ""
echo "Access the application at: http://localhost:8000"
echo ""
echo "Note: All emails will be logged to storage/logs/laravel.log"
echo "      Database is stored in database/database.sqlite"
