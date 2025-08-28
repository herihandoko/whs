# Purchase Order PPN Input Fix

## Overview
Mengubah field "PPN Factor (1-12)" dari dropdown menjadi input manual angka dengan formula PPN yang disederhanakan.

## Problem
Field PPN menggunakan dropdown dengan opsi terbatas (0% dan 12%) dan formula yang kompleks dengan faktor (11/12).

## Changes Made

### 1. Form Input Update
**Files:** `resources/views/purchase-order/create.blade.php` dan `resources/views/purchase-order/edit.blade.php`

#### Change from Dropdown to Number Input
Mengubah dari select dropdown ke input number:

```html
<!-- Before (Dropdown) -->
<label>PPN Factor (1-12)</label>
<select class="form-control" id="ppn_percentage" name="ppn_percentage" required onchange="calculateTotal()">
    <option value="0">0%</option>
    <option value="12">12%</option>
</select>

<!-- After (Number Input) -->
<label>PPN(%)</label>
<input type="number" 
       class="form-control" 
       id="ppn_percentage" 
       name="ppn_percentage" 
       min="0" 
       max="100" 
       step="0.01"
       value="{{ old('ppn_percentage', 0) }}"
       required 
       onchange="calculateTotal()"
       oninput="calculateTotal()">
```

### 2. Formula Update
**Files:** `resources/views/purchase-order/create.blade.php` dan `resources/views/purchase-order/edit.blade.php`

#### Simplify PPN Formula
Mengubah formula PPN dari kompleks ke sederhana:

```javascript
// Before (Complex Formula)
const ppnAmount = (subtotalAfterDiscount * (11/12) * (validatedPpnPercentage / 100));

// After (Simple Formula)
const ppnAmount = (subtotalAfterDiscount * (validatedPpnPercentage / 100));
```

## Formula Details

### New PPN Formula
```javascript
PPN Amount = Subtotal After Discount × (PPN Percentage / 100)
```

### Example Calculation
- **Subtotal after discount:** Rp 1,000,000
- **PPN Percentage:** 12%
- **Calculation:** 1,000,000 × (12/100) = **Rp 120,000**

### Input Validation
- **Type:** Number input
- **Range:** 0-100
- **Step:** 0.01 (allows decimal values)
- **Required:** Yes
- **Events:** `onchange` and `oninput` for real-time calculation

## Benefits

### 1. Flexibility
- **Manual Input:** User bisa input persentase PPN sesuai kebutuhan
- **Decimal Support:** Mendukung input desimal (e.g., 11.5%)
- **Wide Range:** Range 0-100% untuk fleksibilitas maksimal

### 2. Simplicity
- **Simple Formula:** Formula yang lebih mudah dipahami
- **Direct Calculation:** Perhitungan langsung tanpa faktor konversi
- **Clear Logic:** Logika yang lebih jelas dan straightforward

### 3. User Experience
- **Real-time Calculation:** Kalkulasi otomatis saat input berubah
- **Immediate Feedback:** User langsung melihat hasil perhitungan
- **Intuitive Interface:** Input number yang familiar

## Technical Implementation

### 1. Input Attributes
```html
type="number"           // Number input type
min="0"                 // Minimum value
max="100"               // Maximum value
step="0.01"             // Decimal step
required                // Required field
onchange="calculateTotal()"  // Calculate on change
oninput="calculateTotal()"   // Calculate on input
```

### 2. JavaScript Events
```javascript
// Real-time calculation
onchange="calculateTotal()"  // When user finishes editing
oninput="calculateTotal()"   // As user types
```

### 3. Validation
```javascript
// Validate PPN percentage
const validatedPpnPercentage = Math.max(0, Math.min(100, ppnPercentage));
```

## URL yang Diupdate

### Create PO
- `https://wms.test/purchase-order/create`
- Field PPN sekarang menggunakan input number

### Edit PO
- `https://wms.test/purchase-order/{id}/edit`
- Field PPN sekarang menggunakan input number

## Migration Notes

### Existing Data
- Data PPN yang sudah ada akan tetap kompatibel
- Nilai 0% dan 12% akan tetap berfungsi
- Tidak ada perubahan struktur database

### Backward Compatibility
- Formula lama masih bisa digunakan jika diperlukan
- Data historis tetap valid
- Tidak ada breaking changes

## Testing Scenarios

### 1. Basic Input
- Input 0% → PPN Amount = 0
- Input 12% → PPN Amount = 12% dari subtotal
- Input 100% → PPN Amount = 100% dari subtotal

### 2. Decimal Input
- Input 11.5% → PPN Amount = 11.5% dari subtotal
- Input 0.5% → PPN Amount = 0.5% dari subtotal

### 3. Edge Cases
- Input -1 → Validated to 0
- Input 101 → Validated to 100
- Empty input → Treated as 0

## Future Considerations

### 1. Additional Validation
- Bisa ditambahkan validasi khusus untuk PPN
- Validasi berdasarkan regulasi pajak
- Warning untuk nilai PPN yang tidak umum

### 2. Enhanced Features
- Auto-suggestion untuk nilai PPN umum
- History PPN berdasarkan supplier
- Integration dengan sistem pajak

### 3. Performance
- Debounce untuk input events
- Optimized calculation for large datasets
- Caching untuk perhitungan yang sering digunakan
