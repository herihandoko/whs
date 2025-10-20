# 🔄 WMS HYBRID SYNCHRONIZATION JOURNEY

## 📋 OVERVIEW

Sistem WMS hybrid ini dirancang untuk beroperasi dalam dua mode:
- **HO (Head Office)**: Mode online dengan database MySQL + API endpoints
- **Site**: Mode offline dengan database MySQL/SQLite lokal + API client

**🆕 UPDATE: Sekarang menggunakan API-based sync untuk keamanan dan skalabilitas yang lebih baik!**

**🆕 UPDATE TERBARU: Single Endpoint Sync - 1 endpoint untuk sync bolak-balik!**

**📝 CATATAN**: Site bisa menggunakan MySQL atau SQLite tergantung kebutuhan:
- **MySQL**: Untuk site dengan infrastruktur yang baik
- **SQLite**: Untuk site dengan resource terbatas atau mobile deployment

## 🏗️ ARSITEKTUR SISTEM

```
┌─────────────────────────────────────────────────────────────┐
│                    HO (Head Office)                        │
│  ┌─────────────────┐    ┌─────────────────┐                │
│  │   MySQL DB      │    │   API Endpoints │                │
│  │   - Master Data │    │   - Sync API    │                │
│  │   - Transactions│    │   - Auth & Rate  │                │
│  │   - Inventory│  │   - Monitoring   │                │
│  └─────────────────┘    └─────────────────┘                │
└─────────────────────────────────────────────────────────────┘
                           ▲
                           │ HTTPS API
                           │ (Secure)
                    ┌──────┴──────┐
                    │             │
            ┌───────▼───────┐ ┌───▼────────┐
            │   Site A     │ │   Site B   │
            │ ┌───────────┐ │ │ ┌─────────┐ │
            │ │MySQL/SQL │ │ │ │MySQL/SQL│ │
            │ │ - Local   │ │ │ │ - Local │ │
            │ │ - Offline │ │ │ │ - Offline│ │
            │ └───────────┘ │ │ └─────────┘ │
            │ ┌───────────┐ │ │ ┌─────────┐ │
            │ │API Client │ │ │ │API Client│ │
            │ │ - Sync    │ │ │ │ - Sync  │ │
            │ │ - Retry   │ │ │ │ - Retry │ │
            │ └───────────┘ │ │ └─────────┘ │
            └───────────────┘ └─────────────┘
```

## ⚡ QUICK START GUIDE

### **Setup dalam 5 Menit:**

#### **1. Generate API Token (HO)**
```bash
cd /path/to/ho
php artisan tinker
>>> $user = App\Models\User::find(1);
>>> $token = $user->createToken('sync-token')->plainTextToken;
>>> echo $token;
# Copy token yang dihasilkan
```

#### **2. Setup Environment (Site)**
```bash
cd /path/to/site
# Edit .env
echo "HO_API_URL=https://ho.wms.com" >> .env
echo "SYNC_API_TOKEN=YOUR_TOKEN_HERE" >> .env
echo "SITE_ID=1" >> .env
```

#### **3. Test Connection**
```bash
# Test koneksi
curl -X GET "https://ho.wms.com/api/api/sync/health" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

**✅ Response yang diharapkan:**
```json
{
  "status": "healthy",
  "timestamp": "2025-10-11T12:04:47.672522Z",
  "version": "1.0.0",
  "database": {
    "connected": true,
    "driver": "mysql",
    "database": "db_wms"
  },
  "system": {
    "memory_usage": 0.78,
    "memory_used": "4 MB",
    "memory_limit": "512M",
    "php_version": "8.2.28",
    "laravel_version": "10.48.29"
  },
  "sync": {
    "recent_syncs": 0,
    "failed_syncs": 0,
    "success_rate": 100
  },
  "duration_ms": 3
}
```

#### **4. Run First Sync**
```bash
# Manual sync pertama
php artisan sync:api-data --direction=bidirectional
```

#### **5. Setup Auto Sync**
```bash
# Setup cron job
crontab -e
# Tambahkan: */15 * * * * cd /path/to/site && php artisan sync:api-data --direction=bidirectional
```

### **Verification:**
```bash
# Cek status
php artisan sync:status

# Cek logs
php artisan sync:view-errors
```

## 🚀 SINGLE ENDPOINT SYNC (RECOMMENDED)

### **Endpoint Utama:**
```http
POST /api/sync/sync-all
```

### **Cara Kerja:**
1. **Site hit 1 endpoint saja** di HO
2. **HO otomatis melakukan sync bolak-balik**:
   - 📥 **HO → Site**: Master data + Transactions + Inventory
   - 📤 **Site → HO**: Transactions + Inventory yang dikirim site

### **Step-by-Step Implementation:**

#### **1. Setup Environment Variables**
```bash
# Di file .env HO
HO_API_URL=https://ho.wms.com
SYNC_API_TOKEN=your-secure-token-here
SITE_ID=1

# Di file .env Site
HO_API_URL=https://ho.wms.com
SYNC_API_TOKEN=your-secure-token-here
SITE_ID=1
```

#### **2. Generate API Token**
```bash
# Method 1: Menggunakan script generator (Recommended)
php generate_token.php

# Method 2: Manual via tinker
php artisan tinker
>>> $user = App\Models\User::find(1);
>>> $token = $user->createToken('sync-token')->plainTextToken;
>>> echo $token;
```

**📝 Token yang dihasilkan:**
```
SYNC_API_TOKEN=1|9avbeqRewF0orw78yt0Pby3GciXZCGlIeIbdPWvw5d47873b
```

#### **3. Test Connectivity**
```bash
# Test koneksi ke HO
curl -X GET "https://ho.wms.com/api/sync/health" \
  -H "Authorization: Bearer YOUR_API_TOKEN"
```

#### **4. Manual Sync (Testing)**
```bash
# Site melakukan sync ke HO
curl -X POST "https://ho.wms.com/api/sync/sync-all" \
  -H "Authorization: Bearer YOUR_API_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "site_id": 1,
    "last_sync_time": "2025-10-10T00:00:00Z",
    "send_transactions": [
      {
        "type": "order_lists",
        "id": 123,
        "data": {...}
      }
    ],
    "send_inventory": [
      {
        "id": 456,
        "qty": 100,
        "data": {...}
      }
    ],
    "sync_timestamp": "2025-10-11T18:52:46Z"
  }'
```

#### **5. Automated Sync (Production)**
```bash
# Setup cron job di Site
# Crontab: */15 * * * * cd /path/to/site && php artisan sync:api-data --direction=bidirectional

