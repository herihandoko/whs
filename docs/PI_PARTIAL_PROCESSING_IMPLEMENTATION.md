# Purchase Invoice - Partial Processing Implementation

## Overview
Implementasi partial processing untuk Purchase Invoice (PI) yang memungkinkan user untuk meng-invoice sebagian dari quantity yang di-order dalam Purchase Order (PO).

## Problem Sebelumnya
- PI hanya bisa meng-invoice seluruh qty_ordered dari PO
- Satu PO hanya bisa memiliki satu PI
- PO langsung ditutup setelah PI dibuat
- Tidak ada support untuk multiple PI per PO

## Solution
Implementasi sistem partial invoicing yang memungkinkan:
- Multiple PI per PO
- Partial quantity invoicing
- PO tetap terbuka sampai semua item fully invoiced
- Real-time calculation dan validation

## Changes Made

### 1. Model Updates

#### PurchaseOrderDetail Model
**File:** `app/Models/PurchaseOrderDetail.php`

##### Add Relationships and Methods
```php
// Relationship with Purchase Invoice Details
public function purchaseInvoiceDetails()
{
    return $this->hasMany(PurchaseInvoiceDetail::class, 'purchase_order_detail_id');
}

// Get total quantity that has been invoiced
public function getInvoicedQuantityAttribute()
{
    return $this->purchaseInvoiceDetails()
        ->whereHas('purchaseInvoice', function($query) {
            $query->whereNotIn('status', ['draft', 'cancelled']);
        })
        ->sum('qty_invoiced');
}

// Get remaining quantity that can be invoiced
public function getRemainingQuantityAttribute()
{
    return max(0, $this->qty_ordered - $this->invoiced_quantity);
}

// Check if this detail is fully invoiced
public function isFullyInvoiced()
{
    return $this->remaining_quantity <= 0;
}

// Check if this detail is partially invoiced
public function isPartiallyInvoiced()
{
    return $this->invoiced_quantity > 0 && $this->invoiced_quantity < $this->qty_ordered;
}

// Check if this detail can be invoiced
public function canBeInvoiced()
{
    return $this->remaining_quantity > 0;
}
```

#### PurchaseOrder Model
**File:** `app/Models/PurchaseOrder.php`

##### Add Partial Invoicing Methods
```php
/**
 * Check if PO can be invoiced (has remaining quantities)
 */
public function canBeInvoiced()
{
    return $this->details->some(function($detail) {
        return $detail->canBeInvoiced();
    });
}

/**
 * Check if PO is fully invoiced
 */
public function isFullyInvoiced()
{
    return $this->details->every(function($detail) {
        return $detail->isFullyInvoiced();
    });
}

/**
 * Check if PO is partially invoiced
 */
public function isPartiallyInvoiced()
{
    return $this->details->some(function($detail) {
        return $detail->isPartiallyInvoiced();
    });
}

/**
 * Get total remaining quantity that can be invoiced
 */
public function getTotalRemainingQuantity()
{
    return $this->details->sum(function($detail) {
        return $detail->remaining_quantity;
    });
}

/**
 * Get total invoiced quantity
 */
public function getTotalInvoicedQuantity()
{
    return $this->details->sum(function($detail) {
        return $detail->invoiced_quantity;
    });
}
```

### 2. Controller Updates

#### PurchaseInvoiceController
**File:** `app/Http/Controllers/PurchaseInvoiceController.php`

