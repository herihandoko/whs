# Order List (OL) - Warehouse Management System

## Overview
Order List adalah fitur untuk mengelola list barang atau kebutuhan yang harus dibeli di HO melalui proses PO. OL dapat bersumber dari Work Order (WO) atau dibuat secara independen.

## Fitur Utama

### 1. Pembuatan Order List
- **Bersumber WO**: OL dapat dibuat berdasarkan Work Order yang sudah approved
- **Tanpa WO**: OL dapat dibuat secara independen tanpa referensi WO
- **Relasi WO-OL**: 1 WO bisa banyak OL, 1 OL bisa terdiri dari banyak WO (dengan kondisi unit code yang sama)

### 2. Masa Aktif
- **Default**: 1 bulan dari tanggal pembuatan
- **Konfigurasi**: Dapat diatur secara fleksibel oleh user
- **Auto Close**: OL yang expired akan otomatis ditutup

### 3. Status Order List
- **Draft**: Saat user membuat OL dan melakukan save
- **Submitted**: Saat user menekan button submit
- **Processed to PO**: Ketika OL sudah ditarik ke PO dan semua barang proses di PO
- **Outstanding PO**: Ketika OL sudah ditarik ke PO dan baru sebagian item yang proses di PO
- **Closed**: Ketika semua OL sudah di tarik ke PO atau expired
- **Cancelled**: OL yang dibatalkan oleh user (dengan alasan)

### 4. Category
- **Urgent**: Prioritas tinggi
- **Normal**: Prioritas standar

### 5. Informasi PO
- Nomor PO
- Supplier
- Quantity PO
- Terintegrasi per item di OL

## Database Structure

### Tables
1. **order_list** - Tabel utama OL
2. **order_list_detail** - Detail items OL
3. **order_list_work_order** - Relasi many-to-many OL dengan WO
4. **order_list_po** - Informasi PO per item

### Key Fields
- `nomor_ol`: Nomor OL (auto-generate: 0001/OL-ADG/24)
- `unit_code`: Kode unit
- `unit_name`: Nama unit
- `serial_number`: Serial number unit
- `category`: Urgent/Normal
- `status`: Status OL
- `tanggal_ol`: Tanggal pembuatan OL
- `masa_aktif`: Tanggal masa aktif

## Workflow

### 1. Pembuatan OL
```
User Input → Validasi → Simpan Draft → OL Created
```

### 2. Submit OL
```
Draft → Submit → Status: Submitted
```

### 3. Proses PO
```
Submitted → Add PO Info → Status: Outstanding PO/Processed to PO
```

### 4. Close OL
```
Processed to PO → Close → Status: Closed
```

### 5. Cancel OL
```
Draft/Submitted → Cancel → Status: Cancelled
```

## Permissions

### Required Permissions
- `view_order_list`: Melihat daftar OL
- `create_order_list`: Membuat OL baru
- `edit_order_list`: Edit OL (draft only)
- `delete_order_list`: Hapus OL (draft only)
- `submit_order_list`: Submit OL
- `cancel_order_list`: Cancel OL
- `close_order_list`: Close OL
- `add_po_info_order_list`: Tambah info PO

## API Endpoints

### Order List Routes
- `GET /order-list` - Index OL
- `GET /order-list/create` - Create form
- `POST /order-list` - Store OL
- `GET /order-list/{id}` - Show OL
- `GET /order-list/{id}/edit` - Edit form
- `PUT /order-list/{id}` - Update OL
- `DELETE /order-list/{id}` - Delete OL

### Action Routes
- `GET /order-list/{id}/submit` - Submit OL
- `POST /order-list/{id}/cancel` - Cancel OL
- `GET /order-list/{id}/close` - Close OL
- `POST /order-list/{id}/add-po-info` - Add PO info

### Utility Routes
- `GET /order-list/work-orders-by-unit` - Get WO by unit code
- `GET /order-list/sparepart/data` - Get sparepart data

## Commands

### Auto Close Expired OL
```bash
php artisan order-list:close-expired
```

### Schedule (Daily at 00:00)
```php
$schedule->command('order-list:close-expired')->daily();
```

## Usage Examples

### 1. Membuat OL dari WO
1. Pilih unit code
2. Sistem akan menampilkan WO yang approved untuk unit tersebut
3. Pilih WO yang akan dijadikan sumber OL
4. Tambah/edit items sesuai kebutuhan
5. Set masa aktif dan category
6. Submit OL

### 2. Membuat OL Independen
1. Pilih unit code
2. Tambah items secara manual
3. Set masa aktif dan category
4. Submit OL

### 3. Menambah Info PO
1. Buka detail OL
2. Pilih item yang akan ditambah info PO
3. Input nomor PO, supplier, dan qty
4. Sistem akan update status OL otomatis

## Business Rules

### 1. Unit Code Matching
- OL hanya bisa menggunakan WO dengan unit code yang sama
- Saat membuat OL, hanya WO dengan unit code yang sesuai yang ditampilkan

### 2. Status Management
- OL draft bisa diedit/dihapus
- OL submitted tidak bisa diedit
- OL yang sudah processed tidak bisa di-cancel
- OL expired akan auto close

### 3. PO Integration
- 1 OL bisa terdiri dari beberapa PO
- Qty PO tidak boleh melebihi sisa permintaan
- Status OL otomatis update berdasarkan qty PO

### 4. Validation Rules
- Minimal 1 item per OL
- Unit code wajib diisi
- Masa aktif harus setelah tanggal OL
- Qty PO tidak boleh melebihi jumlah permintaan

## Integration Points

### 1. Work Order
- OL dapat bersumber dari WO yang approved
- Relasi many-to-many antara OL dan WO

### 2. Master Data
- Unit: Untuk unit code, unit name, serial number
- Sparepart: Untuk items di OL
- Supplier: Untuk info PO

### 3. Activity Log
- Semua aktivitas OL tercatat di activity log
- Tracking perubahan status dan data

## Monitoring & Maintenance

### 1. Auto Close
- Command otomatis berjalan setiap hari
- Log aktivitas auto close

### 2. Performance
- Index pada field yang sering di-query
- Pagination untuk list OL

### 3. Data Integrity
- Foreign key constraints
- Soft delete untuk data history
- Validation rules di model dan controller

## Future Enhancements

### 1. Notifications
- Email notification untuk OL yang akan expired
- Notification untuk status changes

### 2. Reporting
- Report OL per periode
- Report OL per unit
- Report OL per status

### 3. Integration
- Integration dengan sistem PO external
- API untuk mobile app
- Export/import functionality 