#!/bin/bash
# HO SERVER SETUP SCRIPT - DETAILED
# Jalankan script ini di HO server setelah git pull

echo "🏢 HO SERVER SETUP SCRIPT - DETAILED"
echo "===================================="
echo ""

# Check if we're in a Laravel project
if [ ! -f "artisan" ]; then
    echo "❌ Error: Not in a Laravel project directory"
    echo "💡 Make sure you're in the HO server root directory"
    exit 1
fi

echo "📋 STEP 1: Install Laravel Sanctum"
echo "=================================="
echo ""

# Install Laravel Sanctum
echo "Installing Laravel Sanctum..."
composer require laravel/sanctum

echo "Publishing Sanctum service provider..."
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"

echo "Running migrations..."
php artisan migrate

echo ""
echo "✅ Laravel Sanctum installed successfully"
echo ""

echo "📋 STEP 2: Copy Sync Files"
echo "========================="
echo ""

# Copy sync controller
echo "Copying SyncController..."
cp ho_sync_controller.php app/Http/Controllers/SyncController.php
echo "✅ SyncController copied"

# Copy API routes
echo "Copying API routes..."
cp ho_api_routes.php routes/api.php
echo "✅ API routes copied"

echo ""
echo "📋 STEP 3: Setup Environment"
echo "============================"
echo ""

# Add environment variables
echo "Adding environment variables to .env..."
echo "" >> .env
echo "# Sync Configuration" >> .env
echo "SYNC_API_TOKEN=your_secure_token_here" >> .env
echo "SYNC_SITE_ID=19" >> .env
echo "✅ Environment variables added"

echo ""
echo "📋 STEP 4: Test Setup"
echo "===================="
echo ""

# Test if routes are working
echo "Testing API routes..."
php artisan route:list | grep sync

echo ""
echo "📋 STEP 5: Manual Steps Required"
echo "==============================="
echo ""

echo "1. Update .env file with your secure token:"
echo "   SYNC_API_TOKEN=your_actual_secure_token_here"
echo ""

echo "2. Test API endpoints:"
echo "   curl -X GET \"https://wms.test/api/sync/health\""
echo "   curl -X POST \"https://wms.test/api/sync/transactions\" \\"
echo "     -H \"Content-Type: application/json\" \\"
echo "     -H \"Authorization: Bearer your_actual_secure_token_here\" \\"
echo "     -d '{\"site_id\": 19, \"transactions\": []}'"
echo ""

echo "3. Update SITE .env with HO token:"
echo "   SYNC_API_TOKEN=your_actual_secure_token_here"
echo ""

echo "🎉 HO SERVER SETUP COMPLETED!"
echo "============================="
echo ""
echo "Next steps:"
echo "1. Update .env with secure token"
echo "2. Test API endpoints"
echo "3. Update SITE .env with same token"
echo "4. Run sync from SITE: php artisan sync:api-data --direction=site_to_ho --type=transactions --site=19"
echo ""