##### Update Create Method
```php
public function create()
{
    // Get processed POs that can be invoiced (has remaining quantities)
    $purchaseOrders = PurchaseOrder::whereIn('status', [PurchaseOrder::STATUS_APPROVED, PurchaseOrder::STATUS_CLOSED])
        ->where(function($query) {
            $query->where('lokasi_id', Auth::user()->id_lokasi) // Same location
                  ->orWhere('delivery_location_id', Auth::user()->id_lokasi); // Cross-location
        })
        ->whereHas('details', function($query) {
            // Only include POs that have details with remaining quantities
            $query->whereRaw('qty_ordered > COALESCE((
                SELECT SUM(pid.qty_invoiced) 
                FROM purchase_invoice_details pid
                INNER JOIN purchase_invoices pi ON pid.purchase_invoice_id = pi.id
                WHERE pid.purchase_order_detail_id = purchase_order_details.id
                AND pi.status NOT IN ("draft", "cancelled")
            ), 0)');
        })
        ->with(['supplier', 'details.sparepart.satuan', 'details.purchaseInvoiceDetails.purchaseInvoice'])
        ->orderBy('created_at', 'desc')
        ->get();
}
```

##### Update Store Method Validation
```php
$validator = Validator::make($request->all(), [
    'nomor_invoice' => 'required|string|max:50|unique:purchase_invoices,nomor_invoice',
    'purchase_order_id' => 'required|exists:purchase_orders,id',
    'supplier_id' => 'required|exists:master_supplier,id',
    'tanggal_invoice' => 'required|date',
    'discount_percentage' => 'nullable|numeric|min:0|max:100',
    'tax_percentage' => 'nullable|numeric|min:0|max:100',
    'keterangan' => 'nullable|string',
    'remarks' => 'nullable|string',
    'action_type' => 'nullable|in:save,submit',
    'invoice_items' => 'required|array|min:1',
    'invoice_items.*.purchase_order_detail_id' => 'required|exists:purchase_order_details,id',
    'invoice_items.*.qty_invoiced' => 'required|numeric|min:0.01',
]);
```

##### Update Store Method Logic
```php
// Create Invoice details from request items
foreach ($request->invoice_items as $item) {
    $poDetail = $purchaseOrder->details->find($item['purchase_order_detail_id']);
    
    if (!$poDetail) {
        throw new \Exception('Purchase Order Detail not found');
    }

    // Validate qty_invoiced doesn't exceed remaining quantity
    $remainingQty = $poDetail->remaining_quantity;
    $qtyInvoiced = min($item['qty_invoiced'], $remainingQty);
    
    if ($qtyInvoiced <= 0) {
        throw new \Exception("Cannot invoice quantity for item {$poDetail->nama_part}. No remaining quantity available.");
    }

    $unitPrice = $poDetail->unit_price ?? 0;
    $totalPrice = $qtyInvoiced * $unitPrice;
    
    PurchaseInvoiceDetail::create([
        'purchase_invoice_id' => $purchaseInvoice->id,
        'purchase_order_detail_id' => $poDetail->id,
        // ... other fields
        'qty_invoiced' => $qtyInvoiced,
        'qty_received' => $qtyInvoiced,
        'unit_price' => $unitPrice,
        'subtotal' => $totalPrice,
        'total_price' => $totalPrice,
        // ... other fields
    ]);
}
```

##### Update PO Closing Logic
```php
// Handle PO closing logic - PO becomes CLOSED when all items are fully invoiced
if ($purchaseOrder && $status === PurchaseInvoice::STATUS_SUBMITTED) {
    // Check if PO is fully invoiced after this invoice
    $purchaseOrder->load('details.purchaseInvoiceDetails.purchaseInvoice');
    
    $isFullyInvoiced = $purchaseOrder->details->every(function($detail) {
        return $detail->isFullyInvoiced();
    });
    
    if ($isFullyInvoiced) {
        $purchaseOrder->update([
            'status' => PurchaseOrder::STATUS_CLOSED,
            'updated_by' => Auth::id(),
        ]);
        
        activity()
            ->performedOn($purchaseOrder)
            ->log('Purchase Order closed after all items fully invoiced');
    } else {
        activity()
            ->performedOn($purchaseOrder)
            ->log('Purchase Invoice submitted - PO remains open for partial invoicing');
    }
}
```