# Atau gunakan command yang sudah ada
php artisan sync:midnight-sync
```

### **Response Format:**
```json
{
  "success": true,
  "message": "Bidirectional sync completed successfully",
  "results": {
    "master_data": {"success": true, "records": 150, "errors": []},
    "transactions_to_ho": {"success": true, "processed": 5, "errors": []},
    "transactions_from_ho": {"success": true, "records": 10, "errors": []},
    "inventory_to_ho": {"success": true, "processed": 3, "errors": []},
    "inventory_from_ho": {"success": true, "records": 25, "errors": []}
  },
  "sync_timestamp": "2025-10-11T18:52:46Z",
  "duration_ms": 1250,
  "site_id": 1
}
```

## 💰 PPN & PPH SYNC SUPPORT

### **Field yang di-sync:**
#### **Header Purchase Order:**
- `ppn_percentage`, `pph23_percentage`
- `ppn_amount`, `pph23_amount`
- `discount_percentage`, `discount_amount`
- `subtotal`, `subtotal_after_discount`, `grand_total`

#### **Detail Items:**
- `ppn_percentage`, `pph23_percentage`
- `ppn_amount`, `pph23_amount`
- `total_price` (sudah termasuk PPN/PPH)
- Field lainnya: `sparepart_id`, `nomor_part`, `nama_part`, `unit_price`, dll

### **Contoh Data yang di-sync:**
```json
{
  "purchase_orders": [
    {
      "id": 123,
      "nomor_po": "PO-001/2025",
      "ppn_percentage": 11.0,
      "pph23_percentage": 2.0,
      "ppn_amount": 110000,
      "pph23_amount": 20000,
      "details": [
        {
          "id": 456,
          "sparepart_id": 789,
          "nomor_part": "PART-001",
          "nama_part": "Sparepart Name",
          "unit_price": 100000,
          "ppn_percentage": 11.0,
          "pph23_percentage": 2.0,
          "ppn_amount": 11000,
          "pph23_amount": 2000,
          "total_price": 113000
        }
      ]
    }
  ]
}
```

## 🔧 TROUBLESHOOTING & MONITORING

### **1. Check Sync Status**
```bash
# Cek status sync
php artisan sync:status

# Cek health sync
php artisan sync:health-check

# Cek connectivity
php artisan sync:check-connectivity
```

### **2. View Sync Logs**
```bash
# Lihat log sync
php artisan sync:view-errors

# Lihat log detail
tail -f storage/logs/laravel.log | grep "sync"
```

### **3. Reset Failed Sync**
```bash
# Reset sync yang gagal
php artisan sync:reset-failed

# Process queue offline
php artisan sync:process-queue
```

### **4. Manual Sync Commands**
```bash
# Sync master data saja
php artisan sync:api-data --type=master --direction=ho-to-site

# Sync transactions saja
php artisan sync:api-data --type=transaction --direction=bidirectional

# Sync inventory saja
php artisan sync:api-data --type=inventory --direction=bidirectional

# Full sync dengan backup
php artisan sync:midnight-sync
```

### **5. Monitoring Endpoints**
```bash
# Cek status via API
curl -X GET "https://ho.wms.com/api/sync/monitor/status" \
  -H "Authorization: Bearer YOUR_API_TOKEN"

# Cek statistics
curl -X GET "https://ho.wms.com/api/sync/monitor/statistics" \
  -H "Authorization: Bearer YOUR_API_TOKEN"

# Cek conflicts
curl -X GET "https://ho.wms.com/api/sync/monitor/conflicts" \
  -H "Authorization: Bearer YOUR_API_TOKEN"
```

### **6. Common Issues & Solutions**

#### **Issue: Connection Timeout**
```bash
# Solution: Increase timeout
# Di .env
SYNC_TIMEOUT=60
SYNC_RETRY_ATTEMPTS=5
SYNC_RETRY_DELAY=10
```

#### **Issue: Rate Limit Exceeded**
```bash
# Solution: Reduce sync frequency
# Crontab: */30 * * * * (every 30 minutes instead of 15)
```

#### **Issue: Data Conflicts**
```bash
# Solution: Resolve conflicts
php artisan sync:resolve-conflicts --strategy=ho_wins
```

#### **Issue: Large Data Sync**
```bash
# Solution: Use batch sync
php artisan sync:batch-sync --batch-size=50 --delay=5
```

## 🗄️ DATABASE OPTIONS UNTUK SITE

### **MySQL (Recommended untuk Production):**
**Keuntungan:**
- ✅ **Performance tinggi** untuk data besar
- ✅ **Concurrent access** yang baik
- ✅ **ACID compliance** penuh
- ✅ **Advanced features** (triggers, stored procedures)
- ✅ **Better backup/restore** capabilities

**Kekurangan:**
- ❌ **Resource intensive** (RAM, CPU)
- ❌ **Setup lebih kompleks**
- ❌ **Perlu server database**

**Cocok untuk:**
- Site dengan infrastruktur yang baik
- Data volume tinggi
- Multiple users concurrent
- Production environment

### **SQLite (Untuk Resource Terbatas):**
**Keuntungan:**
- ✅ **Lightweight** dan simple
- ✅ **No server required**
- ✅ **File-based** database
- ✅ **Easy deployment**
- ✅ **Low resource usage**

**Kekurangan:**
- ❌ **Limited concurrent writes**
- ❌ **No network access**
- ❌ **Limited advanced features**
- ❌ **Performance terbatas untuk data besar**

**Cocok untuk:**
- Site dengan resource terbatas
- Single user atau few users
- Mobile/portable deployment
- Development/testing environment

## 🏢 HO vs SITE ROLES

### **HO Server (API Provider):**
- ✅ **Menyediakan API endpoints** untuk sync
- ✅ **Database MySQL** untuk master data
- ✅ **Tidak menjalankan sync commands**
- ✅ **Tidak perlu crontab** (passive server)
- ✅ **Monitoring dan health checks**
- ✅ **Authentication dan rate limiting**

### **Site Client (API Consumer):**
- ✅ **Menjalankan sync commands** (`sync:api-data`)
- ✅ **Database MySQL/SQLite** untuk offline operation
- ✅ **Call HO API** untuk sync data
- ✅ **Error handling dan retry mechanisms**
- ✅ **Offline queue management**
- ✅ **Perlu crontab** untuk scheduled sync

## 🔄 ERROR HANDLING & RETRY MECHANISMS

### **🚨 Saat Internet Putus atau Gagal:**

#### **1. Automatic Retry (Sudah Handle):**
- ✅ **Exponential Backoff** - Delay bertambah setiap retry
- ✅ **Max Retry Attempts** - Maksimal 3 kali retry
- ✅ **Circuit Breaker** - Stop retry jika terlalu banyak gagal
- ✅ **Offline Queue** - Simpan data untuk sync nanti

#### **2. Retry Timeline:**
```
Attempt 1: Immediate
Attempt 2: Wait 5 seconds
Attempt 3: Wait 10 seconds
Attempt 4: Wait 20 seconds
Max Attempts: 3 (berhenti)
```

#### **3. Offline Queue System:**
```
Internet Putus → Data masuk Offline Queue → Internet Kembali → Process Queue
```

#### **4. Error Classification:**
- **Network Error** → Retry dengan backoff
- **Authentication Error** → Stop retry (perlu fix manual)
- **Server Error** → Retry dengan backoff
- **Rate Limit** → Retry dengan delay
- **Validation Error** → Stop retry (perlu fix data)

### **📋 Error Handling Flow:**

#### **Scenario 1: Internet Putus Saat Sync**
```
1. Site mulai sync → Internet putus
2. System detect connection error
3. Data masuk Offline Queue
4. Internet kembali → Process queue otomatis
5. Sync berlanjut dari data yang belum ter-sync
```

#### **Scenario 2: HO Server Down**
```
1. Site call HO API → Server error
2. System retry dengan exponential backoff
3. Max attempts reached → Data masuk Offline Queue
4. HO server kembali → Process queue
5. Sync berlanjut dari data yang belum ter-sync
```

#### **Scenario 3: Partial Sync Failure**
```
1. Sync 100 records → 50 berhasil, 50 gagal
2. System log failed records
3. Retry failed records dengan backoff
4. Success records tidak di-sync ulang
5. Hanya failed records yang di-retry
```

### **⚙️ Configuration untuk Error Handling:**

```bash
# Error Handling Settings
SYNC_MAX_RETRIES=3                    # Max retry attempts
SYNC_RETRY_DELAY=5                   # Initial delay (seconds)
SYNC_EXPONENTIAL_BACKOFF=true        # Enable exponential backoff
SYNC_MAX_BACKOFF_DELAY=300           # Max delay (5 minutes)
SYNC_CIRCUIT_BREAKER_THRESHOLD=5     # Stop retry after 5 failures
SYNC_CIRCUIT_BREAKER_TIMEOUT=600     # Wait 10 minutes before retry

