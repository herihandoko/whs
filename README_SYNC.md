# 🔄 WMS SITE SYNCHRONIZATION
## Panduan Lengkap Sinkronisasi SITE WMS

---

## 📁 **FILE DOKUMENTASI**

1. **[SITE_SYNC_GUIDE.md](docs/SITE_SYNC_GUIDE.md)** - Panduan lengkap step-by-step
2. **[QUICK_SYNC_REFERENCE.md](docs/QUICK_SYNC_REFERENCE.md)** - Referensi cepat
3. **[sync_helper.sh](sync_helper.sh)** - Script helper untuk sinkronisasi

---

## 🚀 **QUICK START**

### **1. Persiapan**
```bash
# Pastikan server running
# Akses: http://wms-site.test/home

# Cek database
php artisan tinker --execute="try { DB::connection()->getPdo(); echo 'DB OK'; } catch(Exception \$e) { echo 'DB ERROR: ' . \$e->getMessage(); }"
```

### **2. Test Sinkronisasi**
```bash
# Test koneksi (dry run)
php artisan sync:api-data --dry-run --direction=bidirectional --type=all --site=1
```

### **3. Jalankan Sinkronisasi**
```bash
# Sync lengkap
php artisan sync:api-data --direction=bidirectional --type=all --site=1
```

### **4. Monitor Hasil**
```bash
# Cek status
php artisan tinker --execute="echo 'Pending: ' . DB::table('sync_logs')->where('status', 'pending')->count();"
```

---

## 🛠️ **MENGGUNAKAN SCRIPT HELPER**

### **Setup Script**
```bash
# Berikan permission
chmod +x sync_helper.sh

# Test script
./sync_helper.sh help
```

### **Command yang Tersedia**
```bash
./sync_helper.sh check    # Cek database & konfigurasi
./sync_helper.sh test     # Test sync (dry run)
./sync_helper.sh sync     # Jalankan sync lengkap
./sync_helper.sh status   # Cek status sync
./sync_helper.sh data     # Tampilkan jumlah data
./sync_helper.sh logs     # Tampilkan log sync
./sync_helper.sh clear    # Hapus failed syncs
./sync_helper.sh backup   # Backup database
```

---

## 📊 **SITE ID REFERENCE**

| Site ID | Nama Site | Database ID | Lokasi |
|---------|-----------|-------------|---------|
| 1 | SITE (CABANG) - CIKARANG | 19 | Cikarang, Jawa Barat |
| 2 | SOLO (CABANG) - JATENG | 20 | Solo, Jawa Tengah |
| - | PUSAT (HO) - JAKARTA | 18 | Jakarta Pusat |

---

## ⚙️ **KONFIGURASI**

### **Environment Variables (.env)**
```bash
# Site Configuration
SITE_ID=1
SYNC_DEFAULT_SITE_ID=1

# HO Server Configuration
HO_API_URL=https://wms.test
SYNC_API_TOKEN=your_api_token_here

# Sync Configuration
SYNC_TIMEOUT=30
SYNC_RETRY_ATTEMPTS=3
SYNC_BATCH_SIZE=100
```

### **Cek Konfigurasi**
```bash
php artisan config:show sync.sites
php artisan config:show sync.ho_api_url
```

---

## 🔄 **COMMAND SINCRONISASI**

### **Sync Master Data (HO → SITE)**
```bash
php artisan sync:api-data --direction=ho_to_site --type=master_data --site=1
```

### **Sync Transactions (SITE → HO)**
```bash
php artisan sync:api-data --direction=site_to_ho --type=transaction --site=1
```

### **Sync Inventory (Bidirectional)**
```bash
php artisan sync:api-data --direction=bidirectional --type=inventory --site=1
```

### **Sync Lengkap (Recommended)**
```bash
php artisan sync:api-data --direction=bidirectional --type=all --site=1
```

---

## 📈 **MONITORING**

### **Cek Status Sync**
```bash
# Pending syncs
php artisan tinker --execute="echo 'Pending: ' . DB::table('sync_logs')->where('status', 'pending')->count();"

# Failed syncs
php artisan tinker --execute="echo 'Failed: ' . DB::table('sync_logs')->where('status', 'failed')->count();"

# Success syncs
php artisan tinker --execute="echo 'Success: ' . DB::table('sync_logs')->where('status', 'success')->count();"
```

