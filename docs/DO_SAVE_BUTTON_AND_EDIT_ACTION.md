# Delivery Order - Add Save Button and Edit Action

## Overview
Menambahkan button "Simpan DO" di form create dan edit Delivery Order, serta action "edit" di list DO untuk memberikan fleksibilitas dalam menyimpan DO sebagai draft atau langsung submit.

## Problem
Sebelumnya DO hanya memiliki button "Submit" yang langsung mengubah status menjadi "Delivered", padahal user mungkin ingin menyimpan DO sebagai draft terlebih dahulu sebelum submit.

## Changes Made

### 1. Delivery Order Create Form
**File:** `resources/views/delivery-order/create.blade.php`

#### Add Save Button
```html
<!-- Before -->
<button type="button" class="btn btn-primary me-2" id="submit-do-btn">
    <i data-feather="send" class="me-1" style="width: 16px; height: 16px;"></i>
    Submit Delivery Order
</button>

<!-- After -->
<button type="submit" class="btn btn-secondary me-2" name="action_type" value="save">
    <i data-feather="save" class="me-1" style="width: 16px; height: 16px;"></i>
    Simpan DO
</button>
<button type="button" class="btn btn-primary me-2" id="submit-do-btn">
    <i data-feather="send" class="me-1" style="width: 16px; height: 16px;"></i>
    Submit Delivery Order
</button>
```

### 2. Delivery Order Edit Form
**File:** `resources/views/delivery-order/edit.blade.php`

#### Add Save and Submit Buttons
```html
<!-- Before -->
<button type="submit" class="btn btn-primary">
    <i data-feather="save"></i> Update DO
</button>

<!-- After -->
<button type="submit" class="btn btn-secondary me-2" name="action_type" value="update">
    <i data-feather="save"></i> Simpan DO
</button>
<button type="submit" class="btn btn-primary" name="action_type" value="submit">
    <i data-feather="send"></i> Submit DO
</button>
```

### 3. Delivery Order Controller
**File:** `app/Http/Controllers/DeliveryOrderController.php`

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
         DeliveryOrder::STATUS_DELIVERED : 
         DeliveryOrder::STATUS_DRAFT;

$deliveryOrder = DeliveryOrder::create([
    // ... other fields
    'status' => $status,
    'delivered_by' => $status === DeliveryOrder::STATUS_DELIVERED ? Auth::id() : null,
    'delivered_at' => $status === DeliveryOrder::STATUS_DELIVERED ? now() : null,
]);
```

#### Handle Status Based on Action Type (Update Method)
```php
// Handle action_type for status update
if ($request->input('action_type') === 'submit') {
    $updateData['status'] = DeliveryOrder::STATUS_DELIVERED;
    $updateData['delivered_by'] = Auth::id();
    $updateData['delivered_at'] = now();
}
```

#### Update Success Messages
```php
// Store method
$message = 'Delivery Order berhasil dibuat.';
if ($request->input('action_type') === 'submit') {
    $message .= ' DO langsung berstatus Delivered.';
} else {
    $message .= ' DO berstatus Draft.';
}

// Update method
$message = 'Delivery Order berhasil diperbarui.';
if ($request->input('action_type') === 'submit') {
    $message .= ' DO berstatus Delivered.';
}
```

### 4. Delivery Order Index (List)
**File:** `resources/views/delivery-order/index.blade.php`

#### Edit Action Already Exists
Action "Edit" sudah ada di dropdown menu untuk DO dengan status `draft` atau `rejected`:

```html
@if(in_array($deliveryOrder->status, ['draft', 'rejected']))
    @can('delivery-order-edit')
    <li>
        <a class="dropdown-item" href="{{ route('delivery-order.edit', $deliveryOrder) }}">
            <i data-feather="edit-2" class="me-50"></i>
            <span>Edit</span>
        </a>
    </li>
    @endcan
@endif
```

## Workflow Changes

### Before (Old Workflow)
```
Create DO → Submit → Status: Delivered
Edit DO → Update → Status: Unchanged
```

### After (New Workflow)
```
Create DO → Simpan → Status: Draft
Create DO → Submit → Status: Delivered
Edit DO → Simpan → Status: Unchanged  
Edit DO → Submit → Status: Delivered
```

## Benefits

### 1. Better User Experience
- **Draft Support:** User bisa menyimpan DO sebagai draft untuk revisi
- **Flexible Workflow:** Pilihan untuk simpan atau submit langsung
- **Clear Actions:** Button yang jelas untuk setiap aksi

### 2. Improved Data Integrity
- **Draft Status:** DO draft tidak langsung mempengaruhi inventory
- **Validation:** User bisa validasi data sebelum submit
- **Revision Support:** Mudah untuk edit dan revisi DO

### 3. Enhanced Workflow
- **Two-Step Process:** Simpan draft → Review → Submit
- **Status Tracking:** Status yang jelas untuk setiap tahap
- **Audit Trail:** Log aktivitas yang lebih detail

## Technical Implementation

### 1. Form Buttons
- **Save Button:** `action_type = "save"` atau `"update"`
- **Submit Button:** `action_type = "submit"`
- **Visual Distinction:** Secondary vs Primary button styling

### 2. Controller Logic
- **Status Determination:** Berdasarkan `action_type`
- **Conditional Fields:** `delivered_by` dan `delivered_at` hanya jika submit
- **Validation:** Action type validation di controller

### 3. Success Messages
- **Dynamic Messages:** Pesan yang berbeda berdasarkan action
- **Status Information:** Memberitahu user tentang status DO
- **User Feedback:** Konfirmasi yang jelas untuk setiap aksi

## User Impact

### 1. Create DO
- **Save as Draft:** Button "Simpan DO" untuk menyimpan sebagai draft
- **Submit Directly:** Button "Submit" untuk langsung delivered
- **Clear Choice:** User bisa pilih sesuai kebutuhan

### 2. Edit DO
- **Save Changes:** Button "Simpan DO" untuk menyimpan perubahan
- **Submit Changes:** Button "Submit DO" untuk submit dan delivered
- **Status Update:** Status berubah sesuai action yang dipilih

### 3. List DO
- **Edit Action:** Dropdown menu dengan action "Edit" untuk draft/rejected DO
- **Status Visibility:** Status yang jelas di list
- **Action Availability:** Edit hanya untuk status yang sesuai

## Future Considerations

### 1. Enhanced Draft Features
- **Draft List:** Filter khusus untuk DO draft
- **Draft Notifications:** Notifikasi untuk DO draft yang belum submit
- **Auto-Save:** Auto-save untuk draft DO

### 2. Workflow Improvements
- **Approval Process:** Workflow approval untuk DO
- **Status Transitions:** Transisi status yang lebih fleksibel
- **Bulk Actions:** Bulk submit untuk multiple DO

### 3. User Interface
- **Status Badges:** Badge yang lebih informatif
- **Progress Indicators:** Indikator progress untuk workflow
- **Quick Actions:** Quick actions di list view
