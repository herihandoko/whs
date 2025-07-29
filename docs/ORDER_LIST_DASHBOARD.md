# Order List Dashboard

## Overview
Dashboard Order List yang menyediakan visualisasi data dan statistik komprehensif untuk monitoring dan analisis Order List (OL) dalam sistem WMS.

## Fitur Dashboard

### 1. Statistik Utama (Main Statistics)

#### **Total Order Lists**
- Menampilkan jumlah total Order List yang pernah dibuat
- Icon: File Text
- Warna: Primary (Gradient biru-ungu)

#### **Total Items**
- Menampilkan jumlah total item yang diminta dalam semua Order List
- Icon: Package
- Warna: Success (Gradient hijau)

#### **Total Value**
- Menampilkan total nilai estimasi dari semua Order List
- Format: Rupiah dengan pemisah ribuan (jika data tersedia)
- Display: "N/A" jika data harga tidak tersedia
- Icon: Dollar Sign
- Warna: Warning (Gradient pink-merah)
- **Note**: Saat ini diset ke 0 karena data harga tidak tersedia di Order List

#### **This Month**
- Menampilkan jumlah Order List yang dibuat bulan ini
- Menampilkan persentase pertumbuhan vs bulan lalu
- Icon: Calendar
- Warna: Info (Gradient biru)

#### **This Week**
- Menampilkan jumlah Order List yang dibuat minggu ini
- Menampilkan persentase pertumbuhan vs minggu lalu
- Icon: Clock
- Warna: Danger (Gradient pink-kuning)

#### **Expiring Soon**
- Menampilkan jumlah Order List yang akan expired dalam 7 hari ke depan
- Icon: Alert Triangle
- Warna: Dark (Gradient abu-abu-hitam)

### 2. Visualisasi Data (Charts)

#### **Status Distribution Chart**
- **Tipe**: Donut Chart
- **Data**: Distribusi Order List berdasarkan status
- **Status yang Ditampilkan**:
  - Draft
  - Processed to PO
  - Outstanding PO
  - Closed
  - Cancelled
- **Fitur**: 
  - Total di tengah chart
  - Legend di bawah
  - Responsive design

#### **Monthly Trend Chart**
- **Tipe**: Area Chart
- **Data**: Trend Order List yang dibuat dalam 12 bulan terakhir
- **Fitur**:
  - Gradient fill
  - Smooth curve
  - Responsive design
  - Tooltip dengan detail

#### **Category Distribution Chart**
- **Tipe**: Pie Chart
- **Data**: Distribusi berdasarkan kategori (Normal/Urgent)
- **Fitur**:
  - Data labels
  - Legend di bawah
  - Warna berbeda untuk setiap kategori

### 3. Sidebar Information

#### **Expiring Soon Alerts**
- Menampilkan Order List yang akan expired dalam 7 hari
- Informasi yang ditampilkan:
  - Nomor OL
  - Kategori (Normal/Urgent)
  - Tanggal expired
  - Jumlah items
  - Unit name dan serial number
- **Styling**: Alert card dengan gradient orange

#### **Recent Activity**
- Menampilkan 10 Order List terbaru (30 hari terakhir)
- Informasi yang ditampilkan:
  - Nomor OL
  - Status dengan badge
  - Creator name
  - Waktu pembuatan (relative time)
  - Unit name dan jumlah items
- **Styling**: Activity cards dengan hover effect

#### **Top Units**
- Menampilkan 10 unit dengan Order List terbanyak
- Format: Unit name + jumlah Order List
- **Styling**: Simple list dengan badge

### 4. Performance Metrics

#### **Growth Calculations**
- **Monthly Growth**: `((This Month - Last Month) / Last Month) * 100`
- **Weekly Growth**: `((This Week - Last Week) / Last Week) * 100`
- **Display**: 
  - Positive: Green arrow up + percentage
  - Negative: Red arrow down + percentage
  - Zero: Minus icon + "No change"

## Technical Implementation

### 1. Controller Method

