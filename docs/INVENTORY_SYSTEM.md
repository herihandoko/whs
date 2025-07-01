# Sistem Inventory WMS

## Overview

Sistem Inventory WMS adalah modul untuk mengelola stock spare part di setiap lokasi. Sistem ini memungkinkan tracking real-time stock, alert untuk stock menipis, dan manajemen inventory yang efisien.

## Fitur Utama

### 1. **Stock Management**
- ✅ Tracking quantity stock per spare part per lokasi
- ✅ Setting minimum dan maximum stock level
- ✅ Status stock otomatis (Tersedia, Stok Menipis, Habis)
- ✅ Unit measurement (PCS, LITER, METER, dll)

### 2. **Stock Operations**
- ✅ **Add Stock**: Menambah quantity stock
- ✅ **Reduce Stock**: Mengurangi quantity stock
- ✅ **Set Stock**: Mengatur quantity stock langsung
- ✅ **Stock History**: Log semua perubahan stock

### 3. **Multi-Location Support**
- ✅ Stock terpisah per lokasi
- ✅ Filter berdasarkan lokasi user
- ✅ Super admin dapat melihat semua lokasi

### 4. **Dashboard & Reporting**
- ✅ Dashboard dengan statistik stock
- ✅ Filter berdasarkan status stock
- ✅ Export data ke CSV
- ✅ Search dan filter advanced

### 5. **Security & Permissions**
- ✅ Role-based access control
- ✅ User hanya bisa akses inventory lokasi mereka
- ✅ Audit trail untuk semua perubahan

## Struktur Database

### Tabel `inventory`
```sql
- id (Primary Key)
- sparepart_id (Foreign Key ke master_sparepart)
- lokasi_id (Foreign Key ke master_data_lokasi)
- quantity (Jumlah stock saat ini)
- min_stock (Minimum stock level)
- max_stock (Maximum stock level, optional)
- unit (Unit measurement)
- keterangan (Catatan tambahan)
- created_by, updated_by, deleted_by (Audit fields)
- timestamps, soft_deletes
```

### Relasi
- `inventory` → `master_sparepart` (Many-to-One)
- `inventory` → `master_data_lokasi` (Many-to-One)
- `inventory` → `users` (Many-to-One, untuk audit)

## Menu & Navigation

### Lokasi Menu
```
Master Data → Inventory → Stock Management
```

### Sub-menu yang tersedia:
- **Jenis Barang**: Master data jenis barang
- **Posisi Barang**: Master data posisi penyimpanan
- **Sparepart**: Master data spare part
- **Satuan**: Master data satuan
- **Stock Management**: Manajemen inventory (BARU)

## Permissions

### Permission yang dibutuhkan:
- `view_inventory`: Melihat daftar inventory
- `create_inventory`: Membuat inventory baru
- `edit_inventory`: Mengedit inventory
- `delete_inventory`: Menghapus inventory

### Role yang memiliki akses:
- **super-admin**: Akses penuh ke semua lokasi
- **admin**: Akses ke lokasi yang ditugaskan
- **manager**: Akses ke lokasi yang ditugaskan
- **supervisor**: Akses ke lokasi yang ditugaskan

## Workflow

### 1. **Setup Inventory**
1. Admin membuat inventory untuk spare part tertentu di lokasi tertentu
2. Set minimum stock level (default dari master spare part)
3. Set maximum stock level (optional)
4. Input quantity awal

### 2. **Daily Operations**
1. **Stock In**: Menggunakan "Add Stock" untuk menambah stock
2. **Stock Out**: Menggunakan "Reduce Stock" untuk mengurangi stock
3. **Stock Adjustment**: Menggunakan "Set Stock" untuk koreksi

### 3. **Monitoring**
1. Dashboard menampilkan status stock real-time
2. Alert otomatis untuk stock menipis
3. Report untuk analisis stock

## API Endpoints

### Inventory Management
```
GET    /inventory                    - Daftar inventory
POST   /inventory                    - Buat inventory baru
GET    /inventory/{id}               - Detail inventory
PUT    /inventory/{id}               - Update inventory
DELETE /inventory/{id}               - Hapus inventory
```

