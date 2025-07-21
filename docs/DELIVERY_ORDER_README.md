# Delivery Order (DO) Module

## Overview
Delivery Order (DO) adalah modul yang menghubungkan Purchase Order (PO) dengan proses penerimaan barang. DO berfungsi sebagai dokumen pengiriman yang dikirim ke supplier untuk mengkonfirmasi pengiriman barang sesuai dengan PO yang telah diapprove.

## Business Process Flow

### 1. **Draft** → **Submitted** → **Acknowledged** → **Approved** → **In Transit** → **Delivered** → **Received** → **Closed**

### 2. **Status Workflow:**
- **Draft**: DO baru dibuat, masih bisa diedit
- **Submitted**: DO disubmit untuk review
- **Acknowledged**: DO diakui oleh pihak terkait
- **Approved**: DO diapprove dan siap untuk dikirim ke supplier
- **In Transit**: Barang sedang dalam perjalanan
- **Delivered**: Barang telah dikirim oleh supplier
- **Received**: Barang telah diterima di site
- **Closed**: DO selesai dan ditutup

### 3. **Priority Levels:**
- **Low**: Prioritas rendah
- **Normal**: Prioritas normal
- **High**: Prioritas tinggi
- **Urgent**: Prioritas mendesak

## Features

### 1. **CRUD Operations**
- ✅ Create DO dari PO yang approved
- ✅ Read/View DO dengan detail lengkap
- ✅ Update DO (hanya dalam status Draft/Rejected)
- ✅ Delete DO (hanya dalam status Draft/Rejected)

### 2. **Workflow Management**
- ✅ Submit DO
- ✅ Acknowledge DO
- ✅ Approve/Reject DO
- ✅ Set In Transit
- ✅ Mark as Delivered
- ✅ Receive DO (auto update inventory)
- ✅ Close DO

### 3. **Integration**
- ✅ Integrasi dengan Purchase Order
- ✅ Auto-generate DO number
- ✅ Auto-fill supplier info dari PO
- ✅ Auto-create DO details dari PO details
- ✅ Auto-update inventory saat receive

### 4. **Filtering & Search**
- ✅ Filter by nomor DO
- ✅ Filter by nomor PO
- ✅ Filter by supplier
- ✅ Filter by status
- ✅ Filter by priority
- ✅ Filter by tanggal DO
- ✅ Filter by estimasi tiba

### 5. **Permissions**
- ✅ delivery-order-list
- ✅ delivery-order-create
- ✅ delivery-order-edit
- ✅ delivery-order-delete
- ✅ delivery-order-submit
- ✅ delivery-order-acknowledge
- ✅ delivery-order-approve
- ✅ delivery-order-process

## Database Schema

### Table: `delivery_orders`
```sql
- id (bigint, primary key)
- nomor_do (string, unique)
- purchase_order_id (bigint, foreign key)
- supplier_id (bigint, foreign key)
- supplier_name (string)
- supplier_address (string, nullable)
- supplier_phone (string, nullable)
- supplier_email (string, nullable)
- tanggal_do (date)
- tanggal_estimasi_tiba (date)
- tanggal_aktual_tiba (date, nullable)
- status (enum)
- priority (enum)
- keterangan (text, nullable)
- remarks (text, nullable)
- rejection_reason (text, nullable)
- total_amount (decimal)
- currency (string)
- lokasi_id (bigint, foreign key)
- created_by (bigint, foreign key)
- updated_by (bigint, foreign key)
- deleted_by (bigint, foreign key)
- approved_by (bigint, foreign key)
- approved_at (timestamp, nullable)
- acknowledged_by (bigint, foreign key)
- acknowledged_at (timestamp, nullable)
- rejected_by (bigint, foreign key)
- rejected_at (timestamp, nullable)
- delivered_by (bigint, foreign key)
- delivered_at (timestamp, nullable)
- received_by (bigint, foreign key)
- received_at (timestamp, nullable)
- created_at (timestamp)
- updated_at (timestamp)
- deleted_at (timestamp, soft delete)
```

### Table: `delivery_order_details`
```sql
- id (bigint, primary key)
- delivery_order_id (bigint, foreign key)
- purchase_order_detail_id (bigint, foreign key)
- sparepart_id (bigint, foreign key)
- nomor_part (string)
- nama_part (string)
- nama_merek (string, nullable)
- satuan_id (bigint, foreign key)
- qty_ordered (integer)
- qty_delivered (integer)
- qty_received (integer)
- unit_price (decimal)
- total_price (decimal)
- keterangan (text, nullable)
- created_by (bigint, foreign key)
- updated_by (bigint, foreign key)
- deleted_by (bigint, foreign key)
- created_at (timestamp)
- updated_at (timestamp)
- deleted_at (timestamp, soft delete)
```

## API Endpoints

### 1. **Resource Routes**
- `GET /delivery-order` - List semua DO
- `GET /delivery-order/create` - Form create DO
- `POST /delivery-order` - Store DO baru
- `GET /delivery-order/{id}` - Show detail DO
- `GET /delivery-order/{id}/edit` - Form edit DO
- `PUT /delivery-order/{id}` - Update DO
- `DELETE /delivery-order/{id}` - Delete DO