# Offline Queue Settings
SYNC_OFFLINE_QUEUE_SIZE=1000         # Max queue size
SYNC_OFFLINE_MODE=true               # Enable offline mode
```

### **🔧 Commands untuk Error Handling:**

```bash
# Check offline queue status
php artisan sync:status

# Process offline queue manually
php artisan sync:process-queue

# Check connectivity
php artisan sync:check-connectivity

# Reset failed syncs
php artisan sync:reset-failed

# View error logs
php artisan sync:view-errors
```

## ⏰ LARAVEL SCHEDULER CONFIGURATION

### **🔧 Laravel Scheduler (Recommended):**

**✅ SUDAH DIIMPLEMENTASI DI `app/Console/Kernel.php`!**
- ✅ **Centralized scheduling** - Semua di satu tempat
- ✅ **Laravel native** - Built-in scheduler
- ✅ **Advanced features** - Overlapping prevention, background execution
- ✅ **Easy monitoring** - Built-in logging dan debugging
- ✅ **Dynamic timing** - Setiap site bisa punya timing berbeda

## 🕐 DYNAMIC SYNC TIMING (STAGGERED SYNC)

### **🎯 Multiple Sites dengan Timing Berbeda:**

**✅ SUDAH DIIMPLEMENTASI!** Setiap site bisa punya timing sync yang berbeda untuk menghindari konflik.

#### **📋 Default Sync Timings:**
- **Site-001 (Jakarta)**: 00:00
- **Site-002 (Surabaya)**: 00:15  
- **Site-003 (Bandung)**: 00:30
- **Site-004 (Medan)**: 00:45
- **Site-005 (Makassar)**: 01:00
- **Site-006 (Bali)**: 01:30

#### **⚙️ Setup Dynamic Timing:**

**1. Set SITE_ID di .env setiap site:**
```env
# Di site Jakarta
SITE_ID=site-001

# Di site Surabaya  
SITE_ID=site-002

# Di site Bandung
SITE_ID=site-003
```

**2. Laravel Scheduler otomatis:**
- ✅ **Baca** `SITE_ID` dari environment
- ✅ **Query** database untuk timing site tersebut
- ✅ **Schedule** `sync:midnight-sync` di waktu yang tepat
- ✅ **Tidak bentrok** antar site karena timing berbeda

#### **🔧 Manage Sync Timing Commands:**

```bash
# List semua sync timings
php artisan sync:timing list

# Set timing untuk site baru
php artisan sync:timing set --site=site-007 --hour=2 --minute=0 --description="Site Yogyakarta"

# Enable/disable sync
php artisan sync:timing enable --site=site-001
php artisan sync:timing disable --site=site-001

# Reset semua timings
php artisan sync:timing reset
```

#### **📊 Timeline Sync (Tidak Bentrok):**
```
23:30 - Backup (semua site)
00:00 - Site-001 (Jakarta)
00:15 - Site-002 (Surabaya)
00:30 - Site-003 (Bandung)  
00:45 - Site-004 (Medan)
01:00 - Site-005 (Makassar)
01:30 - Site-006 (Bali)
```

#### **🔍 Verify Schedule:**
```bash
# Cek schedule untuk site tertentu
SITE_ID=site-002 php artisan schedule:list

# Test dengan site berbeda
SITE_ID=site-004 php artisan schedule:list
```

### **📋 Scheduled Tasks (Sudah di Kernel.php):**

```php
// Backup Before Sync (Daily at 23:30)
$schedule->command('sync:backup-before-sync')
    ->dailyAt('23:30')
    ->name('backup-before-sync')
    ->description('Backup before sync at 23:30')
    ->withoutOverlapping()
    ->runInBackground();

// Midnight Sync (Full Sync) - Daily at 00:00
$schedule->command('sync:midnight-sync')
    ->dailyAt('00:00')
    ->name('midnight-sync')
    ->description('Full sync at midnight')
    ->withoutOverlapping()
    ->runInBackground();

// Master Data Sync (Every 6 hours)
$schedule->command('sync:api-data', ['--type=master', '--direction=ho-to-site'])
    ->everySixHours()
    ->name('master-data-sync')
    ->description('Master data sync every 6 hours')
    ->withoutOverlapping()
    ->runInBackground();

// Transaction Sync (Every 2 hours)
$schedule->command('sync:api-data', ['--type=transaction', '--direction=bidirectional'])
    ->everyTwoHours()
    ->name('transaction-sync')
    ->description('Transaction sync every 2 hours')
    ->withoutOverlapping()
    ->runInBackground();

// Inventory Sync (Every 30 minutes)
$schedule->command('sync:api-data', ['--type=inventory', '--direction=bidirectional'])
    ->everyThirtyMinutes()
    ->name('inventory-sync')
    ->description('Inventory sync every 30 minutes')
    ->withoutOverlapping()
    ->runInBackground();

// Connectivity Check (Every 5 minutes)
$schedule->command('sync:check-connectivity')
    ->everyFiveMinutes()
    ->name('connectivity-check')
    ->description('Check connectivity every 5 minutes')
    ->withoutOverlapping()
    ->runInBackground();

// Process Offline Queue (Every 10 minutes)
$schedule->command('sync:process-queue')
    ->everyTenMinutes()
    ->name('process-offline-queue')
    ->description('Process offline queue every 10 minutes')
    ->withoutOverlapping()
    ->runInBackground();

// Health Check (Every hour)
$schedule->command('sync:health-check')
    ->hourly()
    ->name('health-check')
    ->description('Health check every hour')
    ->withoutOverlapping()
    ->runInBackground();
```

### **📅 Timeline Harian:**
```
23:30 - Backup before sync
00:00 - Midnight full sync
00:30 - Inventory sync (every 30 min)
01:00 - Inventory sync
01:30 - Inventory sync
02:00 - Transaction sync (every 2 hours)
02:30 - Inventory sync
03:00 - Inventory sync
...
06:00 - Master data sync
06:30 - Inventory sync
...
```

### **⚙️ Setup Laravel Scheduler:**

#### **1. Crontab Setup (Hanya 1 baris!):**
```bash
# Add to crontab (only one line needed!)
* * * * * cd /path/to/your/project && php artisan schedule:run >> /dev/null 2>&1
```

#### **2. Commands untuk Monitoring:**
```bash
# List all scheduled tasks
php artisan schedule:list

# Run scheduler manually
php artisan schedule:run

# Check scheduler status
php artisan schedule:work

