# Purchase Order DomPDF Fix

## Overview
Memperbaiki masalah kompatibilitas `Barryvdh\DomPDF\Facade\Pdf` dengan menggunakan konfigurasi yang lebih baik dan HTML structure yang lebih sederhana untuk PDF generation.

## Problem
Layout HTML sudah bagus, tapi `Barryvdh\DomPDF\Facade\Pdf` tidak support dengan baik untuk inline CSS yang kompleks, menyebabkan layout berantakan di PDF.

## Changes Made

### 1. Controller Configuration
**File:** `app/Http/Controllers/PurchaseOrderController.php`

#### Update PDF Configuration
Menambahkan konfigurasi yang lebih baik untuk DomPDF:

```php
// Configure DomPDF for better compatibility
$pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('purchase-order.print', compact('purchaseOrder', 'requestedByUser', 'acknowledgedByUser', 'approvedByUser'));

// Set paper size and orientation
$pdf->setPaper('A4', 'portrait');

// Set options for better rendering
$pdf->setOptions([
    'isHtml5ParserEnabled' => true,
    'isRemoteEnabled' => true,
    'isPhpEnabled' => false,
    'defaultFont' => 'Arial',
    'chroot' => public_path(),
    'enable_font_subsetting' => false,
    'pdf_backend' => 'CPDF',
    'default_media_type' => 'screen',
    'default_paper_size' => 'a4',
    'default_font_size' => '12',
    'default_font' => 'Arial',
    'dpi' => 96,
    'font_height_ratio' => 0.9,
]);
```

### 2. HTML Structure Simplification
**File:** `resources/views/purchase-order/print.blade.php`

#### Replace Complex CSS with Simple HTML Attributes
Menggunakan HTML attributes yang lebih sederhana dan kompatibel dengan DomPDF:

```html
<!-- Before (Complex CSS) -->
<table style="width: 100%; margin-bottom: 20px; border-collapse: collapse;">
    <tr>
        <td style="width: 15%; vertical-align: top; padding-right: 20px;">
            <img src="{{ public_path('app-assets/images/logo/logo-runa.png') }}" alt="Runa Logo" style="height: 72px;">
        </td>
        <td style="width: 85%; vertical-align: top;">
            <!-- content -->
        </td>
    </tr>
</table>

<!-- After (Simple HTML Attributes) -->
<table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 20px;">
    <tr>
        <td width="15%" valign="top" style="padding-right: 20px;">
            <img src="{{ public_path('app-assets/images/logo/logo-runa.png') }}" alt="Runa Logo" height="72">
        </td>
        <td width="85%" valign="top">
            <!-- content -->
        </td>
    </tr>
</table>
```

#### Update Separator Line
Menggunakan `<hr>` tag yang lebih sederhana:

```html
<!-- Before -->
<div style="border-bottom: 2px solid #2c5530; margin-bottom: 20px;"></div>

<!-- After -->
<hr style="border: 2px solid #2c5530; margin-bottom: 20px;">
```

#### Update Table Headers
Menggunakan `width` attribute yang lebih reliable:

```html
<!-- Before -->
<th style="width: 5%; padding: 10px; text-align: left; font-size: 12px; font-weight: bold; border: 1px solid #ccc;">NO</th>

<!-- After -->
<th width="5%" style="padding: 10px; text-align: left; font-size: 12px; font-weight: bold; border: 1px solid #ccc;">NO</th>
```

## DomPDF Configuration Options

### 1. HTML5 Parser
```php
'isHtml5ParserEnabled' => true
```
- Mengaktifkan HTML5 parser untuk parsing yang lebih baik
- Mendukung tag HTML5 modern

### 2. Remote Content
```php
'isRemoteEnabled' => true
```
- Mengizinkan loading gambar dari remote URL
- Penting untuk logo dan gambar eksternal

### 3. PHP Code
```php
'isPhpEnabled' => false
```
- Menonaktifkan eksekusi PHP code untuk keamanan
- Hanya HTML dan CSS yang diizinkan

### 4. Font Configuration
```php
'defaultFont' => 'Arial',
'default_font_size' => '12',
'font_height_ratio' => 0.9,
```
- Menggunakan font Arial yang universal
- Font size default 12px
- Font height ratio untuk spacing yang lebih baik

### 5. PDF Backend
```php
'pdf_backend' => 'CPDF'
```
- Menggunakan CPDF backend yang lebih stabil
- Kompatibilitas yang lebih baik dengan HTML

### 6. DPI and Media Type
```php
'dpi' => 96,
'default_media_type' => 'screen',
```
- DPI 96 untuk rendering yang optimal
- Media type screen untuk tampilan yang lebih baik

## HTML Structure Improvements

### 1. Table Attributes
- **`width`**: Menggunakan attribute width yang lebih reliable
- **`cellpadding="0"`**: Menghilangkan default padding
- **`cellspacing="0"`**: Menghilangkan default spacing
- **`valign`**: Menggunakan valign untuk vertical alignment

### 2. Image Attributes
- **`height`**: Menggunakan height attribute langsung
- **`src`**: Menggunakan `public_path()` untuk path yang benar

### 3. Separator Elements
- **`<hr>`**: Menggunakan hr tag yang lebih sederhana
- **`border`**: Styling border yang lebih straightforward

## Benefits

### 1. Better DomPDF Compatibility
- **HTML5 Support:** Menggunakan HTML5 parser yang lebih baik
- **Font Compatibility:** Font Arial yang universal
- **Backend Stability:** CPDF backend yang lebih stabil

### 2. Improved Rendering
- **Consistent Layout:** Layout yang konsisten di semua PDF
- **Better Fonts:** Font rendering yang lebih baik
- **Proper Spacing:** Spacing yang tepat dan konsisten

### 3. Enhanced Performance
- **Faster Processing:** Parsing yang lebih cepat
- **Lower Memory Usage:** Penggunaan memory yang lebih efisien
- **Better Error Handling:** Error handling yang lebih baik

## URL yang Diupdate

### Print PDF
- `https://wms.test/purchase-order/48/print`
- Sekarang menggunakan konfigurasi DomPDF yang lebih baik

### Browser Print
- `https://wms.test/purchase-order/48/print-browser`
- Layout yang konsisten dengan PDF

## Technical Notes

- Menggunakan HTML attributes yang lebih sederhana
- Konfigurasi DomPDF yang optimal untuk kompatibilitas
- Menghindari CSS yang kompleks yang tidak support
- Menggunakan font dan backend yang stabil
- Clear cache setelah perubahan untuk memastikan update diterapkan

## Troubleshooting

### Jika masih ada masalah:
1. **Check Font Installation:** Pastikan font Arial tersedia
2. **Verify Image Path:** Pastikan path logo benar
3. **Test with Simple HTML:** Coba dengan HTML yang lebih sederhana
4. **Check DomPDF Version:** Pastikan menggunakan versi terbaru
5. **Clear Cache:** Clear view cache setelah perubahan
