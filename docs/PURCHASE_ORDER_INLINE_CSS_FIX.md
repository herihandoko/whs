# Purchase Order Inline CSS Fix

## Overview
Memperbaiki layout kolom-kolom yang menggunakan div pada halaman print PDF Purchase Order dengan menggunakan inline CSS yang lebih reliable untuk PDF generation, sesuai dengan contoh lampiran yang rapi.

## Problem
Kolom-kolom yang menggunakan div dengan CSS eksternal tidak support di print PDF, menyebabkan layout berantakan. Perlu menggunakan inline CSS untuk kompatibilitas yang lebih baik.

## Changes Made

### 1. Header Section
**File:** `resources/views/purchase-order/print.blade.php`

#### Replace Div Structure with Table Structure
Mengganti struktur div dengan table yang menggunakan inline CSS:

```html
<!-- Before (Div Structure) -->
<div class="header">
    <div class="logo">
        <img src="{{ public_path('app-assets/images/logo/logo-runa.png') }}" alt="Runa Logo" height="72">
    </div>
    <div class="company-info">
        <div class="company-name">PT. RUNA PERSADA</div>
        <div class="company-subtitle">MINING AND ENGINEERING CONTRACTOR</div>
        <div class="company-details">
            <strong>OFFICE:</strong> JOJO CENTER<br>
            JL. PLUIT KARANG KARYA I BLOK A KAV. C6 LT. 3A - JAKARTA UTARA 14450<br>
            <strong>PHONE:</strong> 021 - 666 07 660 / <strong>FAX:</strong> 021 - 666 07 663
        </div>
    </div>
</div>

<!-- After (Table Structure with Inline CSS) -->
<table style="width: 100%; margin-bottom: 20px; border-collapse: collapse;">
    <tr>
        <td style="width: 15%; vertical-align: top; padding-right: 20px;">
            <img src="{{ public_path('app-assets/images/logo/logo-runa.png') }}" alt="Runa Logo" style="height: 72px;">
        </td>
        <td style="width: 85%; vertical-align: top;">
            <div style="font-size: 24px; font-weight: bold; color: #2c5530; margin-bottom: 5px;">PT. RUNA PERSADA</div>
            <div style="font-size: 14px; color: #666; margin-bottom: 10px;">MINING AND ENGINEERING CONTRACTOR</div>
            <div style="font-size: 12px; line-height: 1.4;">
                <strong>OFFICE:</strong> JOJO CENTER<br>
                JL. PLUIT KARANG KARYA I BLOK A KAV. C6 LT. 3A - JAKARTA UTARA 14450<br>
                <strong>PHONE:</strong> 021 - 666 07 660 / <strong>FAX:</strong> 021 - 666 07 663
            </div>
        </td>
    </tr>
</table>

<!-- Separator Line -->
<div style="border-bottom: 2px solid #2c5530; margin-bottom: 20px;"></div>
```

### 2. Order Details Section
**File:** `resources/views/purchase-order/print.blade.php`

#### Update Table Structure with Inline CSS
Menggunakan inline CSS untuk order details:

```html
<!-- Order Details -->
<table style="width: 100%; margin-bottom: 30px; border-collapse: collapse;">
    <tr>
        <td style="width: 20%; padding: 5px 0; font-size: 13px;"><strong>DATE:</strong></td>
        <td style="width: 2%; padding: 5px 0; font-size: 13px;">:</td>
        <td style="width: 28%; padding: 5px 0; font-size: 13px;">{{ formatDate($purchaseOrder->tanggal_po) }}</td>
        <td style="width: 20%; padding: 5px 0; font-size: 13px;"></td>
        <td style="width: 2%; padding: 5px 0; font-size: 13px;"></td>
        <td style="width: 28%; padding: 5px 0; font-size: 13px; text-align: right;"><strong>PURCHASE ORDER: {{ $purchaseOrder->nomor_po }}</strong></td>
    </tr>
    <tr>
        <td style="padding: 5px 0; font-size: 13px;"><strong>TO:</strong></td>
        <td style="padding: 5px 0; font-size: 13px;">:</td>
        <td style="padding: 5px 0; font-size: 13px;">{{ $purchaseOrder->supplier_name }}</td>
        <td style="padding: 5px 0; font-size: 13px;"></td>
        <td style="padding: 5px 0; font-size: 13px;"></td>
        <td style="padding: 5px 0; font-size: 13px;"></td>
    </tr>
    <tr>
        <td style="padding: 5px 0; font-size: 13px;"><strong>ATTN:</strong></td>
        <td style="padding: 5px 0; font-size: 13px;">:</td>
        <td style="padding: 5px 0; font-size: 13px;">{{ $purchaseOrder->supplier_contact ?? '' }}</td>
        <td style="padding: 5px 0; font-size: 13px;"></td>
        <td style="padding: 5px 0; font-size: 13px;"></td>
        <td style="padding: 5px 0; font-size: 13px;"></td>
    </tr>
    <tr>
        <td style="padding: 5px 0; font-size: 13px;"><strong>PAGES:</strong></td>
        <td style="padding: 5px 0; font-size: 13px;">:</td>
        <td style="padding: 5px 0; font-size: 13px;">1/1</td>
        <td style="padding: 5px 0; font-size: 13px;"></td>
        <td style="padding: 5px 0; font-size: 13px;"></td>
        <td style="padding: 5px 0; font-size: 13px;"></td>
    </tr>
</table>
```

