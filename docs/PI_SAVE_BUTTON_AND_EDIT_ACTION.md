# Purchase Invoice - Add Save Button and Edit Action

## Overview
Menambahkan button "Simpan PI" di form create dan edit Purchase Invoice, serta action "edit" di list PI untuk memberikan fleksibilitas dalam menyimpan PI sebagai draft atau langsung submit.

## Problem
Sebelumnya PI hanya memiliki button "Simpan Invoice" yang langsung mengubah status menjadi "Draft", padahal user mungkin ingin langsung submit PI atau menyimpan sebagai draft terlebih dahulu.

## Changes Made

### 1. Purchase Invoice Create Form
**File:** `resources/views/purchase-invoice/create.blade.php`

#### Add Save and Submit Buttons
```html
<!-- Before -->
<button type="submit" class="btn btn-primary btn-enhanced">
    <i data-feather="save"></i> Simpan Invoice
</button>

<!-- After -->
<button type="submit" class="btn btn-secondary btn-enhanced me-2" name="action_type" value="save">
    <i data-feather="save"></i> Simpan PI
</button>
<button type="submit" class="btn btn-primary btn-enhanced" name="action_type" value="submit">
    <i data-feather="send"></i> Submit PI
</button>
```

### 2. Purchase Invoice Edit Form
**File:** `resources/views/purchase-invoice/edit.blade.php`

#### Add Save and Submit Buttons
```html
<!-- Before -->
<button type="submit" class="btn btn-primary btn-enhanced">
    <i data-feather="save"></i> Update Invoice
</button>

<!-- After -->
<button type="submit" class="btn btn-secondary btn-enhanced me-2" name="action_type" value="update">
    <i data-feather="save"></i> Simpan PI
</button>
<button type="submit" class="btn btn-primary btn-enhanced" name="action_type" value="submit">
    <i data-feather="send"></i> Submit PI
</button>
```

### 3. Purchase Invoice Controller
**File:** `app/Http/Controllers/PurchaseInvoiceController.php`

#### Add Action Type Validation
```php
// Store method
'action_type' => 'nullable|in:save,submit',

// Update method  
'action_type' => 'nullable|in:update,submit',
```

#### Handle Status Based on Action Type (Store Method)
```php
// Determine status based on action_type
$status = $request->input('action_type') === 'submit' ? 
         PurchaseInvoice::STATUS_SUBMITTED : 
         PurchaseInvoice::STATUS_DRAFT;

$purchaseInvoice = PurchaseInvoice::create([
    // ... other fields
    'status' => $status,
]);
```

#### Handle Status Based on Action Type (Update Method)
```php
// Prepare update data
$updateData = [
    // ... other fields
];

// Handle action_type for status update
if ($request->input('action_type') === 'submit') {
    $updateData['status'] = PurchaseInvoice::STATUS_SUBMITTED;
}

$purchaseInvoice->update($updateData);
```

#### Update PO Closing Logic
```php
// Handle PO closing logic - PO becomes CLOSED when Invoice is submitted
if ($purchaseOrder && $status === PurchaseInvoice::STATUS_SUBMITTED) {
    $purchaseOrder->update([
        'status' => PurchaseOrder::STATUS_CLOSED,
        'updated_by' => Auth::id(),
    ]);
    
    activity()
        ->performedOn($purchaseOrder)
        ->log('Purchase Order closed after Purchase Invoice submitted');
}
```

#### Update Success Messages
```php
// Store method
$message = 'Purchase Invoice berhasil dibuat.';
if ($status === PurchaseInvoice::STATUS_SUBMITTED) {
    $message .= ' PI berstatus Submitted.';
    if ($purchaseOrder) {
        $message .= ' Purchase Order telah ditutup.';
    }
} else {
    $message .= ' PI berstatus Draft.';
}

// Update method
$message = 'Purchase Invoice berhasil diperbarui.';
if ($request->input('action_type') === 'submit') {
    $message .= ' PI berstatus Submitted.';
}
```

### 4. Purchase Invoice Index (List)
**File:** `resources/views/purchase-invoice/index.blade.php`

#### Edit Action Already Exists
Action "Edit" sudah ada di dropdown menu untuk PI dengan status `draft` atau `rejected`:

