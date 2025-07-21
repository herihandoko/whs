# Konfigurasi Format Angka WMS

Dokumentasi ini menjelaskan cara menggunakan konfigurasi format angka yang telah dibuat untuk aplikasi WMS.

## File Konfigurasi

Konfigurasi format angka disimpan dalam file `config/format.php` dan helper functions tersedia di `app/helpers.php`.

## Fitur yang Tersedia

### 1. Format Mata Uang (Currency)

```php
// Format mata uang Indonesia
format_currency(1500000); // Output: "Rp 1.500.000"

// Format mata uang dengan locale berbeda
format_currency(1500000, 'en'); // Output: "$ 1,500,000.00"

// Format tanpa simbol mata uang
// Ubah 'show_symbol' => false di config/format.php
```

### 2. Format Angka Umum

```php
// Format angka dengan 2 desimal (default)
format_number(1234.5678); // Output: "1.234,57"

// Format angka dengan desimal kustom
format_number(1234.5678, 3); // Output: "1.234,568"

// Format angka dengan locale berbeda
format_number(1234.5678, 2, 'en'); // Output: "1,234.57"
```

### 3. Format Persentase

```php
// Format persentase
format_percentage(25.5); // Output: "25,50 %"

// Format persentase dengan desimal kustom
format_percentage(25.5, 1); // Output: "25,5 %"
```

### 4. Format Berat

```php
// Format berat dengan unit
format_weight(2.5); // Output: "2,500 kg"

// Format berat dengan desimal kustom
format_weight(2.5, 2); // Output: "2,50 kg"
```

### 5. Format Dimensi

```php
// Format dimensi dengan unit
format_dimension(150.75); // Output: "150,75 cm"

// Format dimensi dengan desimal kustom
format_dimension(150.75, 1); // Output: "150,8 cm"
```

### 6. Format Kuantitas

```php
// Format kuantitas
format_quantity(1234); // Output: "1.234"

// Format kuantitas dengan leading zeros (jika dikonfigurasi)
// Ubah 'show_leading_zeros' => true di config/format.php
```

### 7. Format Nomor Telepon

```php
// Format nomor telepon
format_phone('081234567890'); // Output: "+62 8123 4567 890"

// Format tanpa kode negara
format_phone('081234567890', false); // Output: "8123 4567 890"
```

### 8. Format Ukuran File

```php
// Format ukuran file
format_file_size(1024); // Output: "1,00 KB"
format_file_size(1048576); // Output: "1,00 MB"
format_file_size(1073741824); // Output: "1,00 GB"
```

### 9. Generate Nomor Dokumen

```php
// Generate nomor invoice
generate_invoice_number(1); // Output: "INV-2024-01-000001"

// Generate nomor order
generate_order_number(1); // Output: "ORD-2024-01-000001"

// Generate nomor work order
generate_work_order_number(1); // Output: "WO-2024-01-000001"
```

### 10. Parse Format Angka

```php
// Parse angka yang sudah diformat
parse_number('1.234,56'); // Output: 1234.56

// Parse mata uang yang sudah diformat
parse_currency('Rp 1.500.000'); // Output: 1500000
```

## Konfigurasi yang Tersedia

### Currency Format
```php
'currency' => [
    'symbol' => 'Rp',
    'position' => 'before', // 'before' atau 'after'
    'decimal_separator' => ',',
    'thousands_separator' => '.',
    'decimal_places' => 0,
    'show_symbol' => true,
    'show_currency_code' => false,
],
```

### Number Format
```php
'number' => [
    'decimal_separator' => ',',
    'thousands_separator' => '.',
    'decimal_places' => 2,
    'min_decimal_places' => 0,
    'max_decimal_places' => 4,
],
```

### Custom Document Numbers
```php
'custom' => [
    'invoice_number' => [
        'prefix' => 'INV',
        'separator' => '-',
        'year_format' => 'Y',
        'month_format' => 'm',
        'sequence_length' => 6,
        'sequence_padding' => '0',
    ],
],
```

