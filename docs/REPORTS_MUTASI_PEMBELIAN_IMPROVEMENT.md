# Reports Mutasi Pembelian Improvements

## Overview
Improvements made to the Reports Mutasi Pembelian page to enhance user experience and functionality.

## Changes Made

### 1. Default Date Range
- **Before**: Default to current month (start of month to end of month)
- **After**: Default to last 3 months (90 days ago to today)
- **Files Modified**:
  - `app/Http/Controllers/ReportController.php` - `mutasiPembelian()` method
  - `app/Http/Controllers/ReportController.php` - `printMutasiPembelian()` method

### 2. Auto-complete Filters
- **Before**: Single search field for all criteria
- **After**: Separate auto-complete fields for each criteria
- **New Fields**:
  - Part Number (auto-complete)
  - Nama Part (auto-complete)
  - Nomor PO (auto-complete)
  - Supplier (auto-complete)

### 3. Auto-complete Implementation

#### Frontend (View)
- **File**: `resources/views/reports/mutasi-pembelian.blade.php`
- **Features**:
  - Real-time search suggestions
  - Dropdown with clickable suggestions
  - Responsive design
  - Auto-hide when clicking outside

#### Backend (Controller)
- **File**: `app/Http/Controllers/ReportController.php`
- **New Method**: `autocomplete()`
- **Features**:
  - AJAX endpoint for suggestions
  - Filtered by date range
  - Respects user location permissions
  - Returns up to 10 suggestions per field

#### Routes
- **File**: `routes/web.php`
- **New Route**: `reports.autocomplete`

### 4. Enhanced Filtering
- **Individual Filters**: Each field can be filtered independently
- **Backward Compatibility**: Old search parameter still works
- **Combined Filters**: Multiple filters can be applied simultaneously

## Technical Details

### Auto-complete JavaScript
```javascript
$('.autocomplete').each(function() {
    var $input = $(this);
    var type = $input.data('type');
    
    $input.on('input', function() {
        // AJAX request to get suggestions
        // Display dropdown with results
        // Handle click events
    });
});
```

### Auto-complete CSS
```css
.autocomplete-results {
    position: absolute;
    background: white;
    border: 1px solid #ddd;
    max-height: 200px;
    overflow-y: auto;
    z-index: 1000;
}
```

### Controller Method
```php
public function autocomplete(Request $request)
{
    $type = $request->get('type');
    $query = $request->get('query');
    
    // Build base query with date range and permissions
    // Return filtered results based on type
}
```

## Benefits

### 1. Better User Experience
- **Intuitive Search**: Users can search specific fields
- **Real-time Suggestions**: Immediate feedback while typing
- **Faster Filtering**: No need to remember exact values

### 2. Improved Performance
- **Focused Search**: Search only relevant data
- **Reduced Load**: Smaller result sets
- **Efficient Queries**: Optimized database queries

### 3. Enhanced Functionality
- **Flexible Filtering**: Multiple filter combinations
- **Accurate Results**: Date-range filtered suggestions
- **Permission Aware**: Respects user location access

## Usage

### Default Behavior
- Page loads with last 3 months of data
- All auto-complete fields are empty
- Users can start typing to get suggestions

### Filtering Process
1. **Select Date Range**: Choose start and end dates
2. **Use Auto-complete**: Type in any field to get suggestions
3. **Apply Filters**: Click "Filter" to see results
4. **Reset**: Click "Reset" to clear all filters

### Auto-complete Features
- **Minimum 2 Characters**: Start typing to see suggestions
- **Click to Select**: Click suggestion to fill field
- **Outside Click**: Click outside to hide suggestions
- **Multiple Selection**: Can use multiple filters together

## Future Enhancements
- Add loading indicators during AJAX requests
- Implement keyboard navigation for suggestions
- Add "Clear All" button for individual fields
- Cache frequently used suggestions

## Recent Fixes (Latest Update)

### 1. Auto Date Range Enhancement
- **Feature**: When start date is selected, end date automatically adds 90 days
- **Implementation**: JavaScript event listener on start_date change
- **Code**:
```javascript
$('#start_date').on('change', function() {
    var startDate = new Date($(this).val());
    if (startDate) {
        var endDate = new Date(startDate);
        endDate.setDate(endDate.getDate() + 90);
        $('#end_date').val(endDate.toISOString().split('T')[0]);
    }
});
```