### **Cek Data di Database**
```bash
# Master data
php artisan tinker --execute="echo 'Users: ' . DB::table('users')->count(); echo 'Suppliers: ' . DB::table('master_suppliers')->count(); echo 'Spareparts: ' . DB::table('spareparts')->count();"

# Transactions
php artisan tinker --execute="echo 'Order Lists: ' . DB::table('order_lists')->count(); echo 'Purchase Orders: ' . DB::table('purchase_orders')->count();"

# Inventory
php artisan tinker --execute="echo 'Inventory Items: ' . DB::table('inventory')->count();"
```

---

## 🚨 **TROUBLESHOOTING**

### **Error: Connection Failed**
```bash
# Cek database connection
php artisan tinker --execute="try { DB::connection()->getPdo(); echo 'DB OK'; } catch(Exception \$e) { echo 'DB ERROR: ' . \$e->getMessage(); }"

# Cek konfigurasi database
php artisan config:show database.connections.mysql
```

### **Error: No Data to Sync**
```bash
# Cek offline transactions
php artisan tinker --execute="echo 'Offline OL: ' . DB::table('order_lists')->where('is_offline_created', true)->count(); echo 'Offline PO: ' . DB::table('purchase_orders')->where('is_offline_created', true)->count();"
```

### **Error: Sync Failed**
```bash
# Cek sync logs
php artisan tinker --execute="\$logs = DB::table('sync_logs')->orderBy('created_at', 'desc')->limit(5)->get(); foreach(\$logs as \$log) { echo \$log->entity_type . ' - ' . \$log->status . ' - ' . \$log->created_at . PHP_EOL; }"

# Clear failed syncs
php artisan tinker --execute="DB::table('sync_logs')->where('status', 'failed')->delete(); echo 'Failed syncs cleared';"
```

---

## 🔄 **AUTOMATED SYNC**

### **Setup Cron Job**
```bash
# Edit crontab
crontab -e

# Sync setiap 15 menit
*/15 * * * * cd /Users/herihandoko/Sites/wms-site && php artisan sync:api-data --direction=bidirectional --type=all --site=1 >> /var/log/wms-sync.log 2>&1

# Sync harian di tengah malam
0 0 * * * cd /Users/herihandoko/Sites/wms-site && php artisan sync:midnight >> /var/log/wms-midnight-sync.log 2>&1
```

### **Monitor Cron Jobs**
```bash
# Cek cron jobs
crontab -l

# Cek log files
tail -f /var/log/wms-sync.log
tail -f /var/log/wms-midnight-sync.log
```

---

## 📋 **CHECKLIST**

### **Sebelum Sync:**
- [ ] Server SITE running (http://wms-site.test/home)
- [ ] Database ter-restore dengan benar
- [ ] Konfigurasi .env sudah benar
- [ ] Test koneksi berhasil (dry run)
- [ ] Site ID sudah benar
- [ ] Backup database (opsional)

### **Setelah Sync:**
- [ ] Data master tersinkronisasi
- [ ] Transactions ter-upload ke HO
- [ ] Inventory ter-update
- [ ] Tidak ada error di log
- [ ] Sync status menunjukkan success

---

## 🆘 **EMERGENCY COMMANDS**

### **Reset Sync Logs**
```bash
php artisan tinker --execute="DB::table('sync_logs')->where('status', 'failed')->delete(); echo 'Failed syncs cleared';"
```

### **Force Sync**
```bash
php artisan sync:api-data --direction=bidirectional --type=all --site=1 --force
```

### **Backup Database**
```bash
php artisan db:backup
```

### **Restore Database**
```bash
php artisan db:restore-latest --force
```

---

## 📞 **SUPPORT**

Jika mengalami masalah yang tidak bisa diselesaikan:

1. **Cek dokumentasi lengkap**: [SITE_SYNC_GUIDE.md](docs/SITE_SYNC_GUIDE.md)
2. **Gunakan script helper**: `./sync_helper.sh help`
3. **Hubungi tim IT support** dengan menyertakan:
   - Output error yang muncul
   - Log file yang relevan
   - Langkah-langkah yang sudah dicoba

---

**🎉 SELAMAT! Sistem sinkronisasi SITE WMS Anda sudah siap digunakan!**

*Dokumentasi ini dibuat untuk memudahkan user dalam menjalankan sinkronisasi. Jika ada pertanyaan atau masalah, silakan hubungi tim support.*