##### Add getPODetails Method
```php
/**
 * Get PO details with remaining quantities for invoice
 */
public function getPODetails($id)
{
    try {
        $purchaseOrder = PurchaseOrder::with(['details.sparepart.satuan', 'details.purchaseInvoiceDetails.purchaseInvoice'])
            ->findOrFail($id);

        $details = $purchaseOrder->details->map(function($detail) {
            $remainingQty = $detail->remaining_quantity;
            $invoicedQty = $detail->invoiced_quantity;
            
            return [
                'id' => $detail->id,
                'sparepart_id' => $detail->sparepart_id,
                'nomor_part' => $detail->nomor_part,
                'nama_part' => $detail->nama_part,
                'nama_merek' => $detail->nama_merek,
                'satuan_id' => $detail->sparepart->satuan_id ?? 11,
                'satuan_nama' => $detail->sparepart->satuan->nama_satuan ?? 'PCS',
                'qty_ordered' => $detail->qty_ordered,
                'qty_invoiced' => $invoicedQty,
                'qty_remaining' => $remainingQty,
                'unit_price' => $detail->unit_price,
                'total_price' => $detail->total_price,
                'keterangan' => $detail->keterangan,
                'can_be_invoiced' => $detail->canBeInvoiced(),
                'is_fully_invoiced' => $detail->isFullyInvoiced(),
                'is_partially_invoiced' => $detail->isPartiallyInvoiced(),
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $details
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
}
```

### 3. View Updates

#### Create View
**File:** `resources/views/purchase-invoice/create.blade.php`

##### Update Table Structure
```html
<table class="table table-bordered" id="invoiceDetailsTable">
    <thead class="table-light">
        <tr>
            <th width="5%">No</th>
            <th width="15%">Nomor Part</th>
            <th width="20%">Nama Part</th>
            <th width="10%">Merek</th>
            <th width="20%">Qty to Invoice</th>
            <th width="15%">Unit Price</th>
            <th width="15%">Total Price</th>
        </tr>
    </thead>
    <tbody id="invoiceDetailsBody">
        <!-- Invoice details will be populated here -->
    </tbody>
</table>
```

##### Update JavaScript Functions
```javascript
function populateInvoiceDetails(details) {
    let html = '';
    let subtotal = 0;
    
    if (details && details.length > 0) {
        details.forEach((detail, index) => {
            // Skip if item is fully invoiced
            if (!detail.can_be_invoiced) {
                return;
            }
            
            const maxQty = detail.qty_remaining;
            const defaultQty = Math.min(maxQty, detail.qty_ordered);
            const totalPrice = defaultQty * (detail.unit_price || 0);
            subtotal += totalPrice;
            
            html += `
                <tr>
                    <td>${index + 1}</td>
                    <td>${detail.nomor_part || '-'}</td>
                    <td>${detail.nama_part || '-'}</td>
                    <td>${detail.nama_merek || '-'}</td>
                    <td>
                        <input type="number" 
                               class="form-control form-control-sm qty-input" 
                               name="invoice_items[${index}][qty_invoiced]" 
                               value="${defaultQty}" 
                               min="0.01" 
                               max="${maxQty}" 
                               step="0.01"
                               data-purchase-order-detail-id="${detail.id}"
                               data-unit-price="${detail.unit_price || 0}"
                               data-index="${index}"
                               onchange="updateRowTotal(this)">
                        <small class="text-muted">
                            Remaining: ${maxQty} | Ordered: ${detail.qty_ordered} | Invoiced: ${detail.qty_invoiced}
                        </small>
                        <input type="hidden" name="invoice_items[${index}][purchase_order_detail_id]" value="${detail.id}">
                    </td>
                    <td class="text-end">Rp ${(detail.unit_price || 0).toLocaleString('id-ID')}</td>
                    <td class="text-end row-total" data-index="${index}">Rp ${totalPrice.toLocaleString('id-ID')}</td>
                </tr>
            `;
        });
    } else {
        html = '<tr><td colspan="7" class="text-center">No items available for invoicing</td></tr>';
    }
    
    $('#invoiceDetailsBody').html(html);
    updateTotals(subtotal);
}

function updateRowTotal(input) {
    const qty = parseFloat($(input).val()) || 0;
    const unitPrice = parseFloat($(input).data('unit-price')) || 0;
    const index = $(input).data('index');
    const total = qty * unitPrice;
    
    $(`.row-total[data-index="${index}"]`).text('Rp ' + total.toLocaleString('id-ID'));
    updateTotals();
}

function updateTotals() {
    let subtotal = 0;
    
    // Calculate subtotal from all row totals
    $('.row-total').each(function() {
        const totalText = $(this).text().replace('Rp ', '').replace(/\./g, '');
        subtotal += parseFloat(totalText) || 0;
    });
    
    const tax = subtotal * 0.11; // 11% tax
    const discount = 0; // No discount for now
    const total = subtotal + tax - discount;
    
    $('#subtotal').text('Rp ' + subtotal.toLocaleString('id-ID'));
    $('#tax').text('Rp ' + tax.toLocaleString('id-ID'));
    $('#discount').text('Rp ' + discount.toLocaleString('id-ID'));
    $('#total').text('Rp ' + total.toLocaleString('id-ID'));
}
```

