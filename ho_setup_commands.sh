#!/bin/bash
# HO SERVER SETUP COMMANDS
# Jalankan script ini di HO server

echo "🏢 HO SERVER SETUP COMMANDS"
echo "=========================="
echo ""

echo "📋 STEP 1: Install Laravel Sanctum"
echo "composer require laravel/sanctum"
echo "php artisan vendor:publish --provider=\"Laravel\\Sanctum\\SanctumServiceProvider\""
echo "php artisan migrate"
echo ""

echo "📋 STEP 2: Copy Files"
echo "Copy ho_sync_controller.php to app/Http/Controllers/SyncController.php"
echo "Copy ho_api_routes.php content to routes/api.php"
echo ""

echo "📋 STEP 3: Setup Environment"
echo "Add to .env:"
echo "SYNC_API_TOKEN=your_secure_token_here"
echo "SYNC_SITE_ID=19"
echo ""

echo "📋 STEP 4: Test API"
echo "curl -X GET \"https://wms.test/api/sync/health\""
echo "curl -X POST \"https://wms.test/api/sync/transactions\" \\"
echo "  -H \"Content-Type: application/json\" \\"
echo "  -H \"Authorization: Bearer your_secure_token_here\" \\"
echo "  -d '{\"site_id\": 19, \"transactions\": []}'"
echo ""

echo "🎯 RESULT: HO server akan bisa menerima data dari SITE!"
