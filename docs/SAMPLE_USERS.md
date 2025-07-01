# Sample Users WMS - Dokumentasi User per Lokasi

## Overview

Dokumen ini menjelaskan sample user yang telah dibuat untuk masing-masing lokasi di sistem WMS dengan role yang berbeda untuk workflow approval.

## Struktur User per Lokasi

Setiap lokasi memiliki 3 user dengan role yang berbeda:

### 1. **User Request** (requested_by)
- **Role:** Staff Request
- **Fungsi:** Membuat request/order
- **Jabatan:** Staff Request
- **is_attn:** false

### 2. **User Acknowledge** (acknowledged_by)
- **Role:** Supervisor
- **Fungsi:** Mengetahui/mengakui request
- **Jabatan:** Supervisor
- **is_attn:** false

### 3. **User Approve** (approved_by)
- **Role:** Manager
- **Fungsi:** Menyetujui request
- **Jabatan:** Manager
- **is_attn:** true

---

## Detail User per Lokasi

### 🏢 **Gudang Utama Jakarta (GUJ)**

| ID | Nama | Email | Jabatan | Role | Password |
|----|------|-------|---------|------|----------|
| 4 | Request GUJ | request.GUJ@company.com | Staff Request | requested_by | password123 |
| 5 | Acknowledge GUJ | acknowledge.GUJ@company.com | Supervisor | acknowledged_by | password123 |
| 6 | Approve GUJ | approve.GUJ@company.com | Manager | approved_by | password123 |

### 🏢 **Gudang Surabaya (GSB)**

| ID | Nama | Email | Jabatan | Role | Password |
|----|------|-------|---------|------|----------|
| 7 | Request GSB | request.GSB@company.com | Staff Request | requested_by | password123 |
| 8 | Acknowledge GSB | acknowledge.GSB@company.com | Supervisor | acknowledged_by | password123 |
| 9 | Approve GSB | approve.GSB@company.com | Manager | approved_by | password123 |

### 🏢 **Gudang Bandung (GBD)**

| ID | Nama | Email | Jabatan | Role | Password |
|----|------|-------|---------|------|----------|
| 10 | Request GBD | request.GBD@company.com | Staff Request | requested_by | password123 |
| 11 | Acknowledge GBD | acknowledge.GBD@company.com | Supervisor | acknowledged_by | password123 |
| 12 | Approve GBD | approve.GBD@company.com | Manager | approved_by | password123 |

### 🏢 **Gudang Medan (GMD)**

| ID | Nama | Email | Jabatan | Role | Password |
|----|------|-------|---------|------|----------|
| 13 | Request GMD | request.GMD@company.com | Staff Request | requested_by | password123 |
| 14 | Acknowledge GMD | acknowledge.GMD@company.com | Supervisor | acknowledged_by | password123 |
| 15 | Approve GMD | approve.GMD@company.com | Manager | approved_by | password123 |

### 🏢 **Gudang Makassar (GMK)**

| ID | Nama | Email | Jabatan | Role | Password |
|----|------|-------|---------|------|----------|
| 16 | Request GMK | request.GMK@company.com | Staff Request | requested_by | password123 |
| 17 | Acknowledge GMK | acknowledge.GMK@company.com | Supervisor | acknowledged_by | password123 |
| 18 | Approve GMK | approve.GMK@company.com | Manager | approved_by | password123 |

---

## Workflow Approval

### 📋 **Alur Kerja Standar**

```
1. Request → 2. Acknowledge → 3. Approve
```

#### **Tahap 1: Request**
- **User:** Staff Request (requested_by)
- **Aktivitas:** Membuat request/order
- **Status:** Pending

#### **Tahap 2: Acknowledge**
- **User:** Supervisor (acknowledged_by)
- **Aktivitas:** Mengakui/mengetahui request
- **Status:** Acknowledged