## Locale Support

Konfigurasi mendukung multiple locale:

### Indonesia (id)
- Mata uang: Rp 1.500.000
- Angka: 1.234,56
- Tanggal: 31/12/2024

### English (en)
- Mata uang: $ 1,500,000.00
- Angka: 1,234.56
- Tanggal: 12/31/2024

## Penggunaan di Blade Templates

```php
{{-- Format mata uang --}}
<td>{{ format_currency($item->price) }}</td>

{{-- Format angka --}}
<td>{{ format_number($item->quantity, 2) }}</td>

{{-- Format persentase --}}
<td>{{ format_percentage($item->discount) }}</td>

{{-- Format berat --}}
<td>{{ format_weight($item->weight) }}</td>
```

## Penggunaan di Controllers

```php
public function store(Request $request)
{
    // Parse input yang sudah diformat
    $price = parse_currency($request->input('price'));
    $quantity = parse_number($request->input('quantity'));
    
    // Simpan ke database
    $item = Item::create([
        'price' => $price,
        'quantity' => $quantity,
    ]);
    
    return redirect()->back()->with('success', 'Item berhasil disimpan');
}
```

## Penggunaan di Models

```php
class Item extends Model
{
    // Accessor untuk format mata uang
    public function getFormattedPriceAttribute()
    {
        return format_currency($this->price);
    }
    
    // Accessor untuk format berat
    public function getFormattedWeightAttribute()
    {
        return format_weight($this->weight);
    }
    
    // Mutator untuk parse input
    public function setPriceAttribute($value)
    {
        if (is_string($value)) {
            $this->attributes['price'] = parse_currency($value);
        } else {
            $this->attributes['price'] = $value;
        }
    }
}
```

## Customisasi Konfigurasi

Untuk mengubah format, edit file `config/format.php`:

```php
// Ubah simbol mata uang
'currency' => [
    'symbol' => '$',
    'position' => 'before',
    'decimal_separator' => '.',
    'thousands_separator' => ',',
    'decimal_places' => 2,
],

// Ubah format nomor dokumen
'custom' => [
    'invoice_number' => [
        'prefix' => 'INV',
        'separator' => '/',
        'year_format' => 'Y',
        'month_format' => 'm',
        'sequence_length' => 4,
        'sequence_padding' => '0',
    ],
],
```

## Best Practices

1. **Gunakan helper functions** untuk konsistensi format di seluruh aplikasi
2. **Parse input** sebelum menyimpan ke database
3. **Format output** sebelum menampilkan ke user
4. **Gunakan locale yang sesuai** dengan target user
5. **Test format** dengan berbagai nilai untuk memastikan akurasi

## Troubleshooting

### Masalah Umum

1. **Format tidak sesuai**: Periksa konfigurasi di `config/format.php`
2. **Error parsing**: Pastikan input sesuai dengan format yang diharapkan
3. **Locale tidak berubah**: Pastikan locale tersedia di konfigurasi

### Debug

```php
// Debug konfigurasi
dd(config('format.currency'));

// Debug hasil format
dd(format_currency(1000000));
```

## Contoh Implementasi Lengkap

```php
// Controller
public function index()
{
    $items = Item::all();
    
    return view('items.index', compact('items'));
}

// Blade Template
@foreach($items as $item)
    <tr>
        <td>{{ $item->name }}</td>
        <td>{{ format_currency($item->price) }}</td>
        <td>{{ format_number($item->quantity) }}</td>
        <td>{{ format_weight($item->weight) }}</td>
        <td>{{ format_percentage($item->discount) }}</td>
    </tr>
@endforeach
```

Dengan konfigurasi ini, aplikasi WMS akan memiliki format angka yang konsisten dan mudah dikustomisasi sesuai kebutuhan bisnis. 