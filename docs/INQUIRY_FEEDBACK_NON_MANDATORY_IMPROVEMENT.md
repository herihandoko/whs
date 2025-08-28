# Inquiry Feedback Non-Mandatory Improvement

## Overview
Menghilangkan validasi mandatory pada Form Feedback Supplier, sehingga user dapat submit feedback meskipun belum mengisi semua field Brand, Price, dan Stock.

## Changes Made

### 1. Form View Update
**File:** `resources/views/inquiry/partials/supplier-feedback-form.blade.php`

#### Remove Required Attributes
Menghapus atribut `required` dari semua input field:

```html
<!-- Before -->
<input type="text"
       name="feedback[{{ $detail->id }}][{{ $j }}][brand]"
       class="form-control form-control-sm"
       value="{{ $fb->brand ?? '' }}"
       placeholder="Nama brand..."
       required>

<!-- After -->
<input type="text"
       name="feedback[{{ $detail->id }}][{{ $j }}][brand]"
       class="form-control form-control-sm"
       value="{{ $fb->brand ?? '' }}"
       placeholder="Nama brand...">
```

#### Fields Updated
- ✅ **Brand:** Menghapus `required`
- ✅ **Price:** Menghapus `required`
- ✅ **Stock:** Menghapus `required`
- ✅ **Weight:** Sudah tidak required
- ✅ **Satuan:** Sudah tidak required
- ✅ **Location:** Sudah tidak required

### 2. JavaScript Update
**File:** `resources/views/inquiry/partials/supplier-feedback-form.blade.php`

#### Remove Required from Dynamic Rows
Menghapus `required` dari JavaScript yang menambah brand baru:

```javascript
// Before
var newRow = `<tr class="brand-row">
    <td>
        <input type="text"
               name="feedback[${detailId}][${rowCount}][brand]"
               class="form-control form-control-sm"
               placeholder="Nama brand..."
               required>
    </td>
    <td>
        <div class="input-group input-group-sm">
            <span class="input-group-text">Rp</span>
            <input type="text"
                   name="feedback[${detailId}][${rowCount}][price]"
                   class="form-control number-format"
                   placeholder="0"
                   required>
        </div>
    </td>
    <td>
        <input type="text"
               name="feedback[${detailId}][${rowCount}][stock]"
               class="form-control form-control-sm number-format"
               placeholder="0"
               required>
    </td>
    // ... other fields
</tr>`;

// After
var newRow = `<tr class="brand-row">
    <td>
        <input type="text"
               name="feedback[${detailId}][${rowCount}][brand]"
               class="form-control form-control-sm"
               placeholder="Nama brand...">
    </td>
    <td>
        <div class="input-group input-group-sm">
            <span class="input-group-text">Rp</span>
            <input type="text"
                   name="feedback[${detailId}][${rowCount}][price]"
                   class="form-control number-format"
                   placeholder="0">
        </div>
    </td>
    <td>
        <input type="text"
               name="feedback[${detailId}][${rowCount}][stock]"
               class="form-control form-control-sm number-format"
               placeholder="0">
    </td>
    // ... other fields
</tr>`;
```

### 3. Controller Update
**File:** `app/Http/Controllers/InquiryController.php`

#### Update Validation Rules
Mengubah validasi dari `required` menjadi `nullable`:

```php
// Before
$request->validate([
    'feedback.*.*.brand' => 'nullable|string',
    'feedback.*.*.price' => 'required|numeric|min:0',
    'feedback.*.*.stock' => 'required|integer|min:0',
    'feedback.*.*.weight' => 'nullable|numeric|min:0',
    'feedback.*.*.satuan' => 'nullable|string|max:50',
    'feedback.*.*.location' => 'nullable|string',
]);

// After
$request->validate([
    'feedback.*.*.brand' => 'nullable|string',
    'feedback.*.*.price' => 'nullable|numeric|min:0',
    'feedback.*.*.stock' => 'nullable|integer|min:0',
    'feedback.*.*.weight' => 'nullable|numeric|min:0',
    'feedback.*.*.satuan' => 'nullable|string|max:50',
    'feedback.*.*.location' => 'nullable|string',
]);
```

## Features

### 1. Flexible Form Submission
- **No Mandatory Fields:** User dapat submit form meskipun belum mengisi semua field
- **Partial Data:** Dapat menyimpan feedback dengan data yang tidak lengkap
- **Incremental Updates:** User dapat menambah data secara bertahap

### 2. User Experience
- **No Form Blocking:** Form tidak akan diblokir karena field kosong
- **Flexible Input:** User dapat mengisi field sesuai kebutuhan
- **Save Progress:** Dapat menyimpan progress meskipun belum lengkap

### 3. Data Handling
- **Skip Empty Rows:** Controller akan skip row yang benar-benar kosong
- **Null Values:** Field kosong akan disimpan sebagai `null`
- **Validation:** Tetap ada validasi format untuk field yang diisi

## Behavior Changes

### Before (Mandatory)
```
❌ Form tidak bisa submit jika:
- Brand kosong
- Price kosong  
- Stock kosong

✅ Form hanya bisa submit jika semua field terisi
```

### After (Non-Mandatory)
```
✅ Form bisa submit meskipun:
- Brand kosong
- Price kosong
- Stock kosong
- Semua field kosong

✅ User dapat menyimpan feedback parsial
```

## Data Processing Logic

### Controller Logic
```php
foreach ($feedbackData as $detailId => $brands) {
    foreach ($brands as $brandData) {
        // Skip jika semua field kosong
        if (empty($brandData['brand']) && empty($brandData['price']) && empty($brandData['stock'])) {
            continue;
        }

        // Simpan data yang ada (bisa parsial)
        InquirySupplierFeedback::create([
            'brand' => $brandData['brand'] ?? null,
            'price' => $brandData['price'] ?? null,
            'stock' => $brandData['stock'] ?? null,
            // ... other fields
        ]);
    }
}
```

## Benefits

1. **User Flexibility:** User dapat submit feedback sesuai kemampuan dan informasi yang tersedia
2. **Progressive Data Entry:** Dapat menambah data secara bertahap
3. **No Blocking:** Form tidak menghalangi user untuk menyimpan progress
4. **Better UX:** Pengalaman yang lebih user-friendly
5. **Data Preservation:** Tidak ada data yang hilang karena validasi

## URL
- `https://wms.test/inquiry/5` - Form Feedback Supplier sekarang non-mandatory

## Technical Notes

- Semua field menjadi `nullable` di validasi
- Controller tetap skip row yang benar-benar kosong
- Data yang diisi akan disimpan, yang kosong akan menjadi `null`
- Tidak ada perubahan pada database schema
- Backward compatible dengan data yang sudah ada