#### **File**: `app/Http/Controllers/OrderListController.php`

```php
public function dashboard()
{
    $userLocationId = Auth::user()->id_lokasi;
    
    // Date ranges
    $now = Carbon::now();
    $startOfMonth = $now->copy()->startOfMonth();
    $startOfWeek = $now->copy()->startOfWeek();
    $thirtyDaysAgo = $now->copy()->subDays(30);
    
    // Base query for current location
    $baseQuery = OrderList::byLokasi();
    
    // Statistics calculations...
    // Chart data processing...
    // Performance metrics...
    
    return view('order-list.dashboard', compact(...));
}
```

### 2. Route Definition

#### **File**: `routes/web.php`

```php
Route::get('order-list/dashboard', [OrderListController::class, 'dashboard'])
    ->name('order-list.dashboard');
```

### 3. View Structure

#### **File**: `resources/views/order-list/dashboard.blade.php`

**Layout Sections**:
- Statistics Cards Grid
- Charts Container (Left Column)
- Sidebar Information (Right Column)

**CSS Features**:
- Gradient backgrounds untuk cards
- Hover effects dan animations
- Responsive design
- Custom scrollbars
- Loading animations

### 4. JavaScript Implementation

#### **Chart Libraries**
- **ApexCharts**: Untuk semua visualisasi chart
- **Feather Icons**: Untuk icons
- **Custom CSS**: Untuk styling dan animations

#### **Chart Configurations**
```javascript
// Status Distribution Chart
const statusChart = new ApexCharts(document.querySelector("#statusChart"), {
    chart: { type: 'donut', height: 300 },
    series: [...],
    labels: [...],
    colors: [...],
    plotOptions: { ... },
    legend: { position: 'bottom' }
});

// Monthly Trend Chart
const monthlyChart = new ApexCharts(document.querySelector("#monthlyChart"), {
    chart: { type: 'area', height: 300 },
    series: [{ name: 'Order Lists', data: [...] }],
    xaxis: { categories: [...] },
    colors: ['#667eea'],
    fill: { type: 'gradient', gradient: {...} }
});
```

## Data Sources

### 1. Database Queries

#### **Overall Statistics**
```php
$totalOrderLists = $baseQuery->count();
$totalItems = OrderListDetail::whereHas('orderList', function($q) use ($userLocationId) {
    $q->where('lokasi_id', $userLocationId);
})->sum('jumlah_permintaan');
// For now, we'll set total value to 0 since we don't have reliable price data
$totalValue = 0;
```

#### **Status Distribution**
```php
$statusDistribution = DB::table('order_list')
    ->select('status', DB::raw('count(*) as count'))
    ->where('lokasi_id', $userLocationId)
    ->groupBy('status')
    ->pluck('count', 'status')
    ->toArray();

// Process labels for chart
$chartData = [
    'status' => [
        'labels' => array_map(function($status) {
            return ucfirst(str_replace('_', ' ', $status));
        }, array_keys($statusDistribution)),
        'data' => array_values($statusDistribution),
        'colors' => ['#28a745', '#ffc107', '#17a2b8', '#6c757d', '#dc3545']
    ],
    // ... other chart data
];
```

#### **Monthly Trend**
```php
$monthlyTrend = DB::table('order_list')
    ->select(
        DB::raw('YEAR(created_at) as year'),
        DB::raw('MONTH(created_at) as month'),
        DB::raw('count(*) as count')
    )
    ->where('lokasi_id', $userLocationId)
    ->where('created_at', '>=', $now->copy()->subMonths(12))
    ->groupBy('year', 'month')
    ->orderBy('year', 'asc')
    ->orderBy('month', 'asc')
    ->get();
```

### 2. Performance Optimizations

#### **Query Optimization**
- Menggunakan `byLokasi()` scope untuk filter lokasi
- Eager loading untuk relationships
- Indexed queries untuk date ranges
- Aggregated queries untuk statistics