### 2. **Workflow Routes**
- `POST /delivery-order/{id}/submit` - Submit DO
- `POST /delivery-order/{id}/acknowledge` - Acknowledge DO
- `POST /delivery-order/{id}/approve` - Approve DO
- `POST /delivery-order/{id}/reject` - Reject DO
- `POST /delivery-order/{id}/in-transit` - Set In Transit
- `POST /delivery-order/{id}/deliver` - Mark as Delivered
- `POST /delivery-order/{id}/receive` - Receive DO
- `POST /delivery-order/{id}/close` - Close DO
- `POST /delivery-order/{id}/cancel` - Cancel DO

### 3. **AJAX Routes**
- `GET /delivery-order/po/{id}/details` - Get PO details for AJAX

## Usage Examples

### 1. **Create DO from PO**
```php
// Get approved PO that don't have DO yet
$purchaseOrders = PurchaseOrder::where('status', PurchaseOrder::STATUS_APPROVED)
    ->whereDoesntHave('deliveryOrders')
    ->where('lokasi_id', Auth::user()->id_lokasi)
    ->get();

// Generate DO number
$doNumber = DeliveryOrder::generateDONumber();
```

### 2. **Workflow Actions**
```php
// Submit DO
if ($deliveryOrder->canBeSubmitted()) {
    $deliveryOrder->update([
        'status' => DeliveryOrder::STATUS_SUBMITTED,
        'updated_by' => Auth::id(),
    ]);
}

// Receive DO and update inventory
if ($deliveryOrder->canBeReceived()) {
    DB::transaction(function() use ($deliveryOrder) {
        $deliveryOrder->update([
            'status' => DeliveryOrder::STATUS_RECEIVED,
            'received_by' => Auth::id(),
            'received_at' => now(),
        ]);
        
        // Update inventory for each item
        foreach ($deliveryOrder->details as $detail) {
            $inventory = Inventory::where('sparepart_id', $detail->sparepart_id)
                ->where('lokasi_id', Auth::user()->id_lokasi)
                ->first();
                
            if ($inventory) {
                $inventory->addStock($detail->qty_received, "Barang masuk dari DO: {$deliveryOrder->nomor_do}");
            }
        }
    });
}
```

### 3. **Filtering**
```php
$query = DeliveryOrder::with(['purchaseOrder', 'supplier', 'creator'])
    ->byLokasi();

if ($request->filled('nomor_do')) {
    $query->where('nomor_do', 'like', '%' . $request->nomor_do . '%');
}

if ($request->filled('status')) {
    $query->where('status', $request->status);
}

$deliveryOrders = $query->orderBy('created_at', 'desc')->paginate(10);
```

## Integration Points

### 1. **Purchase Order Integration**
- DO dibuat dari PO yang approved
- DO details diisi otomatis dari PO details
- Supplier info diambil dari PO

### 2. **Inventory Integration**
- Saat DO received, inventory otomatis terupdate
- Jika inventory belum ada, akan dibuat otomatis
- Tracking history barang masuk

### 3. **User Management Integration**
- Role-based permissions
- User tracking untuk semua actions
- Activity logging

## Security Features

### 1. **Permission-based Access**
- Setiap action memerlukan permission yang sesuai
- Role-based menu visibility
- Data isolation per lokasi

### 2. **Data Validation**
- Server-side validation untuk semua inputs
- Business rule validation
- Status transition validation

### 3. **Audit Trail**
- Activity logging untuk semua actions
- User tracking untuk create/update/delete
- Timestamp tracking untuk workflow actions

## Future Enhancements

### 1. **Phase 2 Features**
- [ ] Email notifications untuk workflow actions
- [ ] PDF generation untuk DO
- [ ] Barcode/QR code integration
- [ ] Mobile app integration
- [ ] Real-time tracking

### 2. **Advanced Features**
- [ ] Partial delivery support
- [ ] Multiple delivery dates
- [ ] Delivery scheduling
- [ ] Route optimization
- [ ] Cost tracking

### 3. **Reporting**
- [ ] DO performance reports
- [ ] Supplier delivery performance
- [ ] Delivery time analysis
- [ ] Cost analysis reports

## Troubleshooting

### 1. **Common Issues**
- **DO tidak bisa dibuat**: Pastikan ada PO yang approved dan belum memiliki DO
- **Status tidak bisa diubah**: Periksa permission dan business rules
- **Inventory tidak terupdate**: Periksa lokasi user dan sparepart availability

### 2. **Error Handling**
- Semua actions menggunakan try-catch
- Database transactions untuk critical operations
- User-friendly error messages

### 3. **Performance**
- Eager loading untuk relationships
- Database indexing untuk frequently queried fields
- Pagination untuk large datasets

## Conclusion

Delivery Order module telah berhasil diimplementasikan dengan fitur lengkap yang mencakup:
- ✅ Complete CRUD operations
- ✅ Full workflow management
- ✅ Integration dengan PO dan Inventory
- ✅ Role-based permissions
- ✅ Comprehensive filtering
- ✅ Activity logging
- ✅ Data validation

Module ini siap untuk digunakan dalam production environment dan dapat dikembangkan lebih lanjut sesuai kebutuhan bisnis. 