# View scheduler logs
tail -f storage/logs/laravel.log
```

### **🔧 Advanced Features:**

#### **1. Overlapping Prevention:**
```php
->withoutOverlapping()  // Prevent duplicate runs
```

#### **2. Background Execution:**
```php
->runInBackground()    // Non-blocking execution
```

#### **3. Task Naming:**
```php
->name('task-name')    // For monitoring
->description('Task description')  // For documentation
```

#### **4. Conditional Scheduling:**
```php
->when(function () {
    return config('sync.enabled');
})
```

## ⏰ CRONTAB CONFIGURATION

### **🆕 LARAVEL SCHEDULER vs MANUAL CRONTAB:**

#### **✅ Laravel Scheduler (Recommended - SUDAH DIIMPLEMENTASI):**
```bash
# Hanya 1 baris crontab yang diperlukan!
* * * * * cd /path/to/your/project && php artisan schedule:run >> /dev/null 2>&1
```

**Keuntungan Laravel Scheduler:**
- ✅ **Centralized** - Semua schedule di `app/Console/Kernel.php`
- ✅ **Version Control** - Schedule ikut commit/merge
- ✅ **Advanced Features** - Overlapping prevention, background execution
- ✅ **Easy Monitoring** - Built-in logging dan debugging
- ✅ **Team Collaboration** - Developer bisa lihat dan edit schedule
- ✅ **Conditional Logic** - Bisa pakai if/else dalam schedule
- ✅ **Error Handling** - Built-in retry dan error management

#### **❌ Manual Crontab (Tidak Recommended):**
```bash
# Banyak baris crontab yang diperlukan
0 0 * * * php artisan sync:midnight-sync
0 */6 * * * php artisan sync:api-data --type=master
0 */2 * * * php artisan sync:api-data --type=transaction
*/30 * * * * php artisan sync:api-data --type=inventory
*/5 * * * * php artisan sync:check-connectivity
*/10 * * * * php artisan sync:process-queue
0 * * * * php artisan sync:health-check
```

**Kekurangan Manual Crontab:**
- ❌ **Scattered** - Schedule tersebar di crontab
- ❌ **No Version Control** - Tidak ikut commit/merge
- ❌ **No Advanced Features** - Tidak ada overlapping prevention
- ❌ **Hard to Monitor** - Sulit debugging dan monitoring
- ❌ **No Team Collaboration** - Developer tidak bisa lihat schedule
- ❌ **No Conditional Logic** - Tidak bisa pakai if/else
- ❌ **No Error Handling** - Tidak ada built-in retry

### **🚀 SETUP LARAVEL SCHEDULER:**

#### **1. Crontab Setup (Hanya 1 baris!):**
```bash
# Edit crontab
crontab -e

# Add this line (replace /path/to/your/project with actual path)
* * * * * cd /Users/herihandoko/Sites/wms && php artisan schedule:run >> /dev/null 2>&1
```

#### **2. Verify Setup:**
```bash
# Check if crontab is set
crontab -l

# Test scheduler manually
php artisan schedule:run

# List all scheduled tasks
php artisan schedule:list
```

#### **3. Monitoring Commands:**
```bash
# View scheduler status
php artisan schedule:work

# Check specific task
php artisan schedule:list --name=midnight-sync

# View scheduler logs
tail -f storage/logs/laravel.log

# Check sync status
php artisan sync:status
```

#### **4. Troubleshooting:**
```bash
# Check if scheduler is running
ps aux | grep "schedule:run"

# Check sync connectivity
php artisan sync:check-connectivity

# Process offline queue manually
php artisan sync:process-queue

# Reset failed syncs
php artisan sync:reset-failed
```

### **HO Server:**
```bash
# HO TIDAK PERLU CRONTAB
# HO hanya menyediakan API endpoints (passive server)
# Tidak ada scheduled tasks di HO
```

### **Site Client:**

#### **✅ LARAVEL SCHEDULER (Recommended - SUDAH DIIMPLEMENTASI):**
```bash
# Hanya 1 baris crontab yang diperlukan!
* * * * * cd /Users/herihandoko/Sites/wms && php artisan schedule:run >> /dev/null 2>&1
```

**✅ SUDAH DIIMPLEMENTASI DI `app/Console/Kernel.php`!**
- ✅ **Semua schedule** sudah ada di Kernel.php
- ✅ **Advanced features** - Overlapping prevention, background execution
- ✅ **Easy monitoring** - Built-in logging dan debugging
- ✅ **Version control** - Schedule ikut commit/merge

#### **❌ MANUAL CRONTAB (Tidak Recommended):**
```bash
# Site PERLU CRONTAB untuk scheduled sync
# Edit crontab: crontab -e

# ⚠️ PENTING: Crontab sudah otomatis berurutan berdasarkan waktu!
# Linux cron daemon akan menjalankan task sesuai jadwal yang ditentukan

# Backup before sync (23:30) - Daily (JALAN PERTAMA)
30 23 * * * cd /path/to/wms && php artisan sync:backup-before-sync

# Midnight sync (00:00) - Full sync (JALAN KEDUA)
0 0 * * * cd /path/to/wms && php artisan sync:api-data --type=all

# Master data sync (06:00) - Daily (JALAN KETIGA)
0 6 * * * cd /path/to/wms && php artisan sync:api-data --type=master_data

# Transaction sync (every 2 hours) - Frequent (JALAN BERKALA)
0 */2 * * * cd /path/to/wms && php artisan sync:api-data --type=transaction

# Inventory sync (every 30 minutes) - Real-time (JALAN BERKALA)
*/30 * * * * cd /path/to/wms && php artisan sync:api-data --type=inventory

# Health check (every 5 minutes) (JALAN BERKALA)
*/5 * * * * cd /path/to/wms && php artisan sync:check-connectivity
```

### **🚀 SETUP LARAVEL SCHEDULER:**

#### **1. Crontab Setup (Hanya 1 baris!):**
```bash
# Edit crontab
crontab -e

# Add this line (replace /path/to/your/project with actual path)
* * * * * cd /Users/herihandoko/Sites/wms && php artisan schedule:run >> /dev/null 2>&1
```

#### **2. Verify Setup:**
```bash
# Check if crontab is set
crontab -l

# Test scheduler manually
php artisan schedule:run

# List all scheduled tasks
php artisan schedule:list
```

#### **3. Monitoring Commands:**
```bash
# View scheduler status
php artisan schedule:work

# Check specific task
php artisan schedule:list --name=midnight-sync

# View scheduler logs
tail -f storage/logs/laravel.log

# Check sync status
php artisan sync:status
```

#### **4. Troubleshooting:**
```bash
# Check if scheduler is running
ps aux | grep "schedule:run"

# Check sync connectivity
php artisan sync:check-connectivity

# Process offline queue manually
php artisan sync:process-queue

# Reset failed syncs
php artisan sync:reset-failed
```

### **Crontab Examples (Legacy - Tidak Recommended):**

#### **Basic Setup (Minimal):**
```bash
# Midnight sync only
0 0 * * * cd /path/to/wms && php artisan sync:api-data
```

#### **Production Setup (Legacy - Tidak Recommended):**
```bash
# Full production crontab - SUDAH OTOMATIS BERURUTAN BERDASARKAN WAKTU
# Linux cron daemon akan menjalankan sesuai jadwal yang ditentukan

# 1. Backup before sync (23:30) - Daily
30 23 * * * cd /path/to/wms && php artisan sync:backup-before-sync

# 2. Midnight sync (00:00) - Full sync
0 0 * * * cd /path/to/wms && php artisan sync:api-data --type=all

# 3. Master data sync (06:00) - Daily
0 6 * * * cd /path/to/wms && php artisan sync:api-data --type=master_data

