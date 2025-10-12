#!/bin/bash
# HO SERVER MIGRATE TROUBLESHOOT SCRIPT
# Jalankan script ini jika php artisan migrate gagal

echo "🔧 HO SERVER MIGRATE TROUBLESHOOT"
echo "================================="
echo ""

# Check Laravel environment
echo "📋 STEP 1: Check Laravel Environment"
echo "===================================="
echo ""

echo "Checking if we're in Laravel project..."
if [ ! -f "artisan" ]; then
    echo "❌ Error: Not in a Laravel project directory"
    echo "💡 Make sure you're in the HO server root directory"
    exit 1
fi
echo "✅ Laravel project detected"

echo ""
echo "Checking .env file..."
if [ ! -f ".env" ]; then
    echo "❌ Error: .env file not found"
    echo "💡 Copy .env.example to .env and configure database"
    echo "cp .env.example .env"
    exit 1
fi
echo "✅ .env file found"

echo ""
echo "Checking database configuration..."
DB_CONNECTION=$(grep "DB_CONNECTION" .env | cut -d '=' -f2)
DB_HOST=$(grep "DB_HOST" .env | cut -d '=' -f2)
DB_PORT=$(grep "DB_PORT" .env | cut -d '=' -f2)
DB_DATABASE=$(grep "DB_DATABASE" .env | cut -d '=' -f2)
DB_USERNAME=$(grep "DB_USERNAME" .env | cut -d '=' -f2)
DB_PASSWORD=$(grep "DB_PASSWORD" .env | cut -d '=' -f2)

echo "DB_CONNECTION: $DB_CONNECTION"
echo "DB_HOST: $DB_HOST"
echo "DB_PORT: $DB_PORT"
echo "DB_DATABASE: $DB_DATABASE"
echo "DB_USERNAME: $DB_USERNAME"
echo "DB_PASSWORD: [HIDDEN]"

echo ""
echo "📋 STEP 2: Test Database Connection"
echo "==================================="
echo ""

echo "Testing database connection..."

# Test database connection
php artisan tinker --execute="
try {
    DB::connection()->getPdo();
    echo '✅ Database connection successful';
} catch (Exception \$e) {
    echo '❌ Database connection failed: ' . \$e->getMessage();
}
"

echo ""
echo "📋 STEP 3: Check Migration Status"
echo "================================"
echo ""

echo "Checking migration status..."
php artisan migrate:status

echo ""
echo "📋 STEP 4: Common Solutions"
echo "==========================="
echo ""

echo "If migrate fails, try these solutions:"
echo ""
echo "1. Create database if it doesn't exist:"
echo "   mysql -u root -p -e \"CREATE DATABASE IF NOT EXISTS $DB_DATABASE;\""
echo ""
echo "2. Check database permissions:"
echo "   mysql -u root -p -e \"GRANT ALL PRIVILEGES ON $DB_DATABASE.* TO '$DB_USERNAME'@'localhost';\""
echo ""
echo "3. Reset migrations (DANGER - will lose data):"
echo "   php artisan migrate:reset"
echo "   php artisan migrate"
echo ""
echo "4. Fresh migrations (DANGER - will lose data):"
echo "   php artisan migrate:fresh"
echo ""
echo "5. Check Laravel cache:"
echo "   php artisan config:clear"
echo "   php artisan cache:clear"
echo "   php artisan route:clear"
echo ""

echo "📋 STEP 5: Manual Migration Steps"
echo "================================"
echo ""

echo "If automatic migration fails, try manual steps:"
echo ""
echo "1. Install Sanctum manually:"
echo "   composer require laravel/sanctum"
echo ""
echo "2. Publish Sanctum config:"
echo "   php artisan vendor:publish --provider=\"Laravel\\Sanctum\\SanctumServiceProvider\""
echo ""
echo "3. Run specific migration:"
echo "   php artisan migrate --path=database/migrations/2019_12_14_000001_create_personal_access_tokens_table.php"
echo ""

echo "🎯 TROUBLESHOOT COMPLETED!"
echo "========================="
echo ""
echo "If still having issues, check:"
echo "1. Database server is running"
echo "2. Database credentials are correct"
echo "3. Database user has proper permissions"
echo "4. Laravel version is compatible with Sanctum"
echo ""