### 3. Items Table
**File:** `resources/views/purchase-order/print.blade.php`

#### Update Items Table with Inline CSS
Menggunakan inline CSS untuk items table:

```html
<!-- Items Table -->
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
    <thead>
        <tr style="background-color: #90EE90;">
            <th style="width: 5%; padding: 10px; text-align: left; font-size: 12px; font-weight: bold; border: 1px solid #ccc;">NO</th>
            <th style="width: 8%; padding: 10px; text-align: left; font-size: 12px; font-weight: bold; border: 1px solid #ccc;">QTY</th>
            <th style="width: 8%; padding: 10px; text-align: left; font-size: 12px; font-weight: bold; border: 1px solid #ccc;">SAT</th>
            <th style="width: 50%; padding: 10px; text-align: left; font-size: 12px; font-weight: bold; border: 1px solid #ccc;">PRODUCT / SPECIFICATION</th>
            <th style="width: 15%; padding: 10px; text-align: left; font-size: 12px; font-weight: bold; border: 1px solid #ccc;">UNIT PRICE</th>
            <th style="width: 15%; padding: 10px; text-align: left; font-size: 12px; font-weight: bold; border: 1px solid #ccc;">TOTAL</th>
        </tr>
    </thead>
    <tbody>
        @if($purchaseOrder->jenisBarang)
        <tr style="background-color: #f0f0f0; font-weight: bold;">
            <td colspan="6" style="padding: 10px; text-align: left; font-size: 12px; border: 1px solid #ccc;"><strong>{{ strtoupper($purchaseOrder->jenisBarang->nama_jenis) }}</strong></td>
        </tr>
        @endif
        
        @foreach($purchaseOrder->details as $index => $detail)
        <tr>
            <td style="padding: 10px; border: 1px solid #ccc; font-size: 12px;">{{ $index + 1 }}</td>
            <td style="padding: 10px; border: 1px solid #ccc; font-size: 12px;">{{ number_format($detail->qty_ordered) }}</td>
            <td style="padding: 10px; border: 1px solid #ccc; font-size: 12px;">{{ $detail->nama_satuan }}</td>
            <td style="padding: 10px; border: 1px solid #ccc; font-size: 12px;">
                <strong>{{ $detail->sparepart->nomor_part ?? '-' }}</strong><br>
                {{ $detail->sparepart->nama_part ?? '-' }}
            </td>
            <td style="padding: 10px; border: 1px solid #ccc; font-size: 12px; text-align: right;">{{ formatCurrency($detail->unit_price) }}</td>
            <td style="padding: 10px; border: 1px solid #ccc; font-size: 12px; text-align: right;">{{ formatCurrency($detail->total_price) }}</td>
        </tr>
        @endforeach
        
        <!-- Empty rows for additional items -->
        @for($i = count($purchaseOrder->details); $i < 6; $i++)
        <tr>
            <td style="padding: 10px; border: 1px solid #ccc; font-size: 12px;">&nbsp;</td>
            <td style="padding: 10px; border: 1px solid #ccc; font-size: 12px;">&nbsp;</td>
            <td style="padding: 10px; border: 1px solid #ccc; font-size: 12px;">&nbsp;</td>
            <td style="padding: 10px; border: 1px solid #ccc; font-size: 12px;">&nbsp;</td>
            <td style="padding: 10px; border: 1px solid #ccc; font-size: 12px;">&nbsp;</td>
            <td style="padding: 10px; border: 1px solid #ccc; font-size: 12px;">&nbsp;</td>
        </tr>
        @endfor
        
        <tr>
            <td colspan="4" style="padding: 10px; border: 1px solid #ccc; font-size: 12px;"></td>
            <td style="padding: 10px; border: 1px solid #ccc; font-size: 12px; font-weight: bold; text-align: right;"><strong>TOTAL</strong></td>
            <td style="padding: 10px; border: 1px solid #ccc; font-size: 12px; font-weight: bold; text-align: right;"><strong>{{ formatCurrency($purchaseOrder->calculated_subtotal ?? $purchaseOrder->total_amount) }}</strong></td>
        </tr>
        @if($purchaseOrder->ppn_percentage > 0)
        <tr>
            <td colspan="4" style="padding: 10px; border: 1px solid #ccc; font-size: 12px;"></td>
            <td style="padding: 10px; border: 1px solid #ccc; font-size: 12px; font-weight: bold; text-align: right;"><strong>PPN {{ $purchaseOrder->ppn_percentage }}%</strong></td>
            <td style="padding: 10px; border: 1px solid #ccc; font-size: 12px; font-weight: bold; text-align: right;"><strong>{{ formatCurrency($purchaseOrder->calculated_ppn_amount ?? 0) }}</strong></td>
        </tr>
        @endif
        <tr style="font-weight: bold; border-top: 2px solid #333; background-color: #f0f0f0;">
            <td colspan="4" style="padding: 10px; border: 1px solid #ccc; font-size: 12px;"></td>
            <td style="padding: 10px; border: 1px solid #ccc; font-size: 12px; font-weight: bold; text-align: right;"><strong>GRAND TOTAL</strong></td>
            <td style="padding: 10px; border: 1px solid #ccc; font-size: 12px; font-weight: bold; text-align: right;"><strong>{{ formatCurrency($purchaseOrder->calculated_grand_total ?? $purchaseOrder->total_amount) }}</strong></td>
        </tr>
    </tbody>
</table>
```