#### **Caching Strategy**
- Chart data bisa di-cache untuk performance
- Statistics bisa di-cache dengan TTL 1 jam
- Real-time data untuk recent activity

## User Experience Features

### 1. Responsive Design
- **Desktop**: 3-column layout (stats, charts, sidebar)
- **Tablet**: 2-column layout (stats+charts, sidebar)
- **Mobile**: Single column layout

### 2. Interactive Elements
- **Hover Effects**: Cards dan activity items
- **Loading States**: Spinner untuk data loading
- **Smooth Animations**: Transitions dan transforms

### 3. Accessibility
- **ARIA Labels**: Untuk screen readers
- **Keyboard Navigation**: Tab navigation support
- **Color Contrast**: WCAG compliant colors

## Navigation Integration

### 1. Menu Integration
- **Sidebar Menu**: "OL Dashboard" di bawah "Order List"
- **Icon**: Bar Chart 2
- **Permission**: `view_order_list`

### 2. Quick Access
- **Index Page**: Button "Dashboard" di header
- **Breadcrumb**: Home > Order List Dashboard

## Known Issues & Limitations

### 1. Total Value Calculation
- **Issue**: Total value saat ini diset ke 0 karena tidak ada data harga yang reliable di Order List
- **Reason**: Tabel `order_list_detail` tidak memiliki kolom harga
- **Workaround**: Menampilkan "N/A" untuk total value
- **Future Fix**: Bisa diintegrasikan dengan data harga dari Purchase Order atau master data harga

### 2. Data Dependencies
- Dashboard bergantung pada data yang tersedia di database
- Jika tidak ada Order List, beberapa chart akan kosong
- Recent activity dan expiring soon akan kosong jika tidak ada data

### 3. SQL Compatibility
- **Issue**: MySQL `sql_mode=only_full_group_by` compatibility
- **Solution**: Menggunakan raw DB queries untuk GROUP BY operations
- **Impact**: Semua chart dan statistics tetap berfungsi normal

### 4. Blade Template Syntax
- **Issue**: Syntax error pada `@json()` dengan `array_map()` function
- **Solution**: Memindahkan data processing ke controller, bukan di view
- **Impact**: Dashboard tetap berfungsi meskipun data kosong

## Future Enhancements

### 1. Real-time Updates
- WebSocket integration untuk live updates
- Auto-refresh setiap 5 menit
- Push notifications untuk alerts

### 2. Price Integration
- Integrasi dengan master data harga sparepart
- Perhitungan total value yang akurat
- Historical price tracking

### 2. Advanced Filtering
- Date range picker
- Status filter
- Category filter
- Unit filter

### 3. Export Features
- PDF export untuk dashboard
- Excel export untuk data
- Email reports

### 4. Customization
- User preferences untuk chart types
- Custom date ranges
- Saved dashboard layouts

## Monitoring & Analytics

### 1. Performance Monitoring
- Query execution time
- Chart rendering time
- Page load time

### 2. Usage Analytics
- Dashboard access frequency
- Most viewed sections
- User interaction patterns

### 3. Error Tracking
- Chart rendering errors
- Data loading failures
- JavaScript errors

## Security Considerations

### 1. Data Access Control
- Location-based filtering
- Permission-based access
- User role restrictions

### 2. Input Validation
- Date range validation
- Parameter sanitization
- SQL injection prevention

### 3. Output Sanitization
- XSS prevention
- Data encoding
- Safe chart rendering

## Conclusion

Dashboard Order List memberikan overview komprehensif tentang status dan performa Order List dalam sistem WMS. Dengan visualisasi yang informatif dan data yang akurat, dashboard ini membantu user untuk:

- **Monitor Performance**: Melihat trend dan pertumbuhan
- **Identify Issues**: Alert untuk OL yang akan expired
- **Track Activity**: Recent activity dan top performers
- **Make Decisions**: Data-driven decision making

Dashboard ini dirancang dengan fokus pada user experience, performance, dan scalability untuk mendukung operasional WMS yang efisien. 