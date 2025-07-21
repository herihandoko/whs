# Fitur Search Order List di Purchase Order

Dokumentasi ini menjelaskan fitur search dan filter Order List yang telah ditambahkan ke form create dan edit Purchase Order.

## Fitur yang Ditambahkan

### 1. Search Input
- Input pencarian untuk mencari Order List berdasarkan:
  - Nomor Order List
  - Nama Unit
  - Kategori (Normal/Urgent)

### 2. Filter Kategori
- Dropdown untuk memfilter Order List berdasarkan kategori:
  - Semua Kategori
  - Normal
  - Urgent

### 3. Clear Button
- Tombol untuk menghapus pencarian dan filter

## Implementasi

### Backend

#### 1. Controller Method (`PurchaseOrderController.php`)

```php
/**
 * Search Order Lists for dropdown/autocomplete
 */
public function searchOrderLists(Request $request)
{
    $query = OrderList::with(['details'])
        ->where('status', 'processed_to_po')
        ->orderBy('created_at', 'desc');

    // Search by nomor_ol, unit_name, or category
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('nomor_ol', 'like', '%' . $search . '%')
              ->orWhere('unit_name', 'like', '%' . $search . '%')
              ->orWhere('category', 'like', '%' . $search . '%');
        });
    }

    // Filter by category if provided
    if ($request->filled('category')) {
        $query->where('category', $request->category);
    }

    // Limit results for performance
    $orderLists = $query->limit(50)->get();

    $formattedOrderLists = $orderLists->map(function($ol) {
        $categoryClass = $ol->category === 'urgent' ? 'bg-danger' : 'bg-info';
        $categoryText = $ol->category === 'urgent' ? 'Urgent' : 'Normal';
        
        return [
            'id' => $ol->id,
            'nomor_ol' => $ol->nomor_ol,
            'unit_name' => $ol->unit_name,
            'category' => $ol->category,
            'category_class' => $categoryClass,
            'category_text' => $categoryText,
            'tanggal_ol' => $ol->tanggal_ol->format('d/m/Y'),
            'item_count' => $ol->details->count(),
            'display_text' => $ol->nomor_ol . ' - ' . $ol->unit_name . ' (' . $categoryText . ') - ' . $ol->details->count() . ' items'
        ];
    });

    return response()->json($formattedOrderLists);
}
```

#### 2. Route

```php
Route::get('purchase-order/search-order-lists', [PurchaseOrderController::class, 'searchOrderLists'])
    ->name('purchase-order.search-order-lists');
```

### Frontend

#### 1. HTML Structure

```html
<!-- Search and Filter Section -->
<div class="row mb-3">
    <div class="col-md-6">
        <div class="input-group">
            <span class="input-group-text">
                <i data-feather="search"></i>
            </span>
            <input type="text" class="form-control" id="order-list-search" 
                   placeholder="Cari Order List (nomor, unit, kategori)...">
        </div>
    </div>
    <div class="col-md-3">
        <select class="form-control" id="order-list-category-filter">
            <option value="">Semua Kategori</option>
            <option value="normal">Normal</option>
            <option value="urgent">Urgent</option>
        </select>
    </div>
    <div class="col-md-3">
        <button type="button" class="btn btn-outline-secondary" id="clear-search">
            <i data-feather="refresh-cw"></i> Clear
        </button>
    </div>
</div>
```

#### 2. JavaScript Functions

##### Search Function
```javascript
function searchOrderLists() {
    const searchTerm = document.getElementById('order-list-search').value.toLowerCase();
    const categoryFilter = document.getElementById('order-list-category-filter').value;
    const orderListItems = document.querySelectorAll('.order-list-item');
    
    orderListItems.forEach(item => {
        const nomor = item.getAttribute('data-nomor').toLowerCase();
        const unit = item.getAttribute('data-unit').toLowerCase();
        const category = item.getAttribute('data-category');
        
        let matchesSearch = true;
        let matchesCategory = true;
        
        // Check search term
        if (searchTerm) {
            matchesSearch = nomor.includes(searchTerm) || 
                           unit.includes(searchTerm) || 
                           category.includes(searchTerm);
        }
        
        // Check category filter
        if (categoryFilter) {
            matchesCategory = category === categoryFilter;
        }
        
        // Show/hide item
        if (matchesSearch && matchesCategory) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
    
    // Show message if no results
    const visibleItems = document.querySelectorAll('.order-list-item[style="display: block"], .order-list-item:not([style*="display: none"])');
    const noResultsDiv = document.getElementById('no-search-results');
    
    if (visibleItems.length === 0 && (searchTerm || categoryFilter)) {
        if (!noResultsDiv) {
            const div = document.createElement('div');
            div.id = 'no-search-results';
            div.className = 'text-muted text-center py-3';
            div.innerHTML = '<i data-feather="search" class="me-1"></i> Tidak ada Order List yang sesuai dengan pencarian';
            document.getElementById('order-list-checkboxes').appendChild(div);
        }
    } else if (noResultsDiv) {
        noResultsDiv.remove();
    }
}
```

##### Clear Function
```javascript
function clearSearchAndFilters() {
    document.getElementById('order-list-search').value = '';
    document.getElementById('order-list-category-filter').value = '';
    
    // Show all items
    const orderListItems = document.querySelectorAll('.order-list-item');
    orderListItems.forEach(item => {
        item.style.display = 'block';
    });
    
    // Remove no results message
    const noResultsDiv = document.getElementById('no-search-results');
    if (noResultsDiv) {
        noResultsDiv.remove();
    }
}
```