### 2. Select2 Integration for Auto-complete
- **Feature**: Replaced custom auto-complete with Select2 library
- **Benefits**: 
  - Better UI/UX with dropdown styling
  - Built-in search functionality
  - Keyboard navigation
  - Clear button functionality
- **Implementation**: 
  - Added Select2 CSS and JS libraries
  - Configured AJAX data source
  - Custom styling for Bootstrap 5 theme

### 3. Enhanced User Experience
- **Auto Date Range**: Smart date calculation
- **Select2 Dropdowns**: Professional-looking search fields
- **Responsive Design**: Works on all screen sizes
- **Performance**: Optimized AJAX calls with caching

### 4. Debug Implementation
- **Backend Debug**: Added logging in controller for AJAX requests
- **Frontend Debug**: Added console.log for JavaScript debugging
- **Data Filtering**: Added filter() to remove empty values
- **Error Handling**: Enhanced error logging for troubleshooting

## Debug Instructions

### 1. Check Browser Console
1. Open browser developer tools (F12)
2. Go to Console tab
3. Refresh page and check initial logs:
   - "Script loaded!"
   - "jQuery version: [version]"
   - "Select2 available: true"
4. Type in any Select2 field and check:
   - "Initializing Select2 for: [type]"
   - "AJAX request data: [data]"
   - "AJAX response data: [data]"
   - Any error messages

### 2. Check Laravel Logs
```bash
tail -f storage/logs/laravel.log
```
Look for:
- "Autocomplete request" logs
- "Autocomplete results" logs
- Any error messages

### 3. Test AJAX Endpoint
```bash
curl -k "http://wms.test/reports/autocomplete?type=part_number&query=ABC&start_date=2024-11-27&end_date=2025-02-27"
```

### 4. Common Issues & Solutions

#### **JavaScript Not Loading**
- **Symptom**: No console logs at all
- **Solution**: Check if Select2 script is loaded
- **Debug**: Look for "Script loaded!" in console

#### **Select2 Not Available**
- **Symptom**: "Select2 available: false"
- **Solution**: Check Select2 CDN link
- **Debug**: Check network tab for 404 errors

#### **Select2 Not Initializing**
- **Symptom**: No "Basic Select2 initialized successfully"
- **Solution**: Check for JavaScript errors
- **Debug**: Look for "Basic Select2 error:" in console

#### **No AJAX Requests**
- **Symptom**: No "AJAX request data" logs
- **Solution**: Check if Select2 is initialized
- **Debug**: Look for "Initializing Select2 for:" logs

#### **Empty AJAX Response**
- **Symptom**: "AJAX response data: []"
- **Solution**: Check controller logic and data
- **Debug**: Check Laravel logs for request/response

#### **Permission Issues**
- **Symptom**: 403/401 errors
- **Solution**: Check user permissions
- **Debug**: Check Laravel logs for auth errors

### 5. Complete Select2 Implementation

#### **Step 1: Check Console Logs**
1. Open console (F12)
2. Refresh page
3. Should see:
```
=== DEBUG START ===
Script loaded!
jQuery available: true
jQuery version: 3.6.0
Select2 available: true
=== DEBUG END ===
Document ready!
Select2 initialized for all fields with AJAX
Select2 initialized for part_number
Second document ready!
Date range functionality added
```

#### **Step 2: Check All Select2 Fields**
1. **Part Number** → Click field → Should see dropdown dengan data dinamis dari database + AJAX search
2. **Nama Part** → Click field → Should see dropdown dengan data dinamis dari database + AJAX search
3. **Nomor PO** → Click field → Should see dropdown dengan data dinamis dari database + AJAX search
4. **Supplier** → Click field → Should see Select2 dropdown dengan PT. SUPPLIER UTAMA, CV. MITRA SEJAHTERA, dll

#### **Step 3: Test Date Range**
1. Change "Tanggal Awal"
2. "Tanggal Akhir" should auto +90 days

#### **Step 4: Test Dynamic Data + AJAX**
- **Initial Data**: Data langsung dari database (20 items per field)
- **Date Range Filtered**: Data sesuai dengan range tanggal yang dipilih
- **Permission Aware**: Data sesuai dengan lokasi user
- **AJAX Search**: Real-time search saat typing
- **Cache**: Select2 akan cache results untuk performance

#### **Step 5: If Still Not Working**
- Check browser console for errors
- Check network tab for 404 errors
- Try hard refresh (Ctrl+F5)