### 4. Routes
**File:** `routes/web.php`

```php
Route::get('purchase-invoice/get-po-details/{id}', [App\Http\Controllers\PurchaseInvoiceController::class, 'getPODetails'])->name('purchase-invoice.get-po-details');
```

## Workflow Changes

### Before (Old Workflow)
```
Create PO → Approve PO → Create PI → Invoice All Qty → Close PO
```

### After (New Workflow)
```
Create PO → Approve PO → Create PI 1 → Invoice Partial Qty → PO Remains Open
                ↓
            Create PI 2 → Invoice Remaining Qty → Close PO
```

## Benefits

### 1. Flexibility
- **Partial Invoicing:** User bisa invoice sebagian dari qty yang di-order
- **Multiple PI:** Satu PO bisa memiliki multiple PI
- **Flexible Workflow:** PO tetap terbuka sampai semua item fully invoiced

### 2. Better Data Integrity
- **Validation:** Mencegah over-invoicing
- **Real-time Calculation:** Update total secara real-time
- **Status Tracking:** Track status invoicing per item

### 3. User Experience
- **Visual Feedback:** Tampilkan remaining qty dan invoiced qty
- **Input Validation:** Validasi input qty secara real-time
- **Clear Information:** Informasi yang jelas tentang status setiap item

### 4. Business Logic
- **Accurate Tracking:** Track yang tepat untuk partial invoicing
- **Audit Trail:** Log aktivitas yang detail
- **Status Management:** Status PO yang akurat

## Technical Features

### 1. Real-time Validation
- Input qty tidak boleh melebihi remaining qty
- Validasi di frontend dan backend
- Error handling yang informatif

### 2. Dynamic Calculation
- Total price update secara real-time
- Tax dan discount calculation otomatis
- Subtotal calculation dari semua row

### 3. Status Tracking
- Track invoiced qty per item
- Track remaining qty per item
- Track PO status (open/closed)

### 4. Data Integrity
- Foreign key relationships
- Validation rules
- Transaction handling

## Future Enhancements

### 1. Advanced Features
- **Bulk Operations:** Bulk invoice multiple items
- **Template Support:** Invoice template customization
- **Auto-calculation:** Auto-calculate optimal qty

### 2. Reporting
- **Invoice History:** Track all invoices per PO
- **Partial Report:** Report partial invoicing
- **Analytics:** Invoice analytics dan trends

### 3. Workflow Improvements
- **Approval Process:** Multi-level approval untuk partial invoice
- **Notification:** Notifikasi untuk partial invoice
- **Integration:** Integration dengan accounting system

### 4. UI/UX Enhancements
- **Drag & Drop:** Drag and drop untuk item selection
- **Bulk Edit:** Bulk edit qty untuk multiple items
- **Advanced Filter:** Advanced filter untuk PO selection