#### **Tahap 3: Approve**
- **User:** Manager (approved_by)
- **Aktivitas:** Menyetujui request
- **Status:** Approved

---

## Implementasi Teknis

### Seeder File
```php
// File: database/seeders/SampleUsersSeeder.php
class SampleUsersSeeder extends Seeder
{
    public function run(): void
    {
        $lokasi = MasterDataLokasi::all();

        foreach ($lokasi as $location) {
            // Create 3 users per location
            // 1. Request user
            // 2. Acknowledge user  
            // 3. Approve user
        }
    }
}
```

### Database Schema
```sql
-- Users table structure
users:
- id (Primary Key)
- name (VARCHAR)
- email (VARCHAR, Unique)
- password (Hashed)
- jabatan (VARCHAR)
- id_lokasi (Foreign Key to master_data_lokasi)
- is_attn (BOOLEAN)
- signature (TEXT, Nullable)
```

### Relationship
```php
// User belongs to Location
public function lokasi()
{
    return $this->belongsTo(MasterDataLokasi::class, 'id_lokasi');
}
```

---

## Penggunaan dalam Sistem

### 1. **Work Order**
```php
// Contoh penggunaan dalam model WorkOrder
$workOrder->requested_by = $requestUser->id;
$workOrder->acknowledged_by = $acknowledgeUser->id;
$workOrder->approved_by = $approveUser->id;
```

### 2. **Order List**
```php
// Contoh penggunaan dalam model OrderList
$orderList->requested_by = $requestUser->id;
$orderList->acknowledged_by = $acknowledgeUser->id;
$orderList->approved_by = $approveUser->id;
```

### 3. **Purchase Order**
```php
// Contoh penggunaan dalam model PurchaseOrder
$purchaseOrder->requested_by = $requestUser->id;
$purchaseOrder->acknowledged_by = $acknowledgeUser->id;
$purchaseOrder->approved_by = $approveUser->id;
```

---

## Keamanan dan Permission

### Password Policy
- **Default Password:** `password123`
- **Rekomendasi:** Ganti password setelah login pertama
- **Enkripsi:** Menggunakan Laravel Hash

### Permission Management
```php
// Contoh permission untuk setiap role
'request' => [
    'create_work_order',
    'create_order_list',
    'create_purchase_order'
],
'acknowledge' => [
    'acknowledge_work_order',
    'acknowledge_order_list',
    'acknowledge_purchase_order'
],
'approve' => [
    'approve_work_order',
    'approve_order_list',
    'approve_purchase_order'
]
```

---

## Maintenance dan Monitoring

### Backup Strategy
```bash
# Backup users data
php artisan tinker --execute="App\Models\User::where('email', 'like', '%@company.com')->get()->toJson()"
```

### Monitoring
```php
// Check user activity
$activeUsers = User::where('last_login_at', '>=', now()->subDays(30))->count();
```

### Cleanup
```php
// Remove sample users (if needed)
User::where('email', 'like', '%@company.com')->delete();
```

---

## Rekomendasi Pengembangan

### 1. **Role-based Access Control**
- Implementasi permission yang lebih granular
- Role hierarchy yang jelas
- Audit trail untuk setiap action

### 2. **Notification System**
- Email notification untuk setiap approval stage
- Real-time notification menggunakan WebSocket
- SMS notification untuk urgent approvals

### 3. **Signature Management**
- Digital signature untuk approval
- Signature verification
- Audit trail untuk signatures

### 4. **Mobile Access**
- Mobile app untuk approval
- Push notification
- Offline capability

---

## Kesimpulan

Sample user ini memberikan fondasi yang solid untuk sistem workflow approval di WMS. Dengan struktur yang jelas dan role yang terdefinisi, sistem dapat mengelola proses approval dengan efisien dan aman.

**Total User Created:** 15 users (3 per lokasi × 5 lokasi)
**Lokasi Covered:** 5 lokasi gudang
**Role Types:** 3 role per lokasi 