# 🔄 PANDUAN SINCRONISASI SITE WMS
## Step-by-Step Guide untuk User Awam

---

## 📋 **DAFTAR ISI**

1. [Persiapan Awal](#persiapan-awal)
2. [Setup Konfigurasi](#setup-konfigurasi)
3. [Test Koneksi](#test-koneksi)
4. [Jalankan Sinkronisasi](#jalankan-sinkronisasi)
5. [Monitoring & Troubleshooting](#monitoring--troubleshooting)
6. [FAQ](#faq)

---

## 🚀 **PERSIAPAN AWAL**

### **1. Pastikan Server SITE Sudah Running**

```bash
# Cek apakah server SITE sudah running
# Buka browser dan akses: http://wms-site.test/home
# Jika bisa dibuka, berarti server sudah running ✅
```

### **2. Pastikan Database Sudah Ter-restore**

```bash
# Cek database connection
php artisan tinker --execute="echo 'Database connection: '; try { DB::connection()->getPdo(); echo 'OK'; } catch(Exception \$e) { echo 'FAILED: ' . \$e->getMessage(); }"

# Cek apakah ada data di database
php artisan tinker --execute="echo 'Tables in database: '; \$tables = DB::select('SHOW TABLES'); echo count(\$tables) . ' tables found';"
```

### **3. Cek Site ID yang Aktif**

```bash
# Cek site ID yang sedang aktif
php artisan tinker --execute="echo 'Current Site ID: ' . config('sync.sites.default_site_id');"

# Cek daftar site yang tersedia
php artisan tinker --execute="echo 'Available sites:'; \$sites = DB::table('master_data_lokasi')->where('id', '!=', 18)->get(); foreach(\$sites as \$site) { echo PHP_EOL . 'ID: ' . \$site->id . ' - ' . \$site->lokasi_nama; }"
```

---

## ⚙️ **SETUP KONFIGURASI**

### **1. Konfigurasi Environment (.env)**

Pastikan file `.env` memiliki konfigurasi berikut:

```bash
# Basic App Configuration
APP_ENV=production
APP_DEBUG=false
APP_URL=http://wms-site.test

# Database Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_wms_site
DB_USERNAME=root
DB_PASSWORD=Nd45mulh0!

# Sync Configuration
SITE_ID=1
SYNC_DEFAULT_SITE_ID=1
HO_API_URL=https://wms.test
SYNC_API_TOKEN=your_api_token_here
SYNC_TIMEOUT=30
SYNC_RETRY_ATTEMPTS=3
SYNC_BATCH_SIZE=100
```

### **2. Konfigurasi Sync Settings**

```bash
# Cek konfigurasi sync
php artisan config:show sync.sites
php artisan config:show sync.ho_api_url
php artisan config:show sync.api_token
```

---

## 🔍 **TEST KONEKSI**

### **1. Test Koneksi Database**

```bash
# Test koneksi database
php artisan tinker --execute="echo 'Database Test: '; try { DB::connection()->getPdo(); echo 'SUCCESS'; } catch(Exception \$e) { echo 'FAILED: ' . \$e->getMessage(); }"
```

### **2. Test Koneksi ke HO Server**

```bash
# Test koneksi ke HO server (jika HO server running)
curl -X GET "https://wms.test/api/sync/health" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json"
```

### **3. Test Sync Command (Dry Run)**

```bash
# Test sync tanpa menjalankan (dry run)
php artisan sync:api-data --dry-run --direction=bidirectional --type=all --site=1
```

**Output yang diharapkan:**
```
🔄 Starting API-based data synchronization...
⚙️ Sync Configuration:
   Direction: bidirectional
   Type: all
   Site: 1
   Force: No
   Dry Run: Yes
   Batch Size: 100
   Timeout: 30s
🔍 DRY RUN - No actual sync will be performed

🌐 Checking connectivity...
✅ Connectivity confirmed
📊 What would be synced:
   📥 Master data from HO to Site
   📤 0 transactions from Site to HO
   🔄 0 inventory changes
```

---

## 🚀 **JALANKAN SINCRONISASI**

### **1. Sync Master Data (HO → SITE)**

```bash
# Sync master data dari HO ke SITE
php artisan sync:api-data --direction=ho_to_site --type=master_data --site=1
```

**Output yang diharapkan:**
```
🔄 Starting API-based data synchronization...
⚙️ Sync Configuration:
   Direction: ho_to_site
   Type: master_data
   Site: 1
   Force: No
   Dry Run: No
   Batch Size: 100
   Timeout: 30s

🌐 Checking connectivity...
✅ Connectivity confirmed
📥 Syncing master data from HO...
✅ Master data synced successfully
```

### **2. Sync Transactions (SITE → HO)**

```bash
# Sync transactions dari SITE ke HO
php artisan sync:api-data --direction=site_to_ho --type=transaction --site=1
```

### **3. Sync Inventory (Bidirectional)**

```bash
# Sync inventory bolak-balik
php artisan sync:api-data --direction=bidirectional --type=inventory --site=1
```

### **4. Complete Sync (Semua Data)**

```bash
# Sync semua data sekaligus (RECOMMENDED)
php artisan sync:api-data --direction=bidirectional --type=all --site=1
```

---

## 📊 **MONITORING & TROUBLESHOOTING**

### **1. Cek Status Sinkronisasi**

```bash
# Cek pending syncs
php artisan tinker --execute="echo 'Pending Syncs: ' . DB::table('sync_logs')->where('status', 'pending')->count();"

# Cek failed syncs
php artisan tinker --execute="echo 'Failed Syncs: ' . DB::table('sync_logs')->where('status', 'failed')->count();"

# Cek success syncs
php artisan tinker --execute="echo 'Success Syncs: ' . DB::table('sync_logs')->where('status', 'success')->count();"
```

### **2. Cek Data yang Berhasil di-Sync**

```bash
# Cek master data
php artisan tinker --execute="echo 'Users: ' . DB::table('users')->count(); echo 'Suppliers: ' . DB::table('master_suppliers')->count(); echo 'Spareparts: ' . DB::table('spareparts')->count();"

# Cek transactions
php artisan tinker --execute="echo 'Order Lists: ' . DB::table('order_lists')->count(); echo 'Purchase Orders: ' . DB::table('purchase_orders')->count();"

# Cek inventory
php artisan tinker --execute="echo 'Inventory Items: ' . DB::table('inventory')->count();"
```

### **3. Troubleshooting Umum**

#### **A. Error: Connection Failed**
```bash
# Cek koneksi database
php artisan tinker --execute="try { DB::connection()->getPdo(); echo 'DB OK'; } catch(Exception \$e) { echo 'DB ERROR: ' . \$e->getMessage(); }"

# Cek konfigurasi
php artisan config:show database.connections.mysql
```

#### **B. Error: No Data to Sync**
```bash
# Cek apakah ada data offline
php artisan tinker --execute="echo 'Offline Transactions: ' . DB::table('order_lists')->where('is_offline_created', true)->count();"
```

#### **C. Error: Sync Failed**
```bash
# Cek sync logs
php artisan tinker --execute="\$logs = DB::table('sync_logs')->orderBy('created_at', 'desc')->limit(5)->get(); foreach(\$logs as \$log) { echo \$log->entity_type . ' - ' . \$log->status . ' - ' . \$log->created_at . PHP_EOL; }"
```

---

## 🔄 **AUTOMATED SYNC (OPSIONAL)**

### **1. Setup Cron Job**

```bash
# Edit crontab
crontab -e

# Tambahkan baris berikut untuk sync setiap 15 menit
*/15 * * * * cd /Users/herihandoko/Sites/wms-site && php artisan sync:api-data --direction=bidirectional --type=all --site=1 >> /var/log/wms-sync.log 2>&1

# Sync harian di tengah malam
0 0 * * * cd /Users/herihandoko/Sites/wms-site && php artisan sync:midnight >> /var/log/wms-midnight-sync.log 2>&1
```

### **2. Monitor Cron Jobs**

```bash
# Cek cron jobs
crontab -l

# Cek log files
tail -f /var/log/wms-sync.log
tail -f /var/log/wms-midnight-sync.log
```

---

## ❓ **FAQ (FREQUENTLY ASKED QUESTIONS)**

### **Q1: Apa itu Site ID?**
**A:** Site ID adalah identifier unik untuk setiap cabang/lokasi. Dalam sistem ini:
- Site ID 1 = SITE (CABANG) - CIKARANG
- Site ID 2 = SOLO (CABANG) - JATENG

### **Q2: Kapan harus menjalankan sync?**
**A:** 
- **Manual**: Setiap kali ada perubahan data
- **Automatic**: Setiap 15 menit (jika setup cron job)
- **Daily**: Setiap tengah malam untuk sync lengkap

### **Q3: Apa yang terjadi jika sync gagal?**
**A:** 
- Data akan tetap tersimpan di database lokal
- Sync akan dicoba lagi di jadwal berikutnya
- Cek log untuk detail error

### **Q4: Bagaimana cara cek apakah sync berhasil?**
**A:** 
```bash
# Cek sync status
php artisan tinker --execute="echo 'Sync Status: '; \$pending = DB::table('sync_logs')->where('status', 'pending')->count(); echo 'Pending: ' . \$pending;"
```

### **Q5: Apakah data bisa hilang saat sync?**
**A:** Tidak, sistem ini aman:
- Data lokal tetap tersimpan
- Sync hanya menambahkan/update data
- Ada backup otomatis sebelum sync

---

## 🎯 **QUICK REFERENCE**

### **Command yang Paling Sering Digunakan:**

```bash
# 1. Test koneksi (dry run)
php artisan sync:api-data --dry-run --direction=bidirectional --type=all --site=1

# 2. Sync lengkap (production)
php artisan sync:api-data --direction=bidirectional --type=all --site=1

# 3. Sync master data saja
php artisan sync:api-data --direction=ho_to_site --type=master_data --site=1

# 4. Sync transactions saja
php artisan sync:api-data --direction=site_to_ho --type=transaction --site=1

# 5. Cek status
php artisan tinker --execute="echo 'Pending: ' . DB::table('sync_logs')->where('status', 'pending')->count();"
```

### **File Log Penting:**
- `/storage/logs/laravel.log` - Log aplikasi
- `/var/log/wms-sync.log` - Log sync (jika setup cron)
- Database table `sync_logs` - Log sinkronisasi

### **Kontak Support:**
Jika mengalami masalah yang tidak bisa diselesaikan, hubungi tim IT support dengan menyertakan:
1. Output error yang muncul
2. Log file yang relevan
3. Langkah-langkah yang sudah dicoba

---

## ✅ **CHECKLIST SINCRONISASI**

Sebelum menjalankan sync, pastikan:

- [ ] Server SITE running (http://wms-site.test/home)
- [ ] Database ter-restore dengan benar
- [ ] Konfigurasi .env sudah benar
- [ ] Test koneksi berhasil (dry run)
- [ ] Site ID sudah benar
- [ ] Backup database (opsional tapi recommended)

**Setelah sync, verifikasi:**

- [ ] Data master tersinkronisasi
- [ ] Transactions ter-upload ke HO
- [ ] Inventory ter-update
- [ ] Tidak ada error di log
- [ ] Sync status menunjukkan success

---

**🎉 SELAMAT! Sinkronisasi SITE WMS Anda sudah siap digunakan!**

*Dokumentasi ini dibuat untuk memudahkan user awam dalam menjalankan sinkronisasi. Jika ada pertanyaan atau masalah, silakan hubungi tim support.*
