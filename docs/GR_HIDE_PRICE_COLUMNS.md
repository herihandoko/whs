# Goods Receipt - Hide Price Columns

## Overview
Menyembunyikan kolom "Unit Price" dan "Total Price" di halaman create/edit Goods Receipt (GR) untuk semua user, bukan hanya user dengan role 'site'.

## Problem
Sebelumnya kolom harga hanya disembunyikan untuk user dengan role 'site', padahal seharusnya kolom harga disembunyikan untuk semua user di halaman GR karena fokus utama adalah pada penerimaan barang, bukan pada informasi harga.

## Changes Made

### 1. Goods Receipt Create Page
**File:** `resources/views/goods-receipt/create.blade.php`

#### Hide Price Columns in PO Details Table
```javascript
// Before
<th>Unit Price</th>
<th>Total Price</th>

// After
<!-- HIDDEN: Unit Price and Total Price columns -->
```

#### Hide Price Data in PO Details Rows
```javascript
// Before
<td>${formatNumber(detail.unit_price)}</td>
<td>${formatNumber(detail.total_price)}</td>

// After
<!-- HIDDEN: Unit Price and Total Price data -->
```

#### Hide Price Columns in DO Details Table
```javascript
// Before
${!isSiteRole ? '<th>Unit Price</th><th>Total Price</th>' : ''}

// After
<!-- HIDDEN: Unit Price and Total Price columns -->
```

#### Hide Price Data in DO Details Rows
```javascript
// Before
${!isSiteRole ? `<td>${formatNumber(detail.unit_price || 0)}</td>
<td>${formatNumber(detail.total_price || 0)}</td>` : ''}

// After
<!-- HIDDEN: Unit Price and Total Price data -->
```

#### Hide Price Columns in Form Penerimaan Barang
```javascript
// Before
${!isSiteRole ? '<th width="7%">Unit Price</th><th width="10%">Total Price</th>' : ''}

// After
<!-- HIDDEN: Unit Price and Total Price columns -->
```

#### Hide Price Data in Form Penerimaan Barang Rows
```javascript
// Before
${!isSiteRole ? `<td class="text-end">${formatNumber(item.unit_price)}</td>
<td class="text-end item-total-price" data-item-index="${index}">${formatNumber(defaultQtyReceived * item.unit_price)}</td>` : ''}

// After
<!-- HIDDEN: Unit Price and Total Price data -->
```

#### Hide Total Amount Display
```javascript
// Before
<td colspan="${isSiteRole ? '7' : '7'}" class="text-end"><strong>Total Amount:</strong></td>
${!isSiteRole ? `<td colspan="2" class="text-end"><strong id="gr-total-amount">${formatNumber(calculateGRTotal())}</strong></td>` : ''}

// After
<td colspan="7" class="text-end"><strong>Total Amount:</strong></td>
<!-- HIDDEN: Total Amount display -->
```

### 2. Goods Receipt Edit Page
**File:** `resources/views/goods-receipt/edit.blade.php`

### 3. Goods Receipt Show Page (Detail)
**File:** `resources/views/goods-receipt/show.blade.php`

#### Hide Price Columns in Detail Items Table
```php
// Before
@if(!auth()->user()->roles->where('name', 'site')->count())
    <th width="7%">Unit Price</th>
    <th width="10%">Total Price</th>
@endif

// After
<!-- HIDDEN: Unit Price and Total Price columns -->
```

#### Hide Price Data in Detail Items Rows
```php
// Before
@if(!auth()->user()->roles->where('name', 'site')->count())
    <td class="text-end">{{ number_format($detail->unit_price, 0) }}</td>
    <td class="text-end">{{ number_format($detail->total_price, 0) }}</td>
@endif

// After
<!-- HIDDEN: Unit Price and Total Price data -->
```

#### Hide Total Amount Display
```php
// Before
<td colspan="{{ auth()->user()->roles->where('name', 'site')->count() ? '7' : '7' }}" class="text-end"><strong>Total Amount:</strong></td>
@if(!auth()->user()->roles->where('name', 'site')->count())
    <td colspan="2" class="text-end"><strong>{{ number_format($goodsReceipt->total_amount, 0) }}</strong></td>
@endif

// After
<td colspan="7" class="text-end"><strong>Total Amount:</strong></td>
<!-- HIDDEN: Total Amount display -->
```

#### Hide Price Columns in DO Details Table
```php
// Before
@if(!auth()->user()->roles->where('name', 'site')->count())
    <th>Unit Price</th>
    <th>Total Price</th>
@endif

// After
<!-- HIDDEN: Unit Price and Total Price columns -->
```

#### Hide Price Data in DO Details Rows
```php
// Before
@if(!auth()->user()->roles->where('name', 'site')->count())
    <td>{{ number_format($detail->unit_price, 0) }}</td>
    <td>{{ number_format($detail->total_price, 0) }}</td>
@endif

// After
<!-- HIDDEN: Unit Price and Total Price columns -->
```

#### Hide Price Columns in PO Details Table
```php
// Before
<th>Unit Price</th>
<th>Total Price</th>

// After
<!-- HIDDEN: Unit Price and Total Price columns -->
```

#### Hide Price Data in PO Details Rows
```php
// Before
@if(!auth()->user()->roles->where('name', 'site')->count())
    <td>{{ number_format($detail->unit_price, 0) }}</td>
    <td>{{ number_format($detail->total_price, 0) }}</td>
@endif

// After
<!-- HIDDEN: Unit Price and Total Price columns -->
```