```html
@can('purchase-invoice-edit')
@if(in_array($invoice->status, ['draft', 'rejected']))
<li>
    <a class="dropdown-item" href="{{ route('purchase-invoice.edit', $invoice->id) }}">
        <i class="fas fa-edit me-1"></i> Edit
    </a>
</li>
@endif
@endcan
```

## Workflow Changes

### Before (Old Workflow)
```
Create PI → Simpan → Status: Draft
Edit PI → Update → Status: Unchanged
PO Closing → When PI Created
```

### After (New Workflow)
```
Create PI → Simpan PI → Status: Draft
Create PI → Submit PI → Status: Submitted + PO Closed
Edit PI → Simpan PI → Status: Unchanged
Edit PI → Submit PI → Status: Submitted
PO Closing → When PI Submitted
```

## Benefits

### 1. Better User Experience
- **Draft Support:** User bisa menyimpan PI sebagai draft untuk revisi
- **Flexible Workflow:** Pilihan untuk simpan atau submit langsung
- **Clear Actions:** Button yang jelas untuk setiap aksi

### 2. Improved Data Integrity
- **Draft Status:** PI draft tidak langsung mempengaruhi PO status
- **Validation:** User bisa validasi data sebelum submit
- **Revision Support:** Mudah untuk edit dan revisi PI

### 3. Enhanced Workflow
- **Two-Step Process:** Simpan draft → Review → Submit
- **Status Tracking:** Status yang jelas untuk setiap tahap
- **Audit Trail:** Log aktivitas yang lebih detail

### 4. Better PO Management
- **Delayed PO Closing:** PO hanya ditutup ketika PI di-submit
- **Draft PI Support:** PI draft tidak mempengaruhi PO workflow
- **Clear Dependencies:** Hubungan PI-PO yang lebih jelas

## Technical Implementation

### 1. Form Buttons
- **Save Button:** `action_type = "save"` atau `"update"`
- **Submit Button:** `action_type = "submit"`
- **Visual Distinction:** Secondary vs Primary button styling

### 2. Controller Logic
- **Status Determination:** Berdasarkan `action_type`
- **PO Closing Logic:** Hanya ketika PI di-submit
- **Validation:** Action type validation di controller

### 3. Success Messages
- **Dynamic Messages:** Pesan yang berbeda berdasarkan action
- **Status Information:** Memberitahu user tentang status PI
- **PO Status Info:** Informasi tentang PO closing

## User Impact

### 1. Create PI
- **Save as Draft:** Button "Simpan PI" untuk menyimpan sebagai draft
- **Submit Directly:** Button "Submit PI" untuk langsung submitted
- **Clear Choice:** User bisa pilih sesuai kebutuhan

### 2. Edit PI
- **Save Changes:** Button "Simpan PI" untuk menyimpan perubahan
- **Submit Changes:** Button "Submit PI" untuk submit dan ubah status
- **Status Update:** Status berubah sesuai action yang dipilih

### 3. List PI
- **Edit Action:** Dropdown menu dengan action "Edit" untuk draft/rejected PI
- **Status Visibility:** Status yang jelas di list
- **Action Availability:** Edit hanya untuk status yang sesuai

### 4. PO Management
- **Draft PI:** PO tetap terbuka ketika PI masih draft
- **Submitted PI:** PO ditutup ketika PI di-submit
- **Clear Workflow:** Workflow yang lebih predictable

## Future Considerations

### 1. Enhanced Draft Features
- **Draft List:** Filter khusus untuk PI draft
- **Draft Notifications:** Notifikasi untuk PI draft yang belum submit
- **Auto-Save:** Auto-save untuk draft PI

### 2. Workflow Improvements
- **Approval Process:** Workflow approval untuk PI
- **Status Transitions:** Transisi status yang lebih fleksibel
- **Bulk Actions:** Bulk submit untuk multiple PI

### 3. User Interface
- **Status Badges:** Badge yang lebih informatif
- **Progress Indicators:** Indikator progress untuk workflow
- **Quick Actions:** Quick actions di list view

### 4. PO-PI Relationship
- **PI History:** Track semua PI untuk satu PO
- **Partial Invoicing:** Support untuk partial invoicing
- **Invoice Validation:** Validasi invoice terhadap PO details
