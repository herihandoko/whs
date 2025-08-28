# Inquiry Print Weight + Satuan Improvement

## Overview
Menambahkan satuan pada kolom Weight di semua halaman print Inquiry, sehingga weight ditampilkan dalam format "5 Kg" atau "2,5 PCS" untuk memberikan informasi yang lebih lengkap.

## Changes Made

### 1. Print.blade.php
**File:** `resources/views/inquiry/print.blade.php`

Update kolom Weight untuk menampilkan weight + satuan:
```php
<td>
    @if(isset($supplierFeedback) && $supplierFeedback->count() > 0)
        @php
            $feedbackForDetail = collect();
            foreach($supplierFeedback as $supplierId => $details) {
                if(isset($details[$detail->id])) {
                    $feedbackForDetail = $feedbackForDetail->merge($details[$detail->id]);
                }
            }
        @endphp
        @if($feedbackForDetail->count() > 0)
            @foreach($feedbackForDetail as $fb)
                @if($fb->weight)
                    {{ number_format($fb->weight, 2, ',', '.') }}{{ $fb->satuan ? ' ' . $fb->satuan : '' }}{{ !$loop->last ? ', ' : '' }}
                @endif
            @endforeach
        @else
            -
        @endif
    @else
        -
    @endif
</td>
```

### 2. Print-browser.blade.php
**File:** `resources/views/inquiry/print-browser.blade.php`

Update dua tabel untuk menampilkan weight + satuan:

#### Tabel untuk Supplier
```php
<td>
    @if(isset($supplierFeedback[$supplier->id][$detail->id]))
        @foreach($supplierFeedback[$supplier->id][$detail->id] as $fb)
            @if($fb->weight)
                {{ number_format($fb->weight, 2, ',', '.') }}{{ $fb->satuan ? ' ' . $fb->satuan : '' }}{{ !$loop->last ? ', ' : '' }}
            @endif
        @endforeach
    @else
        -
    @endif
</td>
```

#### Tabel untuk Inquiry tanpa Supplier
```php
<td>
    @if(isset($supplierFeedback) && $supplierFeedback->count() > 0)
        @php
            $feedbackForDetail = collect();
            foreach($supplierFeedback as $supplierId => $details) {
                if(isset($details[$detail->id])) {
                    $feedbackForDetail = $feedbackForDetail->merge($details[$detail->id]);
                }
            }
        @endphp
        @if($feedbackForDetail->count() > 0)
            @foreach($feedbackForDetail as $fb)
                @if($fb->weight)
                    {{ number_format($fb->weight, 2, ',', '.') }}{{ $fb->satuan ? ' ' . $fb->satuan : '' }}{{ !$loop->last ? ', ' : '' }}
                @endif
            @endforeach
        @else
            -
        @endif
    @else
        -
    @endif
</td>
```

### 3. Print-feedback.blade.php
**File:** `resources/views/inquiry/print-feedback.blade.php`

Update kolom Weight untuk menampilkan weight + satuan:
```php
<td>
    @if($fb && $fb->weight)
        {{ number_format($fb->weight, 2, ',', '.') }}{{ $fb->satuan ? ' ' . $fb->satuan : '' }}
    @else
        -
    @endif
</td>
```

### 4. Print-multi-supplier.blade.php
**File:** `resources/views/inquiry/print-multi-supplier.blade.php`

Update kolom Weight untuk menampilkan weight + satuan:
```php
<td>
    @if(isset($supplierFeedback[$supplier->id][$detail->id]))
        @foreach($supplierFeedback[$supplier->id][$detail->id] as $fb)
            @if($fb->weight)
                {{ number_format($fb->weight, 2, ',', '.') }}{{ $fb->satuan ? ' ' . $fb->satuan : '' }}{{ !$loop->last ? ', ' : '' }}
            @endif
        @endforeach
    @else
        -
    @endif
</td>
```

## Features

### 1. Weight + Satuan Format
- **Format:** `{{ number_format($fb->weight, 2, ',', '.') }}{{ $fb->satuan ? ' ' . $fb->satuan : '' }}`
- **Contoh:** "5,00 Kg", "2,50 PCS", "1,25 L"
- **Multiple Values:** Jika ada multiple feedback, dipisahkan dengan koma

### 2. Consistent Display
- **All Print Pages:** Konsisten di semua halaman print
- **Number Formatting:** Menggunakan format Indonesia (koma untuk desimal, titik untuk ribuan)
- **Fallback:** Menampilkan "-" jika tidak ada data

### 3. Multi-Brand Support
- **Multiple Feedback:** Mendukung multiple brand feedback per item
- **Comma Separation:** Multiple values dipisahkan dengan koma dan spasi
- **Conditional Display:** Hanya menampilkan jika ada data weight

## URL yang Diupdate

### 1. Print PDF
- `https://wms.test/inquiry/5/print?suppliers=9`
- Format weight: "5,00 Kg" atau "2,50 PCS"

### 2. Print Browser
- `https://wms.test/inquiry/5/print-browser?suppliers=9`
- Format weight: "5,00 Kg" atau "2,50 PCS"

### 3. Print Feedback
- `https://wms.test/inquiry/5/print-feedback?suppliers=9`
- Format weight: "5,00 Kg" atau "2,50 PCS"

## Examples

### Before (Weight only)
```
WEIGHT
5.00
2.50
1.25
```

### After (Weight + Satuan)
```
WEIGHT
5,00 Kg
2,50 PCS
1,25 L
```

## Benefits

1. **Complete Information:** Weight dan satuan ditampilkan bersama
2. **Better Readability:** Format yang lebih mudah dibaca
3. **Consistent Format:** Konsisten di semua halaman print
4. **User Friendly:** Informasi yang lebih lengkap untuk supplier dan buyer

## Technical Notes

- Menggunakan `number_format()` untuk formatting angka
- Format Indonesia: koma untuk desimal, titik untuk ribuan
- Conditional display dengan `$fb->satuan ? ' ' . $fb->satuan : ''`
- Support untuk multiple feedback per item
- Fallback ke "-" jika tidak ada data
