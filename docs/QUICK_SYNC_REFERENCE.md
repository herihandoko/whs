# ⚡ QUICK SYNC REFERENCE
## Panduan Cepat Sinkronisasi SITE WMS

---

## 🚀 **COMMAND SINCRONISASI**

### **1. Test Koneksi (Dry Run)**
```bash
php artisan sync:api-data --dry-run --direction=bidirectional --type=all --site=1
```

### **2. Sync Lengkap (Production)**
```bash
php artisan sync:api-data --direction=bidirectional --type=all --site=1
```

### **3. Sync Master Data (HO → SITE)**
```bash
php artisan sync:api-data --direction=ho_to_site --type=master_data --site=1
```

### **4. Sync Transactions (SITE → HO)**
```bash
php artisan sync:api-data --direction=site_to_ho --type=transaction --site=1
```

### **5. Sync Inventory (Bidirectional)**
```bash
php artisan sync:api-data --direction=bidirectional --type=inventory --site=1
```

---

## 🔍 **MONITORING COMMANDS**

### **Cek Status Sync**
```bash
php artisan tinker --execute="echo 'Pending: ' . DB::table('sync_logs')->where('status', 'pending')->count(); echo 'Failed: ' . DB::table('sync_logs')->where('status', 'failed')->count(); echo 'Success: ' . DB::table('sync_logs')->where('status', 'success')->count();"
```

### **Cek Data di Database**
```bash
php artisan tinker --execute="echo 'Users: ' . DB::table('users')->count(); echo 'Suppliers: ' . DB::table('master_suppliers')->count(); echo 'Spareparts: ' . DB::table('spareparts')->count(); echo 'Order Lists: ' . DB::table('order_lists')->count();"
```

### **Cek Site ID Aktif**
```bash
php artisan tinker --execute="echo 'Current Site ID: ' . config('sync.sites.default_site_id');"
```

---

## ⚙️ **KONFIGURASI**

### **Cek Konfigurasi Sync**
```bash
php artisan config:show sync.sites
php artisan config:show sync.ho_api_url
```

### **Cek Database Connection**
```bash
php artisan tinker --execute="try { DB::connection()->getPdo(); echo 'DB OK'; } catch(Exception \$e) { echo 'DB ERROR: ' . \$e->getMessage(); }"
```

---

## 🛠️ **TROUBLESHOOTING**

### **Error: Connection Failed**
```bash
# Cek database
php artisan tinker --execute="try { DB::connection()->getPdo(); echo 'DB OK'; } catch(Exception \$e) { echo 'DB ERROR: ' . \$e->getMessage(); }"

# Cek konfigurasi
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
```

---

## 📋 **SITE ID REFERENCE**

| Site ID | Nama Site | Database ID | Lokasi |
|---------|-----------|-------------|---------|
| 1 | SITE (CABANG) - CIKARANG | 19 | Cikarang, Jawa Barat |
| 2 | SOLO (CABANG) - JATENG | 20 | Solo, Jawa Tengah |
| - | PUSAT (HO) - JAKARTA | 18 | Jakarta Pusat |

---

## 🔄 **AUTOMATED SYNC**

### **Setup Cron Job**
```bash
# Edit crontab
crontab -e

# Sync setiap 15 menit
*/15 * * * * cd /Users/herihandoko/Sites/wms-site && php artisan sync:api-data --direction=bidirectional --type=all --site=1 >> /var/log/wms-sync.log 2>&1

# Sync harian
0 0 * * * cd /Users/herihandoko/Sites/wms-site && php artisan sync:midnight >> /var/log/wms-midnight-sync.log 2>&1
```

### **Monitor Cron**
```bash
# Cek cron jobs
crontab -l

# Cek log
tail -f /var/log/wms-sync.log
```

---

## ✅ **CHECKLIST SEBELUM SYNC**

- [ ] Server SITE running (http://wms-site.test/home)
- [ ] Database ter-restore
- [ ] Konfigurasi .env benar
- [ ] Test dry run berhasil
- [ ] Site ID sudah benar

## ✅ **CHECKLIST SETELAH SYNC**

- [ ] Data master tersinkronisasi
- [ ] Transactions ter-upload
- [ ] Inventory ter-update
- [ ] Tidak ada error
- [ ] Sync status success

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

**📞 Support: Jika ada masalah, hubungi tim IT dengan menyertakan output error dan log file.**