# 4. Transaction sync (every 2 hours) - Frequent
0 */2 * * * cd /path/to/wms && php artisan sync:api-data --type=transaction

# 5. Inventory sync (every 30 minutes) - Real-time
*/30 * * * * cd /path/to/wms && php artisan sync:api-data --type=inventory

# 6. Health check (every 5 minutes)
*/5 * * * * cd /path/to/wms && php artisan sync:check-connectivity
```

#### **High Frequency Setup (Legacy - Tidak Recommended):**
```bash
# For sites with good connectivity
0 0 * * * cd /path/to/wms && php artisan sync:api-data --type=all
*/15 * * * * cd /path/to/wms && php artisan sync:api-data --type=transaction
*/10 * * * * cd /path/to/wms && php artisan sync:api-data --type=inventory
*/5 * * * * cd /path/to/wms && php artisan sync:check-connectivity
```

### **📊 PERBANDINGAN LARAVEL SCHEDULER vs MANUAL CRONTAB:**

| Feature | Laravel Scheduler | Manual Crontab |
|---------|------------------|----------------|
| **Setup** | ✅ 1 baris crontab | ❌ Banyak baris crontab |
| **Centralized** | ✅ Di Kernel.php | ❌ Tersebar di crontab |
| **Version Control** | ✅ Ikut commit/merge | ❌ Tidak ikut commit |
| **Team Collaboration** | ✅ Developer bisa lihat | ❌ Sulit di-share |
| **Advanced Features** | ✅ Overlapping prevention | ❌ Tidak ada |
| **Background Execution** | ✅ Built-in | ❌ Manual setup |
| **Error Handling** | ✅ Built-in retry | ❌ Tidak ada |
| **Monitoring** | ✅ Built-in logging | ❌ Manual setup |
| **Conditional Logic** | ✅ Bisa pakai if/else | ❌ Tidak bisa |
| **Maintenance** | ✅ Easy | ❌ Sulit |

### **🎯 KESIMPULAN:**

- ✅ **Laravel Scheduler** - Recommended (SUDAH DIIMPLEMENTASI)
- ❌ **Manual Crontab** - Legacy (Tidak Recommended)
- ✅ **Setup mudah** - Hanya 1 baris crontab
- ✅ **Advanced features** - Overlapping prevention, background execution
- ✅ **Easy monitoring** - Built-in logging dan debugging

### **🚀 CARA SETUP LARAVEL SCHEDULER:**

#### **1. Crontab Setup (Hanya 1 baris!):**
```bash
# Edit crontab
crontab -e

# Add this line (replace /path/to/your/project with actual path)
* * * * * cd /Users/herihandoko/Sites/wms && php artisan schedule:run >> /dev/null 2>&1
```

#### **2. Verify Setup:**
```bash
# Check if crontab is set
crontab -l

# Test scheduler manually
php artisan schedule:run

# List all scheduled tasks
php artisan schedule:list
```

#### **3. Monitoring Commands:**
```bash
# View scheduler status
php artisan schedule:work

# Check specific task
php artisan schedule:list --name=midnight-sync

# View scheduler logs
tail -f storage/logs/laravel.log

# Check sync status
php artisan sync:status
```

#### **4. Troubleshooting:**
```bash
# Check if scheduler is running
ps aux | grep "schedule:run"

# Check sync connectivity
php artisan sync:check-connectivity

# Process offline queue manually
php artisan sync:process-queue

# Reset failed syncs
php artisan sync:reset-failed
```

## ⚙️ ENVIRONMENT VARIABLES

### **Required Environment Variables:**

#### **HO Server (.env):**
```bash
# API Configuration (REQUIRED)
HO_API_URL=https://ho.wms.com
SYNC_API_TOKEN=your_secure_api_token_here

# Basic Configuration
SYNC_TIMEOUT=30
SYNC_RETRY_ATTEMPTS=3
SYNC_RETRY_DELAY=5
SYNC_RATE_LIMIT=60

# Monitoring (RECOMMENDED)
SYNC_ALERT_EMAIL=admin@wms.com
SYNC_ALERT_SLACK_WEBHOOK=https://hooks.slack.com/services/...
```

#### **Site Client (.env):**
```bash
# HO Server API Configuration (REQUIRED)
HO_API_URL=https://ho.wms.com
SYNC_API_TOKEN=your_secure_api_token_here

# Basic Configuration
SYNC_TIMEOUT=30
SYNC_RETRY_ATTEMPTS=3
SYNC_RETRY_DELAY=5
SYNC_RATE_LIMIT=60

# Site Configuration
SITE_ID=site-001
SYNC_OFFLINE_MODE=true
```

## 🔑 BEARER TOKEN SETUP

### **📋 CARA DAPET BEARER TOKEN:**

#### **1. Generate Token di HO Server:**
```bash
# Login ke HO server
php artisan tinker

# Generate token untuk site
$user = User::find(1); // atau user yang punya akses sync
$token = $user->createToken('sync-token')->plainTextToken;
echo $token;
```

#### **2. Atau via Artisan Command:**
```bash
# Buat command untuk generate token
php artisan make:command GenerateSyncToken
```

#### **3. Atau Manual di Database:**
```sql
-- Insert ke personal_access_tokens table
INSERT INTO personal_access_tokens (tokenable_type, tokenable_id, name, token, abilities, created_at, updated_at) 
VALUES ('App\\Models\\User', 1, 'sync-token', 'your-generated-token', '["sync"]', NOW(), NOW());
```

### **⚙️ SETUP TOKEN:**

#### **1. Di HO Server (.env):**
```env
# Generate token untuk site
SYNC_API_TOKEN=your-generated-token-here
```

#### **2. Di Site Server (.env):**
```env
# Token yang sama untuk akses HO API
HO_API_URL=https://ho.yourdomain.com
API_TOKEN=your-generated-token-here
```

### **✅ TEST TOKEN:**
```bash
# Test apakah token valid
curl -H "Authorization: Bearer your-token" \
     -H "Accept: application/json" \
     https://ho.yourdomain.com/api/sync/health
```

### **🔒 SECURITY:**
- Token **unique** per site
- Token **expire** bisa di-set
- Token **revoke** kalau perlu
- **Rate limiting** per token

### **Optional Environment Variables:**

```bash
# Sync Batch Configuration
SYNC_BATCH_SIZE=100
SYNC_MAX_RECORDS=1000
SYNC_INTERVAL=3600

# Master Data Sync
SYNC_MASTER_DATA_ENABLED=true
SYNC_MASTER_DATA_INTERVAL=86400
SYNC_MASTER_DATA_MAX_AGE=30

# Transaction Sync
SYNC_TRANSACTIONS_ENABLED=true
SYNC_TRANSACTIONS_INTERVAL=3600
SYNC_TRANSACTIONS_MAX_AGE=7

# Inventory Sync
SYNC_INVENTORY_ENABLED=true
SYNC_INVENTORY_INTERVAL=1800
SYNC_INVENTORY_MAX_AGE=1

# Error Handling
SYNC_MAX_RETRIES=3
SYNC_EXPONENTIAL_BACKOFF=true
SYNC_MAX_BACKOFF_DELAY=300
SYNC_CIRCUIT_BREAKER_THRESHOLD=5
SYNC_CIRCUIT_BREAKER_TIMEOUT=600

