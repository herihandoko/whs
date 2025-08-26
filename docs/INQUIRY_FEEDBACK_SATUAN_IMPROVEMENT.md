# Inquiry Feedback Satuan Improvement

## Overview
Menambahkan kolom "Satuan" pada Form Feedback Supplier di halaman detail Inquiry untuk memberikan informasi satuan yang lebih lengkap.

## Changes Made

### 1. Database Migration
**File:** `database/migrations/2025_08_27_035054_add_satuan_to_inquiry_supplier_feedbacks_table.php`

Menambahkan field `satuan` ke tabel `inquiry_supplier_feedbacks`:
```php
Schema::table('inquiry_supplier_feedbacks', function (Blueprint $table) {
    $table->string('satuan', 50)->nullable()->after('weight');
});
```

### 2. Model Update
**File:** `app/Models/InquirySupplierFeedback.php`

Menambahkan `satuan` ke `$fillable` array:
```php
protected $fillable = [
    'inquiry_id',
    'supplier_id',
    'inquiry_detail_id',
    'brand',
    'price',
    'stock',
    'weight',
    'satuan', // Added
    'location',
    'keterangan',
];
```

### 3. Controller Update
**File:** `app/Http/Controllers/InquiryController.php`

#### Validation Rules Update
Menambahkan validasi untuk field `satuan`:
```php
$request->validate([
    'feedback.*.*.brand' => 'nullable|string',
    'feedback.*.*.price' => 'required|numeric|min:0',
    'feedback.*.*.stock' => 'required|integer|min:0',
    'feedback.*.*.weight' => 'nullable|numeric|min:0',
    'feedback.*.*.satuan' => 'nullable|string|max:50', // Added
    'feedback.*.*.location' => 'nullable|string',
]);
```

#### Create Method Update
Menambahkan field `satuan` saat menyimpan feedback:
```php
InquirySupplierFeedback::create([
    'inquiry_id' => $inquiryId,
    'supplier_id' => $supplierId,
    'inquiry_detail_id' => $detailId,
    'brand' => $brandData['brand'] ?? null,
    'price' => $brandData['price'] ?? null,
    'stock' => $brandData['stock'] ?? null,
    'weight' => $brandData['weight'] ?? null,
    'satuan' => $brandData['satuan'] ?? null, // Added
    'location' => $brandData['location'] ?? null,
    'keterangan' => $brandData['keterangan'] ?? null,
]);
```

### 4. View Update
**File:** `resources/views/inquiry/partials/supplier-feedback-form.blade.php`

#### Table Header Update
Menambahkan kolom "Satuan" setelah kolom "Weight":
```html
<thead class="table-light">
    <tr>
        <th width="18%">Brand</th>
        <th width="15%">Price</th>
        <th width="10%">Stock</th>
        <th width="10%">Weight</th>
        <th width="12%">Satuan</th> <!-- Added -->
        <th width="15%">Location</th>
        <th width="10%">Aksi</th>
    </tr>
</thead>
```

#### Form Input Update
Menambahkan input field untuk satuan:
```html
<td>
    <input type="text"
           name="feedback[{{ $detail->id }}][{{ $j }}][satuan]"
           class="form-control form-control-sm"
           value="{{ $fb ? $fb->satuan : '' }}"
           placeholder="PCS, KG, etc...">
</td>
```

#### JavaScript Update
Menambahkan kolom satuan saat menambah brand baru:
```javascript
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
    <td>
        <input type="text"
               name="feedback[${detailId}][${rowCount}][weight]"
               class="form-control form-control-sm number-format"
               placeholder="0,00">
    </td>
    <td>
        <input type="text"
               name="feedback[${detailId}][${rowCount}][satuan]"
               class="form-control form-control-sm"
               placeholder="PCS, KG, etc...">
    </td>
    <td>
        <input type="text"
               name="feedback[${detailId}][${rowCount}][location]"
               class="form-control form-control-sm"
               placeholder="Lokasi...">
    </td>
    <td class="text-center">
        <button type="button"
                class="btn btn-outline-danger btn-sm btn-remove-brand"
                title="Hapus Brand"
                data-bs-toggle="tooltip">
            <i data-feather="trash-2" class="feather-sm"></i>
        </button>
    </td>
</tr>`;
```

## Features

### 1. Form Feedback Supplier Enhancement
- **Kolom Baru:** Menambahkan kolom "Satuan" setelah kolom "Weight"
- **Input Field:** Text input dengan placeholder "PCS, KG, etc..."
- **Validation:** Validasi string maksimal 50 karakter
- **Database Storage:** Field disimpan ke database

### 2. Dynamic Brand Addition
- **JavaScript Integration:** Kolom satuan otomatis ditambahkan saat menambah brand baru
- **Consistent Layout:** Layout tetap konsisten dengan kolom lainnya
- **Placeholder Text:** Memberikan contoh satuan yang umum digunakan

### 3. Data Persistence
- **Model Integration:** Field `satuan` terintegrasi dengan model `InquirySupplierFeedback`
- **Form Submission:** Data satuan diproses dan disimpan saat submit form
- **Data Retrieval:** Data satuan ditampilkan kembali saat edit feedback

## Database Schema

### Table: `inquiry_supplier_feedbacks`
```sql
ALTER TABLE inquiry_supplier_feedbacks 
ADD COLUMN satuan VARCHAR(50) NULL AFTER weight;
```

## Usage

### 1. Access Form Feedback
1. Buka halaman detail Inquiry: `https://wms.test/inquiry/{id}`
2. Scroll ke bagian "Form Feedback Supplier"
3. Isi kolom "Satuan" untuk setiap brand yang ditambahkan

### 2. Add New Brand
1. Klik tombol "Tambah Brand" pada item yang diinginkan
2. Isi semua field termasuk "Satuan"
3. Klik "Submit Feedback" untuk menyimpan

### 3. Edit Existing Feedback
1. Data satuan yang sudah ada akan ditampilkan di form
2. Edit nilai satuan sesuai kebutuhan
3. Submit untuk menyimpan perubahan

## Benefits

1. **Complete Information:** Supplier dapat memberikan informasi satuan yang lebih lengkap
2. **Better Communication:** Memudahkan komunikasi antara buyer dan supplier
3. **Data Consistency:** Memastikan konsistensi data satuan dalam sistem
4. **User Experience:** Interface yang lebih informatif dan user-friendly

## Technical Notes

- Field `satuan` bersifat nullable untuk backward compatibility
- Validasi maksimal 50 karakter untuk efisiensi storage
- JavaScript handling untuk dynamic form addition
- Database migration untuk menambah field baru
- Model dan controller update untuk full integration
