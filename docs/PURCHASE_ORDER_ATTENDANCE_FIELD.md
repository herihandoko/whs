# Purchase Order Attendance Field Implementation

## Overview
Field `attendance` telah ditambahkan ke modul Purchase Order sebagai field freetext untuk mencatat informasi kehadiran atau attendance terkait dengan PO.

## Changes Made

### 1. Database Migration
- **File**: `database/migrations/2025_07_24_054043_add_attendance_to_purchase_orders_table.php`
- **Action**: Menambahkan kolom `attendance` dengan tipe `text` dan nullable
- **Position**: Setelah kolom `payment_remarks`

```php
$table->text('attendance')->nullable()->after('payment_remarks');
```

### 2. Model Updates
- **File**: `app/Models/PurchaseOrder.php`
- **Action**: Menambahkan `attendance` ke `$fillable` array

```php
protected $fillable = [
    // ... existing fields
    'attendance',
    // ... other fields
];
```

### 3. Controller Updates
- **File**: `app/Http/Controllers/PurchaseOrderController.php`

#### Validation Rules
- **Method**: `store()` dan `update()`
- **Action**: Menambahkan validation rule untuk field attendance

```php
'attendance' => 'nullable|string',
```

#### Data Processing
- **Method**: `store()` dan `update()`
- **Action**: Menambahkan field attendance ke data yang disimpan

```php
'attendance' => $request->attendance,
```

#### Filter Logic
- **Method**: `index()`
- **Action**: Menambahkan filter untuk attendance

```php
// Filter by attendance
if ($request->filled('attendance')) {
    $query->where('attendance', 'like', '%' . $request->attendance . '%');
}
```

### 4. View Updates

#### Create Form
- **File**: `resources/views/purchase-order/create.blade.php`
- **Action**: Menambahkan field attendance di bagian "Informasi Dasar PO"

```html
<div class="form-group-enhanced">
    <label for="attendance" class="form-label-enhanced">
        <i data-feather="users" class="me-1" style="width: 14px; height: 14px;"></i>
        Attendance
    </label>
    <input type="text" class="form-control form-control-enhanced @error('attendance') is-invalid @enderror" 
           id="attendance" name="attendance" value="{{ old('attendance') }}" 
           placeholder="Informasi attendance terkait PO">
    @error('attendance')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
```

#### Edit Form
- **File**: `resources/views/purchase-order/edit.blade.php`
- **Action**: Menambahkan field attendance dengan value dari database di bagian "Informasi Dasar PO"

```html
<input type="text" class="form-control form-control-enhanced @error('attendance') is-invalid @enderror" 
       id="attendance" name="attendance" value="{{ old('attendance', $purchaseOrder->attendance) }}" 
       placeholder="Informasi attendance terkait PO">
```

#### Show View
- **File**: `resources/views/purchase-order/show.blade.php`
- **Action**: Menampilkan field attendance jika ada data

```html
@if($purchaseOrder->attendance)
<div class="mb-3">
    <label class="form-label"><strong>Attendance:</strong></label>
    <p class="mb-0">{{ $purchaseOrder->attendance }}</p>
</div>
@endif
```

#### Index View
- **File**: `resources/views/purchase-order/index.blade.php`
- **Action**: Menambahkan kolom attendance di tabel

```html
<th width="15%">Attendance</th>
```

```html
<td>
    @if($po->attendance)
        <span class="text-truncate d-inline-block" style="max-width: 150px;" title="{{ $po->attendance }}">
            {{ Str::limit($po->attendance, 50) }}
        </span>
    @else
        <span class="text-muted">-</span>
    @endif
</td>
```

#### Filter Form
- **File**: `resources/views/purchase-order/filter.blade.php`
- **Action**: Menambahkan filter untuk attendance

```html
<div class="col-md-3 mb-1">
    <label class="form-label">Attendance</label>
    <input type="text" class="form-control" name="attendance" value="{{ request('attendance') }}" placeholder="Cari attendance...">
</div>
```

#### Print Views
- **Files**: 
  - `resources/views/purchase-order/print.blade.php`
  - `resources/views/purchase-order/print-browser.blade.php`
- **Action**: Menambahkan attendance ke print output

```html
- ATTENDANCE: <strong>{{ $purchaseOrder->attendance ?? '-' }}</strong><br>
```

## Features

### 1. Field Characteristics
- **Type**: Text input (single line)
- **Required**: No (nullable)
- **Validation**: String only
- **Max Length**: 255 characters (standard text input)

### 2. UI/UX Features
- **Icon**: Users icon (feather icon)
- **Placeholder**: Descriptive placeholder text
- **Input Type**: Single line text input
- **Error Handling**: Proper validation error display
- **Truncation**: In index view, text is truncated to 50 characters with tooltip

### 3. Filtering
- **Search**: Full-text search in attendance field
- **Case-insensitive**: Search works regardless of case
- **Partial Match**: Search works with partial text

### 4. Display Features
- **Conditional Display**: Only shows if data exists
- **Responsive**: Works on all screen sizes
- **Print Support**: Included in PDF and browser print views

## Usage Examples

### 1. Creating PO with Attendance
```php
// Example attendance data
$attendance = "Meeting: John Doe, Jane Smith, Mike Johnson - Discussed delivery schedule and payment terms";
```

### 2. Filtering by Attendance
```
URL: /purchase-order?attendance=meeting
// Will find all POs containing "meeting" in attendance field
```

### 3. Display in Views
- **Create/Edit**: Single line text input in "Informasi Dasar PO" section
- **Show**: Full text display
- **Index**: Truncated with tooltip
- **Print**: Full text in print output

## Database Schema

```sql
ALTER TABLE purchase_orders 
ADD COLUMN attendance TEXT NULL 
AFTER payment_remarks;
```

## Migration Status
- **Migration File**: Created and executed
- **Status**: ✅ Completed
- **Rollback**: Available if needed

## Testing Recommendations

### 1. Create PO with Attendance
1. Go to Create PO page
2. Fill required fields
3. Add attendance information
4. Submit and verify data is saved

### 2. Edit PO Attendance
1. Go to Edit PO page
2. Modify attendance field
3. Save and verify changes

### 3. Filter by Attendance
1. Go to PO index page
2. Use attendance filter
3. Verify results match search criteria

### 4. Print with Attendance
1. View PO detail
2. Print PO
3. Verify attendance appears in print output

## Future Enhancements

### 1. Rich Text Support
- Consider adding rich text editor for better formatting
- Support for bullet points, bold, italic text

### 2. Attendance Templates
- Pre-defined attendance templates
- Quick fill options for common attendance scenarios

### 3. Attendance History
- Track changes to attendance field
- Version history for attendance updates

### 4. Export Support
- Include attendance in Excel/CSV exports
- Proper formatting for external reports

## Notes
- Field is completely optional and doesn't affect existing functionality
- No breaking changes to existing code
- Backward compatible with existing PO data
- Migration can be safely run on production 