# Logging
SYNC_LOGGING_ENABLED=true
SYNC_LOG_LEVEL=info
SYNC_LOG_REQUESTS=true
SYNC_LOG_RESPONSES=true
SYNC_LOG_ERRORS=true
SYNC_LOG_PERFORMANCE=true
SYNC_MAX_LOG_ENTRIES=10000

# Monitoring
SYNC_MONITORING_ENABLED=true
SYNC_HEALTH_CHECK_INTERVAL=300
SYNC_PERFORMANCE_THRESHOLD=5000
SYNC_ERROR_THRESHOLD=10

# Security
SYNC_REQUIRE_HTTPS=true
SYNC_ALLOWED_IPS=
SYNC_BLOCKED_IPS=
SYNC_API_KEY_ROTATION=false
SYNC_API_KEY_ROTATION_INTERVAL=2592000

# Performance
SYNC_ENABLE_COMPRESSION=true
SYNC_COMPRESSION_LEVEL=6
SYNC_ENABLE_CACHING=true
SYNC_CACHE_TTL=3600
SYNC_ENABLE_PARALLEL=false
SYNC_MAX_PARALLEL_REQUESTS=3

# Site Configuration
SYNC_SITE_TIMEZONE=Asia/Jakarta
SYNC_OFFLINE_QUEUE_SIZE=1000

# Backup
SYNC_BACKUP_ENABLED=true
SYNC_BACKUP_BEFORE_SYNC=true
SYNC_BACKUP_RETENTION_DAYS=7
SYNC_BACKUP_COMPRESSION=true
```

## 🔌 API ENDPOINTS

### **HO Server API Endpoints:**

```bash
# Master Data Endpoints
GET  /api/sync/master-data/{site_id?}     # Get master data for site
GET  /api/sync/master-data                 # Get master data for all sites

# Transaction Endpoints  
POST /api/sync/transactions               # Receive transactions from site
GET  /api/sync/transactions/{site_id}     # Get transactions for site

# Inventory Endpoints
POST /api/sync/inventory                 # Receive inventory from site
GET  /api/sync/inventory/{site_id}       # Get inventory for site

# Health & Monitoring
GET  /api/sync/health                    # Health check endpoint
GET  /api/sync/monitor/status            # Sync status
GET  /api/sync/monitor/statistics        # Sync statistics
GET  /api/sync/monitor/logs              # Sync logs
GET  /api/sync/monitor/conflicts         # Sync conflicts

# Bulk Operations
POST /api/sync/bulk/master-data          # Bulk master data sync
POST /api/sync/bulk/transactions         # Bulk transaction sync
POST /api/sync/bulk/inventory            # Bulk inventory sync
```

### **Authentication:**
- **Method**: Bearer Token
- **Header**: `Authorization: Bearer YOUR_API_TOKEN`
- **Rate Limiting**: 60 requests/minute (configurable)

### **Response Format:**
```json
{
  "success": true,
  "data": {...},
  "sync_timestamp": "2024-01-01T00:00:00Z",
  "records_count": 100,
  "duration_ms": 1500
}
```

## 📊 ENTITAS YANG DISINKRONKAN

### 1. **Master Data (HO → Site)**
- `MasterDataLokasi` - Data lokasi warehouse
- `MasterJenisBarang` - Jenis barang
- `MasterSupplier` - Data supplier
- `MasterJabatan` - Jabatan user
- `Sparepart` - Master sparepart
- `User` - Data user dan akses

### 2. **Transaksi Bisnis (Bidirectional)**
- `OrderList` (OL) - Order list
- `PurchaseOrder` (PO) - Purchase order
- `DeliveryOrder` (DO) - Delivery order
- `PermohonanBarang` (WO) - Work order
- `StockOpname` - Stock opname

### 3. **Inventory (Bidirectional)**
- `Inventory` - Stock inventory per lokasi
- `StockOpnameDetail` - Detail stock opname

## 🔄 JOURNEY SINKRONISASI

### **PHASE 1: SETUP AWAL**

#### 1.1 Konfigurasi Environment

**HO Server Environment (.env):**
```bash
# Basic App Configuration
APP_ENV=production
APP_DEBUG=false
APP_URL=https://ho.wms.com

# Database Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wms_ho
DB_USERNAME=wms_user
DB_PASSWORD=secure_password

# Sync API Configuration
HO_API_URL=https://ho.wms.com
SYNC_API_TOKEN=your_secure_api_token_here
SYNC_TIMEOUT=30
SYNC_RETRY_ATTEMPTS=3
SYNC_RETRY_DELAY=5
SYNC_RATE_LIMIT=60

# Sync Batch Configuration
SYNC_BATCH_SIZE=100
SYNC_MAX_RECORDS=1000
SYNC_INTERVAL=3600

# Master Data Sync
SYNC_MASTER_DATA_ENABLED=true
SYNC_MASTER_DATA_INTERVAL=86400
SYNC_MASTER_DATA_MAX_AGE=30

# Transaction Sync
SYNC_TRANSACTIONS_ENABLED=true
SYNC_TRANSACTIONS_INTERVAL=3600
SYNC_TRANSACTIONS_MAX_AGE=7

# Inventory Sync
SYNC_INVENTORY_ENABLED=true
SYNC_INVENTORY_INTERVAL=1800
SYNC_INVENTORY_MAX_AGE=1

# Error Handling
SYNC_MAX_RETRIES=3
SYNC_RETRY_DELAY=5
SYNC_EXPONENTIAL_BACKOFF=true
SYNC_MAX_BACKOFF_DELAY=300
SYNC_CIRCUIT_BREAKER_THRESHOLD=5
SYNC_CIRCUIT_BREAKER_TIMEOUT=600

# Logging
SYNC_LOGGING_ENABLED=true
SYNC_LOG_LEVEL=info
SYNC_LOG_REQUESTS=true
SYNC_LOG_RESPONSES=true
SYNC_LOG_ERRORS=true
SYNC_LOG_PERFORMANCE=true
SYNC_MAX_LOG_ENTRIES=10000

# Monitoring
SYNC_MONITORING_ENABLED=true
SYNC_HEALTH_CHECK_INTERVAL=300
SYNC_PERFORMANCE_THRESHOLD=5000
SYNC_ERROR_THRESHOLD=10
SYNC_ALERT_EMAIL=admin@wms.com
SYNC_ALERT_SLACK_WEBHOOK=https://hooks.slack.com/services/...

# Security
SYNC_REQUIRE_HTTPS=true
SYNC_ALLOWED_IPS=
SYNC_BLOCKED_IPS=
SYNC_API_KEY_ROTATION=false
SYNC_API_KEY_ROTATION_INTERVAL=2592000

# Performance
SYNC_ENABLE_COMPRESSION=true
SYNC_COMPRESSION_LEVEL=6
SYNC_ENABLE_CACHING=true
SYNC_CACHE_TTL=3600
SYNC_ENABLE_PARALLEL=false
SYNC_MAX_PARALLEL_REQUESTS=3

# Site Configuration
SITE_ID=site-001
SYNC_SITE_TIMEZONE=Asia/Jakarta
SYNC_OFFLINE_MODE=false
SYNC_OFFLINE_QUEUE_SIZE=1000

# Backup
SYNC_BACKUP_ENABLED=true
SYNC_BACKUP_BEFORE_SYNC=true
SYNC_BACKUP_RETENTION_DAYS=7
SYNC_BACKUP_COMPRESSION=true
```

**Site Client Environment (.env):**

**Option 1: MySQL (Recommended untuk production)**
```bash
# Basic App Configuration
APP_ENV=production
APP_DEBUG=false
APP_URL=https://site1.wms.com