#### Hide Price Columns in Form Penerimaan Barang
```php
// Before
@if(!auth()->user()->roles->where('name', 'site')->count())
    <th width="7%">Unit Price</th>
    <th width="10%">Total Price</th>
@endif

// After
<!-- HIDDEN: Unit Price and Total Price columns -->
```

#### Hide Price Data in Form Penerimaan Barang Rows
```php
// Before
@if(!auth()->user()->roles->where('name', 'site')->count())
    <td class="text-end">{{ number_format($detail->unit_price, 0) }}</td>
    <td class="text-end item-total-price" data-item-id="{{ $detail->id }}">
        {{ number_format($detail->qty_received * $detail->unit_price, 0) }}
    </td>
@endif

// After
<!-- HIDDEN: Unit Price and Total Price data -->
```

#### Hide Total Amount Display
```php
// Before
<td colspan="{{ auth()->user()->roles->where('name', 'site')->count() ? '7' : '7' }}" class="text-end"><strong>Total Amount:</strong></td>
@if(!auth()->user()->roles->where('name', 'site')->count())
    <td colspan="2" class="text-end"><strong id="gr-total-amount">{{ number_format($goodsReceipt->total_amount, 0) }}</strong></td>
@endif

// After
<td colspan="7" class="text-end"><strong>Total Amount:</strong></td>
<!-- HIDDEN: Total Amount display -->
```

## Benefits

### 1. Focus on Core Functionality
- **Receiving Focus:** Fokus utama pada penerimaan barang, bukan informasi harga
- **Simplified Interface:** Interface yang lebih sederhana dan mudah dipahami
- **Reduced Clutter:** Mengurangi informasi yang tidak relevan untuk proses GR

### 2. Better User Experience
- **Cleaner Layout:** Layout yang lebih bersih dan tidak membingungkan
- **Faster Processing:** User dapat fokus pada input qty received tanpa distraksi harga
- **Consistent Experience:** Pengalaman yang konsisten untuk semua user

### 3. Business Logic Alignment
- **GR Purpose:** GR bertujuan untuk mencatat penerimaan barang, bukan transaksi keuangan
- **Price Information:** Informasi harga sudah ada di PO/DO, tidak perlu ditampilkan lagi di GR
- **Separation of Concerns:** Memisahkan antara proses penerimaan dan informasi keuangan

## Technical Implementation

### 1. JavaScript Changes (Create Page)
- **Conditional Rendering:** Menghapus conditional rendering berdasarkan role
- **Template Updates:** Mengupdate template HTML untuk menyembunyikan kolom harga
- **Data Preservation:** Data harga tetap tersimpan di hidden fields untuk keperluan backend

### 2. Blade Template Changes (Edit Page)
- **Role-Based Logic:** Menghapus logic berdasarkan role user
- **Consistent Hiding:** Menyembunyikan kolom harga secara konsisten
- **Comment Documentation:** Menambahkan komentar untuk dokumentasi

### 3. Data Integrity
- **Hidden Fields:** Data harga tetap dikirim ke backend melalui hidden fields
- **Backend Processing:** Backend tetap memproses data harga untuk kalkulasi total
- **Database Storage:** Data harga tetap tersimpan di database

## Affected Areas

### 1. Create Goods Receipt
- **PO Details Display:** Tabel detail PO tanpa kolom harga
- **DO Details Display:** Tabel detail DO tanpa kolom harga
- **Form Penerimaan Barang:** Form input tanpa kolom harga
- **Total Amount:** Total amount disembunyikan

### 2. Edit Goods Receipt
- **DO Details Display:** Tabel detail DO tanpa kolom harga
- **PO Details Display:** Tabel detail PO tanpa kolom harga
- **Form Penerimaan Barang:** Form edit tanpa kolom harga
- **Total Amount:** Total amount disembunyikan

### 3. Show Goods Receipt (Detail Page)
- **Detail Items Table:** Tabel detail items tanpa kolom harga
- **Total Amount:** Total amount disembunyikan

## User Impact

### 1. All Users
- **Consistent Experience:** Semua user melihat interface yang sama
- **Simplified Workflow:** Workflow yang lebih sederhana dan fokus
- **Better Performance:** Loading yang lebih cepat karena data yang lebih sedikit

### 2. Site Users
- **No Change:** Tidak ada perubahan karena sebelumnya sudah disembunyikan
- **Consistent Behavior:** Behavior yang konsisten dengan user lain

### 3. Admin/Manager Users
- **Cleaner Interface:** Interface yang lebih bersih tanpa informasi harga
- **Focus on Receiving:** Fokus pada proses penerimaan barang
- **Better UX:** User experience yang lebih baik

## Future Considerations

### 1. Optional Price Display
- **Toggle Feature:** Menambahkan toggle untuk menampilkan/menyembunyikan harga
- **User Preference:** Menyimpan preferensi user untuk display harga
- **Role-Based Toggle:** Toggle berdasarkan role jika diperlukan

### 2. Enhanced Reporting
- **Separate Reports:** Membuat laporan terpisah untuk informasi harga
- **Financial Reports:** Laporan keuangan yang terpisah dari proses GR
- **Analytics Dashboard:** Dashboard analytics untuk informasi harga

### 3. Configuration Options
- **System Settings:** Menambahkan setting untuk mengontrol display harga
- **Environment-Based:** Konfigurasi berdasarkan environment (dev/staging/prod)
- **Feature Flags:** Menggunakan feature flags untuk kontrol display