### 4. Invoice Section
**File:** `resources/views/purchase-order/print.blade.php`

#### Update Invoice Section with Inline CSS
Menggunakan inline CSS untuk invoice section:

```html
<!-- Invoice Section -->
<div style="background-color: #f9f9f9; padding: 15px; margin-bottom: 20px; border: 1px solid #ddd;">
    <h4 style="margin: 0 0 10px 0; font-size: 12px; color: #333;">INVOICE & FAKTUR PAJAK DIBUKA ATAS NAMA:</h4>
    <div style="font-size: 11px; line-height: 1.4;">
        <strong>PT. RUNA PERSADA</strong><br>
        JL. PLUIT KARANG KARYA I BLOCK A KAV. C6<br>
        PENJARINGAN JAKARTA UTARA DKI JAKARTA 14450<br>
        <strong>NPWP:</strong> 01.957.957.2-091.000
    </div>
</div>
```

### 5. Payment Terms
**File:** `resources/views/purchase-order/print.blade.php`

#### Update Payment Terms with Inline CSS
Menggunakan inline CSS untuk payment terms:

```html
<!-- Payment Terms -->
<div style="margin-bottom: 30px;">
    <p style="margin: 5px 0; font-size: 12px;"><strong>- PEMBAYARAN:</strong> {{ $purchaseOrder->payment_terms ?? 'N60' }}</p>
    <p style="margin: 5px 0; font-size: 12px;"><strong>- MOHON CANTUMKAN NO. REFERENSI PO DI INVOICE</strong></p>
    @if($purchaseOrder->remarks)
    <p style="margin: 5px 0; font-size: 12px;"><strong>- NOTE:</strong> {{ $purchaseOrder->remarks }}</p>
    @else
    <p style="margin: 5px 0; font-size: 12px;"><strong>- NOTE:</strong></p>
    @endif
</div>
```

### 6. Signature Table
**File:** `resources/views/purchase-order/print.blade.php`

#### Update Signature Table with Inline CSS
Menggunakan inline CSS untuk signature table:

```html
<!-- Signatures -->
<table style="width: 100%; margin-top: 40px; font-size: 10px; border-collapse: collapse;">
    <tr>
        <td style="text-align: center; width: 33%; font-size: 10px; padding-bottom: 10px;">ISSUE BY</td>
        <td style="text-align: center; width: 33%; font-size: 10px; padding-bottom: 10px;">APPROVED BY</td>
        <td style="text-align: center; width: 33%; font-size: 10px; padding-bottom: 10px;">ACKNOWLEDGED BY</td>
    </tr>
    <tr>
        <td style="height: 80px; vertical-align: top; padding-top: 10px; text-align: center; width: 33%;">
            <div style="border-bottom: 1px solid #000; width: 33%; margin: 0 auto; height: 40px;"></div>
            <div style="font-size: 10px; margin-top: 5px;">
                ({{ $purchaseOrder->creator->name ?? 'ABI' }})
            </div>
        </td>
        <td style="height: 80px; vertical-align: top; padding-top: 10px; text-align: center; width: 33%;">
            <div style="border-bottom: 1px solid #000; width: 33%; margin: 0 auto; height: 40px;"></div>
            <div style="font-size: 10px; margin-top: 5px;">
                ({{ $purchaseOrder->approver->name ?? 'ANDREAS SALIM' }})
            </div>
        </td>
        <td style="height: 80px; vertical-align: top; padding-top: 10px; text-align: center; width: 33%;">
            <div style="border-bottom: 1px solid #000; width: 33%; margin: 0 auto; height: 40px;"></div>
            <div style="font-size: 10px; margin-top: 5px;">
                ({{ $purchaseOrder->acknowledger->name ?? 'OEY TON HOA' }})
            </div>
        </td>
    </tr>
</table>
```

### 7. OL Number
**File:** `resources/views/purchase-order/print.blade.php`

#### Update OL Number with Inline CSS
Menggunakan inline CSS untuk OL number:

```html
<!-- OL Number -->
@if($purchaseOrder->orderList)
<div style="text-align: right; font-size: 12px; margin-top: 20px; color: #666;">
    OL: {{ $purchaseOrder->orderList->nomor_ol ?? '' }}
</div>
@endif
```

## Features

### 1. PDF Compatible Layout
- **Inline CSS:** Semua styling menggunakan inline CSS untuk kompatibilitas PDF
- **Table Structure:** Menggunakan table untuk layout yang lebih reliable
- **No External CSS:** Tidak bergantung pada CSS eksternal yang mungkin tidak support

### 2. Professional Appearance
- **Consistent Styling:** Styling yang konsisten di semua bagian
- **Proper Alignment:** Alignment yang tepat untuk setiap elemen
- **Clean Layout:** Layout yang bersih dan profesional

### 3. Cross-Browser Compatibility
- **Universal Support:** Mendukung semua browser dan PDF generators
- **Reliable Rendering:** Rendering yang konsisten di semua platform
- **No Dependencies:** Tidak bergantung pada CSS framework eksternal

## Layout Structure

### Before (Broken CSS Layout)
```
Header: Logo dan company info berantakan
Order Details: Grid layout yang tidak support
Items Table: Border dan padding tidak konsisten
Signature: Layout yang tidak rapi
```

### After (Fixed Inline CSS Layout)
```
Header: Logo dan company info rapi dengan table
Order Details: Table layout yang konsisten
Items Table: Border dan padding yang seragam
Signature: Layout yang rapi dan sejajar
```

## URL yang Diupdate

### Print PDF
- `https://wms.test/purchase-order/48/print`
- Semua elemen sekarang menggunakan inline CSS yang rapi

### Reference (Lampiran)
- Layout sesuai dengan contoh lampiran yang diberikan
- Struktur yang konsisten dan profesional

## Benefits

1. **PDF Compatibility:** Inline CSS yang kompatibel dengan semua PDF generators
2. **Reliable Rendering:** Rendering yang konsisten di semua browser
3. **Professional Look:** Tampilan yang profesional dan rapi
4. **No Dependencies:** Tidak bergantung pada CSS eksternal
5. **Consistent Layout:** Layout yang konsisten di semua bagian dokumen

## Technical Notes

- Menggunakan inline CSS untuk semua styling
- Menggunakan table structure untuk layout yang reliable
- Menghapus dependency pada CSS eksternal
- Konsisten dengan contoh lampiran yang diberikan
- Clear cache setelah perubahan untuk memastikan update diterapkan