# Database Configuration (MySQL for offline)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wms_site1
DB_USERNAME=wms_site1_user
DB_PASSWORD=secure_password
APP_OFFLINE_MODE=true
```

**Option 2: SQLite (Untuk resource terbatas)**
```bash
# Basic App Configuration
APP_ENV=production
APP_DEBUG=false
APP_URL=https://site1.wms.com

# Database Configuration (SQLite for offline)
DB_CONNECTION=sqlite
DB_DATABASE=/path/to/site1_wms.sqlite
APP_OFFLINE_MODE=true
```

# HO Server API Configuration
HO_API_URL=https://ho.wms.com
SYNC_API_TOKEN=your_secure_api_token_here
SYNC_TIMEOUT=30
SYNC_RETRY_ATTEMPTS=3
SYNC_RETRY_DELAY=5
SYNC_RATE_LIMIT=60

# Sync Configuration
SYNC_BATCH_SIZE=100
SYNC_MAX_RECORDS=1000
SYNC_INTERVAL=3600

# Master Data Sync
SYNC_MASTER_DATA_ENABLED=true
SYNC_MASTER_DATA_INTERVAL=86400
SYNC_MASTER_DATA_MAX_AGE=30

# Transaction Sync
SYNC_TRANSACTIONS_ENABLED=true
SYNC_TRANSACTIONS_INTERVAL=3600
SYNC_TRANSACTIONS_MAX_AGE=7

# Inventory Sync
SYNC_INVENTORY_ENABLED=true
SYNC_INVENTORY_INTERVAL=1800
SYNC_INVENTORY_MAX_AGE=1

# Error Handling
SYNC_MAX_RETRIES=3
SYNC_RETRY_DELAY=5
SYNC_EXPONENTIAL_BACKOFF=true
SYNC_MAX_BACKOFF_DELAY=300
SYNC_CIRCUIT_BREAKER_THRESHOLD=5
SYNC_CIRCUIT_BREAKER_TIMEOUT=600

# Logging
SYNC_LOGGING_ENABLED=true
SYNC_LOG_LEVEL=info
SYNC_LOG_REQUESTS=true
SYNC_LOG_RESPONSES=true
SYNC_LOG_ERRORS=true
SYNC_LOG_PERFORMANCE=true
SYNC_MAX_LOG_ENTRIES=10000

# Monitoring
SYNC_MONITORING_ENABLED=true
SYNC_HEALTH_CHECK_INTERVAL=300
SYNC_PERFORMANCE_THRESHOLD=5000
SYNC_ERROR_THRESHOLD=10

# Security
SYNC_REQUIRE_HTTPS=true
SYNC_ALLOWED_IPS=
SYNC_BLOCKED_IPS=

# Performance
SYNC_ENABLE_COMPRESSION=true
SYNC_COMPRESSION_LEVEL=6
SYNC_ENABLE_CACHING=true
SYNC_CACHE_TTL=3600
SYNC_ENABLE_PARALLEL=false
SYNC_MAX_PARALLEL_REQUESTS=3

# Site Configuration
SITE_ID=site-001
SYNC_SITE_TIMEZONE=Asia/Jakarta
SYNC_OFFLINE_MODE=true
SYNC_OFFLINE_QUEUE_SIZE=1000

# Backup
SYNC_BACKUP_ENABLED=true
SYNC_BACKUP_BEFORE_SYNC=true
SYNC_BACKUP_RETENTION_DAYS=7
SYNC_BACKUP_COMPRESSION=true
```

#### 1.2 Database Setup

**HO Server Setup:**
```bash
# HO - Setup MySQL + API Endpoints
php artisan migrate
php artisan db:seed
php artisan config:cache
php artisan route:cache

# HO tidak perlu menjalankan sync commands
# HO hanya menyediakan API endpoints
```

**Site Client Setup:**

**Option 1: MySQL Setup (Recommended)**
```bash
# Site - Setup MySQL + API Client
php artisan migrate
php artisan config:cache

# Test API connectivity dari Site ke HO
php artisan sync:api-data --dry-run
```

**Option 2: SQLite Setup (Untuk resource terbatas)**
```bash
# Site - Setup SQLite + API Client
php artisan migrate --database=sqlite
php artisan config:cache

# Test API connectivity dari Site ke HO
php artisan sync:api-data --dry-run
```

### **PHASE 2: OPERASI HARIAN**

#### 2.1 Master Data Sync (HO → Site) via API
**Frequency**: Daily atau saat ada perubahan
**Command** (dijalankan di **SITE**): 
```bash
# New API-based sync command (SITE)
php artisan sync:api-data --direction=ho_to_site --type=master_data --site=1

# Legacy command (still supported) (SITE)
php artisan sync:data --direction=ho_to_site --type=master_data --site=1
```

**Journey**:
1. HO mengupdate master data (supplier, sparepart, user)
2. **Site** call HO API endpoint `/api/sync/master-data/{site_id}`
3. HO API return master data dengan authentication
4. **Site** process dan update local database
5. Conflict resolution: HO wins (master data)
6. Comprehensive error handling dan retry mechanism

#### 2.2 Transaction Sync (Site → HO) via API
**Frequency**: Real-time saat online, batch saat offline
**Command** (dijalankan di **SITE**):
```bash
# New API-based sync command (SITE)
php artisan sync:api-data --direction=site_to_ho --type=transaction --site=1

# Legacy command (still supported) (SITE)
php artisan sync:data --direction=site_to_ho --type=transaction --site=1
```

**Journey**:
1. **Site** create transaksi offline (OL, PO, DO, WO)
2. System mark sebagai `is_offline_created=true`
3. Saat online, **Site** call HO API endpoint `/api/sync/transactions`
4. HO API process transaksi dengan validation
5. HO return status dan error handling
6. **Site** update status berdasarkan response
7. Comprehensive retry mechanism untuk failed transactions

#### 2.3 Inventory Sync (Bidirectional) via API
**Frequency**: Real-time saat online
**Command** (dijalankan di **SITE**):
```bash
# New API-based sync command (SITE)
php artisan sync:api-data --direction=bidirectional --type=inventory --site=1

# Legacy command (still supported) (SITE)
php artisan sync:data --direction=bidirectional --type=inventory --site=1
```

**Journey**:
1. Stock movement terjadi di **Site**
2. System track perubahan inventory
3. **Site** call HO API endpoint `/api/sync/inventory`
4. HO API process inventory changes dengan validation
5. HO update master inventory dan return status
6. Other sites pull updated inventory via API
7. Comprehensive conflict resolution untuk inventory

### **PHASE 3: CONFLICT RESOLUTION**

#### 3.1 Conflict Detection
System otomatis detect conflict berdasarkan:
- `updated_at_sync` timestamp
- `sync_hash` untuk data integrity
- Business rules (priority, status)

#### 3.2 Conflict Resolution Methods

**A. Automatic Resolution**
```bash
php artisan sync:resolve-conflicts --auto
```
- HO data wins untuk master data
- Last-write-wins untuk transaksi
- Business rules untuk inventory

**B. Interactive Resolution**
```bash
php artisan sync:resolve-conflicts --interactive
```
- Manual review setiap conflict
- User choose resolution strategy
- Audit trail untuk compliance