### Stock Operations
```
POST   /inventory/{id}/add-stock     - Tambah stock
POST   /inventory/{id}/reduce-stock  - Kurangi stock
POST   /inventory/{id}/set-stock     - Set stock
```

### Dashboard & Export
```
GET    /inventory-dashboard          - Dashboard inventory
GET    /inventory-export             - Export ke CSV
```

## Integrasi dengan Sistem Lain

### 1. **Work Order Integration**
- Stock otomatis berkurang saat work order disetujui
- Field "sisa" di work order terisi otomatis dari inventory
- Validasi stock availability

### 2. **Order List Integration**
- Stock check saat membuat order list
- Rekomendasi reorder berdasarkan min stock

### 3. **Purchase Order Integration**
- Stock otomatis bertambah saat PO diterima
- Tracking stock dari PO ke inventory

## Sample Data

### Inventory Sample
- **125 records** inventory untuk 5 lokasi
- **25 spare parts** per lokasi
- **Variasi stock level** untuk testing berbagai status

### Stock Status Distribution
- **Available**: Stock > min_stock
- **Low Stock**: Stock ≤ min_stock
- **Out of Stock**: Stock = 0

## Monitoring & Alerts

### 1. **Stock Status Indicators**
- 🟢 **Tersedia**: Stock mencukupi
- 🟡 **Stok Menipis**: Stock di bawah minimum
- 🔴 **Habis**: Stock kosong

### 2. **Dashboard Metrics**
- Total items per lokasi
- Low stock items count
- Out of stock items count
- Stock value estimation

### 3. **Activity Log**
- Semua perubahan stock tercatat
- User yang melakukan perubahan
- Timestamp dan keterangan

## Best Practices

### 1. **Stock Level Management**
- Set min_stock berdasarkan lead time supplier
- Set max_stock untuk mengontrol overstock
- Regular review dan adjustment

### 2. **Data Accuracy**
- Lakukan stock opname secara berkala
- Gunakan "Set Stock" untuk koreksi
- Dokumentasikan alasan perubahan stock

### 3. **Security**
- Batasi akses berdasarkan lokasi
- Audit trail untuk semua transaksi
- Regular backup data inventory

## Troubleshooting

### Common Issues

#### 1. **Stock tidak berkurang otomatis**
- Pastikan work order sudah disetujui
- Cek integrasi dengan work order system
- Verifikasi permission user

#### 2. **Menu inventory tidak muncul**
- Cek permission user
- Pastikan role memiliki permission inventory
- Clear cache jika diperlukan

#### 3. **Data tidak sesuai lokasi**
- Cek lokasi_id user
- Verifikasi filter berdasarkan lokasi
- Pastikan data inventory memiliki lokasi_id yang benar

### Maintenance

#### 1. **Regular Tasks**
- Backup data inventory
- Review stock levels
- Update min/max stock levels
- Clean up old activity logs

#### 2. **Performance Optimization**
- Index pada kolom yang sering diquery
- Pagination untuk data besar
- Cache untuk dashboard metrics

## Future Enhancements

### Planned Features
- [ ] **Barcode Integration**: Scanning barcode untuk stock operations
- [ ] **Mobile App**: Stock management via mobile
- [ ] **Advanced Analytics**: Trend analysis, forecasting
- [ ] **Automated Alerts**: Email/SMS notifications
- [ ] **Batch Operations**: Bulk stock adjustments
- [ ] **Stock Transfer**: Transfer stock antar lokasi

### Technical Improvements
- [ ] **Real-time Updates**: WebSocket untuk live updates
- [ ] **API Rate Limiting**: Protect API endpoints
- [ ] **Advanced Search**: Full-text search capabilities
- [ ] **Data Export**: Multiple format support (Excel, PDF)

## Conclusion

Sistem Inventory WMS memberikan solusi komprehensif untuk manajemen stock spare part dengan fitur-fitur yang mendukung operasional warehouse yang efisien. Sistem ini terintegrasi dengan baik dengan modul lain dan menyediakan visibility yang baik terhadap status stock di semua lokasi. 