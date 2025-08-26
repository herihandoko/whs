# Purchase Order Layout Table Fix

## Overview
Memperbaiki layout kolom-kolom yang menggunakan div pada halaman print PDF Purchase Order dengan menggunakan struktur table yang lebih reliable untuk header dan info PO.

## Problem
Kolom-kolom yang menggunakan div seperti header dan info PO tampil berantakan di PDF, berbeda dengan Order List yang menggunakan table dan tampil rapi.

## Changes Made

### 1. CSS Update
**File:** `resources/views/purchase-order/print.blade.php`

#### Remove CSS Grid
Menghapus CSS grid yang tidak kompatibel dengan PDF generation:

```css
/* Before */
.order-details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    margin-bottom: 30px;
}

/* After */
.order-details {
    margin-bottom: 30px;
}
```

#### Remove Unused CSS
Menghapus CSS yang tidak diperlukan:

```css
/* Removed */
.detail-section h3 {
    color: #2c5530;
    margin-bottom: 10px;
    font-size: 14px;
}

.detail-section p {
    margin: 5px 0;
    font-size: 13px;
}
```

### 2. HTML Structure Update
**File:** `resources/views/purchase-order/print.blade.php`

#### Replace Div Structure with Table Structure
Mengganti struktur div dengan table yang konsisten dengan Order List:

```html
<!-- Before (Div Structure) -->
<div class="order-details">
    <div class="detail-section">
        <p><strong>DATE:</strong> {{ formatDate($purchaseOrder->tanggal_po) }}</p>
        <p><strong>TO:</strong> {{ $purchaseOrder->supplier_name }}</p>
        <p><strong>ATTN:</strong> {{ $purchaseOrder->supplier_contact ?? '' }}</p>
        <p><strong>PAGES:</strong> 1/1</p>
    </div>
    <div class="detail-section" style="text-align: right;">
        <p><strong>PURCHASE ORDER: {{ $purchaseOrder->nomor_po }}</strong></p>
    </div>
</div>

<!-- After (Table Structure) -->
<table class="info-table" style="margin-bottom: 30px;">
    <tr>
        <td width="15%"><strong>DATE:</strong></td>
        <td width="2%">:</td>
        <td width="33%">{{ formatDate($purchaseOrder->tanggal_po) }}</td>
        <td width="15%"></td>
        <td width="2%"></td>
        <td width="33%"></td>
    </tr>
    <tr>
        <td><strong>TO:</strong></td>
        <td>:</td>
        <td>{{ $purchaseOrder->supplier_name }}</td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td><strong>ATTN:</strong></td>
        <td>:</td>
        <td>{{ $purchaseOrder->supplier_contact ?? '' }}</td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td><strong>PAGES:</strong></td>
        <td>:</td>
        <td>1/1</td>
        <td></td>
        <td></td>
        <td style="text-align: right;"><strong>PURCHASE ORDER: {{ $purchaseOrder->nomor_po }}</strong></td>
    </tr>
</table>
```

## Features

### 1. Reliable Table Layout
- **Table Structure:** Menggunakan table untuk layout yang lebih reliable
- **Fixed Width:** Menggunakan width yang spesifik untuk setiap kolom
- **Proper Alignment:** Alignment yang tepat untuk setiap elemen

### 2. PDF Compatible
- **No CSS Grid:** Menghindari CSS grid yang bermasalah dengan PDF
- **Simple Layout:** Layout yang sederhana dan kompatibel
- **Consistent Rendering:** Rendering yang konsisten di semua browser

### 3. Cross-Document Consistency
- **Same Structure:** Struktur yang sama dengan Order List
- **Same Styling:** Styling yang konsisten
- **Same Behavior:** Behavior yang sama di semua dokumen

## Layout Structure

### Before (Broken Grid Layout)
```
DATE: 18-08-2025                    PURCHASE ORDER: 0003/PO-ADG/08/25
TO: UD. BERKAH MAKMUR
ATTN: (empty)
PAGES: 1/1
```

### After (Fixed Table Layout)
```
DATE: 18-08-2025                    PURCHASE ORDER: 0003/PO-ADG/08/25
TO: UD. BERKAH MAKMUR
ATTN: (empty)
PAGES: 1/1
```

## URL yang Diupdate

### Print PDF
- `https://wms.test/purchase-order/48/print`
- Header dan info PO sekarang menggunakan table layout yang rapi

### Reference (Order List)
- `https://wms.test/order-list/30/print`
- Layout yang rapi sebagai referensi

## Benefits

1. **Reliability:** Table layout yang lebih reliable untuk PDF generation
2. **Consistency:** Layout yang konsisten dengan Order List
3. **Compatibility:** Kompatibel dengan semua browser dan PDF generators
4. **Professional Look:** Tampilan yang lebih profesional dan rapi
5. **Better Alignment:** Alignment yang lebih baik untuk semua elemen

## Technical Notes

- Menggunakan table structure sebagai pengganti CSS grid
- Konsisten dengan struktur Order List print
- Menghapus CSS yang tidak diperlukan
- Menggunakan inline styles untuk kontrol yang lebih baik
- Clear cache setelah perubahan untuk memastikan update diterapkan
