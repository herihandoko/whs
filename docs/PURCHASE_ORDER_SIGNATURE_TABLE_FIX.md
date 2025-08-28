# Purchase Order Signature Table Fix

## Overview
Memperbaiki layout signature section pada halaman print PDF Purchase Order dengan menggunakan struktur table yang sama seperti Order List untuk konsistensi dan tampilan yang rapi.

## Problem
Signature section pada print PDF Purchase Order tampil berantakan dengan signature blocks yang tidak sejajar dalam satu baris, berbeda dengan Order List yang menggunakan table dan tampil rapi.

## Reference
Menggunakan struktur dari `https://wms.test/order-list/30/print` sebagai referensi untuk layout yang rapi.

## Changes Made

### 1. CSS Update
**File:** `resources/views/purchase-order/print.blade.php`

#### Replace Flexbox with Table CSS
Mengganti CSS flexbox dengan table CSS yang konsisten dengan Order List:

```css
/* Before (Flexbox) */
.signatures {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-top: 40px;
    width: 100%;
}

.signature-block {
    text-align: center;
    flex: 1;
    width: 33.33%;
    padding: 0 10px;
}

/* After (Table) */
.signature-table {
    width: 100%;
    margin-top: 40px;
    font-size: 10px;
}

.signature-table td {
    height: 60px;
    vertical-align: bottom;
    text-align: center;
    font-size: 10px;
}
```

### 2. HTML Structure Update
**File:** `resources/views/purchase-order/print.blade.php`

#### Replace Div Structure with Table Structure
Mengganti struktur div dengan table yang konsisten dengan Order List:

```html
<!-- Before (Div Structure) -->
<div class="signatures">
    <div class="signature-block">
        <div class="signature-label">ISSUE BY,</div>
        <div class="signature-name">({{ $purchaseOrder->creator->name ?? 'ABI' }})</div>
    </div>
    <div class="signature-block">
        <div class="signature-label">APPROVED BY,</div>
        <div class="signature-name">({{ $purchaseOrder->approver->name ?? 'ANDREAS SALIM' }})</div>
    </div>
    <div class="signature-block">
        <div class="signature-label">ACKNOWLEDGED BY,</div>
        <div class="signature-name">({{ $purchaseOrder->acknowledger->name ?? 'OEY TON HOA' }})</div>
    </div>
</div>

<!-- After (Table Structure) -->
<table class="signature-table">
    <tr>
        <td align="center" width="33%">ISSUE BY</td>
        <td align="center" width="33%">APPROVED BY</td>
        <td align="center" width="33%">ACKNOWLEDGED BY</td>
    </tr>
    <tr>
        <td style="height:80px; vertical-align: top; padding-top: 10px; text-align: center; width: 33%;">
            <div style="border-bottom: 1px solid #000; width: 33%; margin: 0 auto; height: 40px;"></div>
            <div style="font-size: 10px; margin-top: 5px;">
                ({{ $purchaseOrder->creator->name ?? 'ABI' }})
            </div>
        </td>
        <td style="height:80px; vertical-align: top; padding-top: 10px; text-align: center; width: 33%;">
            <div style="border-bottom: 1px solid #000; width: 33%; margin: 0 auto; height: 40px;"></div>
            <div style="font-size: 10px; margin-top: 5px;">
                ({{ $purchaseOrder->approver->name ?? 'ANDREAS SALIM' }})
            </div>
        </td>
        <td style="height:80px; vertical-align: top; padding-top: 10px; text-align: center; width: 33%;">
            <div style="border-bottom: 1px solid #000; width: 33%; margin: 0 auto; height: 40px;"></div>
            <div style="font-size: 10px; margin-top: 5px;">
                ({{ $purchaseOrder->acknowledger->name ?? 'OEY TON HOA' }})
            </div>
        </td>
    </tr>
</table>
```

## Features

### 1. Consistent Table Layout
- **Table Structure:** Menggunakan table untuk layout yang lebih reliable
- **Equal Width:** Setiap kolom memiliki width 33%
- **Proper Alignment:** Center alignment untuk semua elemen

### 2. Signature Line
- **Border Bottom:** Garis signature yang konsisten
- **Proper Spacing:** Spacing yang tepat antara garis dan nama
- **Professional Look:** Tampilan yang profesional

### 3. Cross-Document Consistency
- **Same Structure:** Struktur yang sama dengan Order List
- **Same Styling:** Styling yang konsisten
- **Same Behavior:** Behavior yang sama di semua dokumen

## Layout Structure

### Before (Broken Flexbox Layout)
```
ISSUE BY,
(Budi Santoso)

APPROVED BY,
(Budi Santoso)

ACKNOWLEDGED BY,
(OEY TON HOA)
```

### After (Fixed Table Layout)
```
ISSUE BY          APPROVED BY        ACKNOWLEDGED BY
________          ________           ________
(Budi Santoso)    (Budi Santoso)     (OEY TON HOA)
```

## URL yang Diupdate

### Print PDF
- `https://wms.test/purchase-order/48/print`
- Signature section sekarang menggunakan table layout yang rapi

### Reference (Order List)
- `https://wms.test/order-list/30/print`
- Layout yang rapi sebagai referensi

## Benefits

1. **Consistency:** Layout yang konsisten dengan Order List
2. **Reliability:** Table layout yang lebih reliable untuk print
3. **Professional Look:** Tampilan yang lebih profesional
4. **Better Alignment:** Alignment yang lebih baik
5. **Cross-browser Compatible:** Kompatibel dengan semua browser

## Technical Notes

- Menggunakan table structure sebagai pengganti flexbox
- Konsisten dengan struktur Order List print
- Menambahkan border-bottom untuk garis signature
- Menggunakan inline styles untuk kontrol yang lebih baik
- Clear cache setelah perubahan untuk memastikan update diterapkan
