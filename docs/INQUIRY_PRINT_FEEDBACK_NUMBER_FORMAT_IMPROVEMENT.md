# Inquiry Print Feedback Number Format Improvement

## Overview
Menambahkan number formatting pada kolom Price dan Stock di halaman print-feedback Inquiry untuk memberikan tampilan yang lebih rapi dan mudah dibaca.

## Changes Made

### 1. Print-feedback.blade.php Update
**File:** `resources/views/inquiry/print-feedback.blade.php`

#### Price Column Update
Menambahkan number format dengan prefix "Rp" untuk kolom Price:

```php
<!-- Before -->
<td>{{ $fb->price ?? '' }}</td>

<!-- After -->
<td>
    @if($fb && $fb->price)
        Rp {{ number_format($fb->price, 0, ',', '.') }}
    @else
        -
    @endif
</td>
```

#### Stock Column Update
Menambahkan number format untuk kolom Stock:

```php
<!-- Before -->
<td>{{ $fb->stock ?? '' }}</td>

<!-- After -->
<td>
    @if($fb && $fb->stock)
        {{ number_format($fb->stock, 0, ',', '.') }}
    @else
        -
    @endif
</td>
```

## Features

### 1. Price Formatting
- **Prefix:** Menambahkan "Rp" di depan harga
- **Number Format:** Menggunakan format Indonesia (koma untuk ribuan, titik untuk desimal)
- **Example:** "Rp 1.500.000" atau "Rp 50.000"
- **Fallback:** Menampilkan "-" jika tidak ada data

### 2. Stock Formatting
- **Number Format:** Menggunakan format Indonesia (koma untuk ribuan)
- **Example:** "1.500" atau "50"
- **Fallback:** Menampilkan "-" jika tidak ada data

### 3. Consistent Display
- **Conditional Display:** Hanya menampilkan jika ada data
- **Format Consistency:** Konsisten dengan format di halaman print lainnya
- **User Friendly:** Lebih mudah dibaca dan dipahami

## URL yang Diupdate

### Print Feedback
- `https://wms.test/inquiry/6/print-feedback?suppliers=9`
- Format price: "Rp 1.500.000"
- Format stock: "1.500"

## Examples

### Before (No Formatting)
```
PRICE          STOCK
1500000        1500
50000          50
1000000        1000
```

### After (With Number Format)
```
PRICE              STOCK
Rp 1.500.000       1.500
Rp 50.000          50
Rp 1.000.000       1.000
```

## Benefits

1. **Better Readability:** Angka lebih mudah dibaca dengan pemisah ribuan
2. **Currency Display:** Price ditampilkan dengan format mata uang yang jelas
3. **Consistent Format:** Konsisten dengan format di halaman print lainnya
4. **Professional Look:** Tampilan yang lebih profesional dan rapi
5. **User Friendly:** Lebih mudah dipahami oleh supplier dan buyer

## Technical Notes

- Menggunakan `number_format()` untuk formatting angka
- Format Indonesia: koma untuk ribuan, titik untuk desimal
- Conditional display dengan `@if($fb && $fb->price)` dan `@if($fb && $fb->stock)`
- Fallback ke "-" jika tidak ada data
- Konsisten dengan format di file print lainnya
