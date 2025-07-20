# 🧹 Panduan Membersihkan Data Operasional

Dokumen ini menjelaskan cara membersihkan data operasional untuk testing end-to-end.

## 📋 Data yang Akan Dibersihkan

- **Work Orders (Permohonan Barang)** dan detailnya
- **Order Lists** dan detailnya  
- **Purchase Orders** dan detailnya
- **Inquiries** dan detailnya
- **Activity Log** terkait data operasional

## 🚀 Cara Menggunakan

### Opsi 1: Menggunakan Artisan Command (Recommended)

```bash
# Dengan konfirmasi (aman)
php artisan data:clean-operational

# Tanpa konfirmasi (force)
php artisan data:clean-operational --force
```

### Opsi 2: Menggunakan Seeder

```bash
# Jalankan seeder
php artisan db:seed --class=CleanOperationalDataSeeder
```

## ⚠️ Peringatan Penting

1. **Tindakan ini TIDAK DAPAT DIBATALKAN**
2. **Semua data operasional akan dihapus permanen**
3. **Pastikan backup database sebelum menjalankan**
4. **Hanya gunakan untuk testing/development**

## 🔄 Workflow Testing End-to-End

Setelah membersihkan data, Anda bisa melakukan testing dengan urutan:

1. **Buat Work Order** (Permohonan Barang)
2. **Buat Order List** (pilih Work Order)
3. **Buat Purchase Order** (pilih Order List)
4. **Buat Inquiry** (pilih Order List yang sudah diproses)

## 📊 Status OrderList yang Benar

- **Draft**: OrderList baru dibuat
- **Processed to PO**: Setelah PO dibuat
- **Outstanding PO**: PO yang outstanding
- **Closed**: OrderList yang ditutup

## 🛠️ Troubleshooting

### Jika ada error foreign key constraint:
```bash
# Pastikan foreign key checks dinonaktifkan
SET FOREIGN_KEY_CHECKS=0;
```

### Jika command tidak ditemukan:
```bash
# Clear cache
php artisan config:clear
php artisan cache:clear
```

## 📞 Support

Jika ada masalah, hubungi tim development atau buat issue di repository. 