**C. Specific Conflict Resolution**
```bash
php artisan sync:resolve-conflicts --sync-id=123
```

### **PHASE 4: MONITORING & MAINTENANCE**

#### 4.1 Sync Status Monitoring
```bash
# Check sync status
php artisan sync:data --dry-run

# View pending syncs
php artisan sync:data --direction=site_to_ho --dry-run
```

#### 4.2 Health Checks
- Pending sync count
- Failed sync count
- Conflict count
- Last sync timestamp
- Data integrity checks

## 🛠️ IMPLEMENTASI TEKNIS

### **1. Model Modifications**

Setiap model perlu menggunakan trait `HasSync`:

```php
// app/Models/OrderList.php
use App\Traits\HasSync;

class OrderList extends Model
{
    use HasSync;
    
    // Model akan otomatis handle sync fields
}
```

### **2. Sync Fields**

Setiap model akan memiliki field:
- `created_at_sync` - Timestamp sync creation
- `updated_at_sync` - Timestamp sync update  
- `sync_status` - Status sync (pending/synced/conflict)
- `sync_hash` - Hash untuk conflict detection
- `is_offline_created` - Flag offline creation

### **3. Sync Service Methods**

```php
// Master data sync
$syncService->syncMasterDataToSite($siteId, $lastSyncTime);

// Transaction sync
$syncService->syncTransactionsToHO($siteId, $lastSyncTime);

// Inventory sync
$syncService->syncInventoryChanges($siteId, $lastSyncTime);

// Process pending syncs
$syncService->processPendingSyncs($direction);
```

### **4. Artisan Commands**

**Commands di SITE (API Client):**
```bash
# API-based sync (recommended) - SITE
php artisan sync:api-data
php artisan sync:api-data --direction=ho_to_site
php artisan sync:api-data --direction=site_to_ho
php artisan sync:api-data --direction=bidirectional

# Type-specific API sync - SITE
php artisan sync:api-data --type=master_data
php artisan sync:api-data --type=transaction
php artisan sync:api-data --type=inventory
php artisan sync:api-data --type=all

# Site-specific API sync - SITE
php artisan sync:api-data --site=1

# API sync with options - SITE
php artisan sync:api-data --batch-size=50 --timeout=60
php artisan sync:api-data --dry-run
php artisan sync:api-data --force

# Legacy commands (still supported) - SITE
php artisan sync:data
php artisan sync:data --direction=ho_to_site
php artisan sync:data --direction=site_to_ho
php artisan sync:data --type=master_data
php artisan sync:data --type=transaction
php artisan sync:data --type=inventory
php artisan sync:data --site=1

# Conflict resolution - SITE
php artisan sync:resolve-conflicts --auto
php artisan sync:resolve-conflicts --interactive

# Monitoring commands - SITE
php artisan sync:status
php artisan sync:check-connectivity
php artisan sync:health-check

# Sync timing management - SITE
php artisan sync:timing list
php artisan sync:timing set --site=site-007 --hour=2 --minute=0
php artisan sync:timing enable --site=site-001
php artisan sync:timing disable --site=site-001
php artisan sync:timing reset
```

**Commands di HO (API Server):**
```bash
# HO tidak menjalankan sync commands
# HO hanya menyediakan API endpoints

# HO bisa menjalankan monitoring commands
php artisan sync:status
php artisan sync:health-check
```

## 📈 MONITORING DASHBOARD

### **Sync Status Metrics**
- Total pending syncs
- Failed syncs count
- Conflict count
- Last successful sync
- Sync success rate
- Data integrity status

### **Business Metrics**
- Stock accuracy per site
- Transaction completion rate
- Order fulfillment time
- Inventory turnover
- Cost per transaction

## 🔒 SECURITY & COMPLIANCE

### **Data Security**
- Encrypted sync payload
- Secure API endpoints
- User authentication
- Role-based access control

### **Audit Trail**
- Complete sync log
- Change tracking
- Conflict resolution log
- User activity log

### **Compliance**
- Data retention policies
- Backup and recovery
- Disaster recovery
- Regulatory compliance

## 🚀 DEPLOYMENT STRATEGY

### **Phase 1: Pilot Deployment**
1. Deploy ke 1-2 sites
2. Test sync functionality
3. Monitor performance
4. Resolve issues

### **Phase 2: Gradual Rollout**
1. Deploy ke 50% sites
2. Full sync testing
3. Performance optimization
4. User training

### **Phase 3: Full Deployment**
1. Deploy ke semua sites
2. Full monitoring
3. Continuous improvement
4. Support and maintenance

## 📞 SUPPORT & TROUBLESHOOTING

### **Common Issues**
1. **Sync Failures**: Check network, database connection
2. **Conflicts**: Use interactive resolution
3. **Performance**: Optimize sync frequency
4. **Data Integrity**: Run integrity checks

### **Troubleshooting Commands**

**Di SITE (API Client):**
```bash
# API-based troubleshooting (recommended) - SITE
php artisan sync:api-data --dry-run
php artisan sync:api-data --force
php artisan sync:check-connectivity
php artisan sync:health-check

# Sync timing troubleshooting - SITE
php artisan sync:timing list
SITE_ID=site-002 php artisan schedule:list

# Legacy troubleshooting commands - SITE
php artisan sync:data --dry-run
php artisan sync:data --force
php artisan sync:reset --site=1
php artisan sync:integrity-check

# Test API connectivity dari SITE ke HO
curl -H "Authorization: Bearer YOUR_API_TOKEN" https://ho.wms.com/api/sync/health
curl -H "Authorization: Bearer YOUR_API_TOKEN" https://ho.wms.com/api/sync/master-data/1
```

**Di HO (API Server):**
```bash
# HO monitoring commands
php artisan sync:status
php artisan sync:health-check

# Test HO API endpoints
curl https://ho.wms.com/api/sync/health
curl https://ho.wms.com/api/sync/master-data/1
```

## 📚 BEST PRACTICES

### **1. Sync Frequency**
- Master data: Daily
- Transactions: Real-time saat online
- Inventory: Real-time saat online
- Reports: Daily batch

### **2. Conflict Prevention**
- Clear business rules
- User training
- Data validation
- Timestamp accuracy

### **3. Performance Optimization**
- Batch processing
- Queue management
- Database optimization
- Network efficiency

### **4. Monitoring**
- Real-time alerts
- Performance metrics
- Error tracking
- User feedback

---

## 🎯 KESIMPULAN

Sistem sinkronisasi hybrid dengan API-based sync memberikan:

✅ **Offline Capability** - Site dapat beroperasi tanpa internet
✅ **Data Consistency** - Sinkronisasi otomatis saat online via API
✅ **Conflict Resolution** - Handling konflik data yang robust
✅ **Scalability** - Dapat handle multiple sites dengan API
✅ **Monitoring** - Dashboard dan alerting lengkap
✅ **Security** - API authentication, rate limiting, dan audit trail
✅ **Performance** - Optimized untuk production dengan retry mechanisms
✅ **Error Handling** - Comprehensive error handling dan circuit breaker
✅ **Database Security** - Database HO tidak perlu public, hanya API exposed

**🆕 UPDATE: API-based sync memberikan keamanan dan skalabilitas yang lebih baik!**

Sistem ini memungkinkan operasi WMS yang seamless antara HO dan Site dengan data yang selalu up-to-date dan konsisten melalui API yang aman dan scalable.