##### Advanced Search (AJAX)
```javascript
function advancedSearchOrderLists() {
    const searchTerm = document.getElementById('order-list-search').value;
    const categoryFilter = document.getElementById('order-list-category-filter').value;
    
    // Show loading
    const checkboxesContainer = document.getElementById('order-list-checkboxes');
    checkboxesContainer.innerHTML = '<div class="text-muted text-center py-3"><i data-feather="loader" class="me-1"></i> Mencari Order List...</div>';
    
    // Build query parameters
    const params = new URLSearchParams();
    if (searchTerm) params.append('search', searchTerm);
    if (categoryFilter) params.append('category', categoryFilter);
    
    fetch(`/purchase-order/search-order-lists?${params.toString()}`)
        .then(response => response.json())
        .then(data => {
            checkboxesContainer.innerHTML = '';
            
            if (data.length === 0) {
                checkboxesContainer.innerHTML = '<div class="text-muted text-center py-3"><i data-feather="search" class="me-1"></i> Tidak ada Order List yang sesuai dengan pencarian</div>';
                return;
            }
            
            data.forEach(ol => {
                // Create and append order list items
                // ... implementation details
            });
            
            // Reinitialize feather icons
            if (typeof feather !== 'undefined') {
                feather.replace();
            }
        })
        .catch(error => {
            console.error('Error searching Order Lists:', error);
            checkboxesContainer.innerHTML = '<div class="text-danger text-center py-3"><i data-feather="alert-circle" class="me-1"></i> Terjadi kesalahan saat mencari Order List</div>';
        });
}
```

#### 3. Event Listeners

```javascript
document.addEventListener('DOMContentLoaded', function() {
    // Search and Filter Event Listeners
    const searchInput = document.getElementById('order-list-search');
    const categoryFilter = document.getElementById('order-list-category-filter');
    const clearSearchBtn = document.getElementById('clear-search');
    
    // Search input event (with debounce)
    let searchTimeout;
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            searchOrderLists();
        }, 300);
    });
    
    // Category filter change
    categoryFilter.addEventListener('change', function() {
        searchOrderLists();
    });
    
    // Clear search button
    clearSearchBtn.addEventListener('click', function() {
        clearSearchAndFilters();
    });
});
```

## CSS Styling

```css
/* Search and Filter Styling */
.order-list-search-section {
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    padding: 1rem;
    margin-bottom: 1rem;
}

.order-list-search-section .input-group-text {
    background-color: #e9ecef;
    border-color: #ced4da;
}

.order-list-search-section .form-control:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

.order-list-item {
    transition: all 0.2s ease-in-out;
}

.order-list-item:hover {
    background-color: #f8f9fa;
    border-radius: 0.375rem;
}

.order-list-item[style*="display: none"] {
    display: none !important;
}

/* No results styling */
#no-search-results {
    background-color: #fff3cd;
    border: 1px solid #ffeaa7;
    border-radius: 0.375rem;
    color: #856404;
}

/* Loading animation */
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.loading-spinner {
    animation: spin 1s linear infinite;
}
```

## Cara Penggunaan

### 1. Search Order List
1. Masuk ke form create atau edit Purchase Order
2. Scroll ke bagian "Pilih Order List (Opsional)"
3. Ketik di input search untuk mencari berdasarkan:
   - Nomor Order List (contoh: "OL-2024")
   - Nama Unit (contoh: "Unit A")
   - Kategori (contoh: "urgent")

### 2. Filter Kategori
1. Pilih kategori dari dropdown:
   - "Semua Kategori" - menampilkan semua Order List
   - "Normal" - hanya menampilkan Order List normal
   - "Urgent" - hanya menampilkan Order List urgent

### 3. Clear Search
1. Klik tombol "Clear" untuk menghapus pencarian dan filter
2. Semua Order List akan ditampilkan kembali

## Fitur Tambahan

### 1. Debounce Search
- Pencarian otomatis dengan delay 300ms untuk menghindari terlalu banyak request

### 2. Real-time Filtering
- Filter dan search bekerja secara real-time tanpa perlu submit form

### 3. No Results Message
- Menampilkan pesan jika tidak ada Order List yang sesuai dengan pencarian

### 4. Loading State
- Menampilkan loading indicator saat melakukan pencarian AJAX

### 5. Error Handling
- Menampilkan pesan error jika terjadi kesalahan saat pencarian

## Performance Considerations

### 1. Client-side Filtering
- Untuk dataset kecil (< 100 Order List), menggunakan client-side filtering
- Lebih cepat dan responsif

### 2. Server-side Search
- Untuk dataset besar, menggunakan AJAX search
- Membatasi hasil ke 50 item untuk performance

### 3. Debouncing
- Mencegah terlalu banyak request dengan debounce 300ms

## Troubleshooting

### 1. Search tidak berfungsi
- Pastikan JavaScript sudah dimuat dengan benar
- Periksa console browser untuk error
- Pastikan element ID sudah sesuai

### 2. Filter tidak bekerja
- Periksa apakah data-category sudah ditambahkan ke element
- Pastikan event listener sudah terpasang

### 3. AJAX search error
- Periksa network tab di browser developer tools
- Pastikan route sudah terdaftar dengan benar
- Periksa response dari server

## Future Enhancements

### 1. Advanced Search
- Search berdasarkan tanggal
- Search berdasarkan jumlah item
- Search berdasarkan status

### 2. Pagination
- Implementasi pagination untuk dataset besar
- Load more functionality

### 3. Keyboard Navigation
- Navigasi dengan keyboard (arrow keys, enter, escape)
- Shortcut untuk clear search

### 4. Search History
- Menyimpan riwayat pencarian
- Quick access ke pencarian sebelumnya 