#!/bin/bash

# 🔄 WMS SITE SYNC HELPER SCRIPT
# Script untuk memudahkan sinkronisasi SITE WMS

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

print_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Function to check if we're in the right directory
check_directory() {
    if [ ! -f "artisan" ]; then
        print_error "Please run this script from the WMS site root directory"
        exit 1
    fi
}

# Function to check database connection
check_database() {
    print_status "Checking database connection..."
    php artisan tinker --execute="try { DB::connection()->getPdo(); echo 'OK'; } catch(Exception \$e) { echo 'FAILED: ' . \$e->getMessage(); }" 2>/dev/null
}

# Function to check site configuration
check_site_config() {
    print_status "Checking site configuration..."
    echo "Current Site ID: $(php artisan tinker --execute="echo config('sync.sites.default_site_id');" 2>/dev/null)"
    echo "Available Sites:"
    php artisan tinker --execute="\$sites = DB::table('master_data_lokasi')->where('id', '!=', 18)->get(); foreach(\$sites as \$site) { echo 'ID: ' . \$site->id . ' - ' . \$site->lokasi_nama . PHP_EOL; }" 2>/dev/null
}

# Function to test sync (dry run)
test_sync() {
    print_status "Testing sync (dry run)..."
    php artisan sync:api-data --dry-run --direction=bidirectional --type=all --site=1
}

# Function to run full sync
run_sync() {
    print_status "Running full sync..."
    php artisan sync:api-data --direction=bidirectional --type=all --site=1
}

# Function to check sync status
check_sync_status() {
    print_status "Checking sync status..."
    echo "Pending Syncs: $(php artisan tinker --execute="echo DB::table('sync_logs')->where('status', 'pending')->count();" 2>/dev/null)"
    echo "Failed Syncs: $(php artisan tinker --execute="echo DB::table('sync_logs')->where('status', 'failed')->count();" 2>/dev/null)"
    echo "Success Syncs: $(php artisan tinker --execute="echo DB::table('sync_logs')->where('status', 'success')->count();" 2>/dev/null)"
}

# Function to show data counts
show_data_counts() {
    print_status "Data counts in database..."
    echo "Users: $(php artisan tinker --execute="echo DB::table('users')->count();" 2>/dev/null)"
    echo "Suppliers: $(php artisan tinker --execute="echo DB::table('master_suppliers')->count();" 2>/dev/null)"
    echo "Spareparts: $(php artisan tinker --execute="echo DB::table('spareparts')->count();" 2>/dev/null)"
    echo "Order Lists: $(php artisan tinker --execute="echo DB::table('order_lists')->count();" 2>/dev/null)"
    echo "Purchase Orders: $(php artisan tinker --execute="echo DB::table('purchase_orders')->count();" 2>/dev/null)"
    echo "Inventory Items: $(php artisan tinker --execute="echo DB::table('inventory')->count();" 2>/dev/null)"
}

# Function to show recent sync logs
show_sync_logs() {
    print_status "Recent sync logs..."
    php artisan tinker --execute="\$logs = DB::table('sync_logs')->orderBy('created_at', 'desc')->limit(10)->get(); foreach(\$logs as \$log) { echo \$log->entity_type . ' - ' . \$log->status . ' - ' . \$log->created_at . PHP_EOL; }" 2>/dev/null
}

# Function to clear failed syncs
clear_failed_syncs() {
    print_warning "Clearing failed sync logs..."
    php artisan tinker --execute="DB::table('sync_logs')->where('status', 'failed')->delete(); echo 'Failed syncs cleared';" 2>/dev/null
    print_success "Failed syncs cleared"
}

# Function to backup database
backup_database() {
    print_status "Creating database backup..."
    php artisan db:backup
    print_success "Database backup created"
}

# Function to show help
show_help() {
    echo "🔄 WMS SITE SYNC HELPER SCRIPT"
    echo "=============================="
    echo ""
    echo "Usage: ./sync_helper.sh [command]"
    echo ""
    echo "Commands:"
    echo "  check       - Check database connection and site config"
    echo "  test        - Test sync (dry run)"
    echo "  sync        - Run full sync"
    echo "  status      - Check sync status"
    echo "  data        - Show data counts"
    echo "  logs        - Show recent sync logs"
    echo "  clear       - Clear failed syncs"
    echo "  backup      - Backup database"
    echo "  help        - Show this help"
    echo ""
    echo "Examples:"
    echo "  ./sync_helper.sh check"
    echo "  ./sync_helper.sh test"
    echo "  ./sync_helper.sh sync"
    echo ""
}

# Main script logic
main() {
    check_directory

    case "${1:-help}" in
        "check")
            check_database
            echo ""
            check_site_config
            ;;
        "test")
            test_sync
            ;;
        "sync")
            backup_database
            echo ""
            run_sync
            ;;
        "status")
            check_sync_status
            ;;
        "data")
            show_data_counts
            ;;
        "logs")
            show_sync_logs
            ;;
        "clear")
            clear_failed_syncs
            ;;
        "backup")
            backup_database
            ;;
        "help"|*)
            show_help
            ;;
    esac
}

# Run main function with all arguments
main "$@"
