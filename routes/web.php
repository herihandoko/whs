<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ConfigController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\MasterDataLokasiController;
use App\Http\Controllers\MasterSatuanController;
use App\Http\Controllers\MasterUnitController;
use App\Http\Controllers\MasterMerekController;
use App\Http\Controllers\MasterJenisBarangController;
use App\Http\Controllers\MasterPosisiBarangController;
use App\Http\Controllers\MasterSupplierController;
use App\Http\Controllers\MasterStatusOrderListController;
use App\Http\Controllers\MasterJenisUnitController;
use App\Http\Controllers\MasterBiayaTambahanController;
use App\Http\Controllers\MasterKelompokController;
use App\Http\Controllers\SparepartController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\MasterKaryawanController;
use App\Http\Controllers\MasterJabatanController;
use App\Http\Controllers\PermohonanBarangController;
use App\Http\Controllers\OrderListController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\DocumentationController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DatabaseBackupController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\Api\MerekController;
use App\Http\Controllers\Api\JenisUnitController;
use App\Http\Controllers\Api\LokasiController;
use App\Http\Controllers\Api\KelompokController;
use App\Http\Controllers\Api\BiayaTambahanController;
use App\Http\Controllers\Api\StatusOrderController;
use App\Http\Controllers\Api\SupplierController;
use App\Http\Controllers\ItemGroupController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\DeliveryOrderController;
use App\Http\Controllers\GoodsReceiptController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\FilterController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Redirect root to login if not authenticated, otherwise to home
Route::get('/', function () {
    return auth()->check() ? redirect('/home') : redirect('/login');
});

// Authentication routes with guest middleware
Auth::routes(['register' => false]);

// Test routes for image display (temporary)
Route::get('test/avatar/{id}', [App\Http\Controllers\ProfileController::class, 'getAvatar'])->name('test.avatar');
Route::get('test/signature/{id}', [App\Http\Controllers\ProfileController::class, 'getSignature'])->name('test.signature');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::resource('users', UserController::class);
    Route::resource('roles', RoleController::class);
    Route::post('roles/{role}/assign-locations', [RoleController::class, 'assignLocations'])->name('roles.assign-locations');
    Route::post('roles/{role}/remove-locations', [RoleController::class, 'removeLocations'])->name('roles.remove-locations');
    Route::resource('permissions', PermissionController::class);

    Route::get('lokasi/data', [MasterDataLokasiController::class, 'getData'])->name('lokasi.data');
    Route::resource('lokasi', MasterDataLokasiController::class);

    Route::get('satuan/data', [MasterSatuanController::class, 'getData'])->name('satuan.data');
    Route::resource('satuan', MasterSatuanController::class);

    Route::get('unit/data', [MasterUnitController::class, 'getData'])->name('unit.data');
    Route::resource('unit', MasterUnitController::class);

    Route::resource('merek', MasterMerekController::class);
    Route::resource('jenis-barang', MasterJenisBarangController::class);
    Route::resource('posisi-barang', MasterPosisiBarangController::class);
    Route::resource('supplier', MasterSupplierController::class);

    // Configuration routes
    Route::get('configs', [ConfigController::class, 'index'])->name('configs.index');
    Route::post('configs', [ConfigController::class, 'update'])->name('configs.update');
    Route::get('configs/seed', [ConfigController::class, 'seed'])->name('configs.seed');
    Route::post('configs/generate-sync-token', [ConfigController::class, 'generateSyncToken'])->name('configs.generate-sync-token');
    Route::get('configs/sync-token', [ConfigController::class, 'getSyncToken'])->name('configs.sync-token');

    Route::resource('status-order', MasterStatusOrderListController::class);

    Route::resource('jenis-unit', MasterJenisUnitController::class);

    Route::resource('biaya-tambahan', MasterBiayaTambahanController::class);

    Route::resource('kelompok', MasterKelompokController::class);

    // Sparepart Routes
    Route::resource('sparepart', SparepartController::class);

    // Inventory Routes
    Route::resource('inventory', InventoryController::class);
    Route::post('inventory/{inventory}/add-stock', [InventoryController::class, 'addStock'])->name('inventory.add-stock');
    Route::post('inventory/{inventory}/reduce-stock', [InventoryController::class, 'reduceStock'])->name('inventory.reduce-stock');
    Route::post('inventory/{inventory}/set-stock', [InventoryController::class, 'setStock'])->name('inventory.set-stock');
    Route::post('inventory/{inventory}/update-unit-price', [InventoryController::class, 'updateUnitPrice'])->name('inventory.update-unit-price');
    Route::get('inventory-dashboard', [InventoryController::class, 'dashboard'])->name('inventory.dashboard');
    Route::get('inventory-export', [InventoryController::class, 'export'])->name('inventory.export');

    Route::get('activities', [App\Http\Controllers\ActivityController::class, 'index'])->name('activities.index');

    Route::resource('karyawan', MasterKaryawanController::class);

    // Jabatan Routes
    Route::get('jabatan/data', [MasterJabatanController::class, 'getData'])->name('jabatan.data');
    Route::resource('jabatan', MasterJabatanController::class);

    // Work Order Routes
    Route::get('work-order/{id}/submit', [PermohonanBarangController::class, 'submit'])->name('work-order.submit');
    Route::get('work-order/{id}/approve', [PermohonanBarangController::class, 'approve'])->name('work-order.approve');
    Route::get('work-order/{id}/close', [PermohonanBarangController::class, 'close'])->name('work-order.close');
    Route::post('work-order/{id}/reject', [PermohonanBarangController::class, 'reject'])->name('work-order.reject');
    Route::post('work-order/{id}/cancel', [PermohonanBarangController::class, 'cancel'])->name('work-order.cancel');
    Route::get('work-order/sparepart/data', [PermohonanBarangController::class, 'getSparepartData'])->name('work-order.sparepart.data');
    Route::get('work-order/sparepart/{id}/stock', [PermohonanBarangController::class, 'getSparepartStock'])->name('work-order.sparepart.stock');
    Route::get('work-order/{id}/acknowledge', [App\Http\Controllers\PermohonanBarangController::class, 'acknowledge'])->name('work-order.acknowledge');
    Route::get('work-order/{id}/print', [App\Http\Controllers\PermohonanBarangController::class, 'print'])->name('work-order.print');
    Route::get('work-order/{id}/print-browser', [App\Http\Controllers\PermohonanBarangController::class, 'printBrowser'])->name('work-order.print-browser');
    Route::resource('work-order', PermohonanBarangController::class);

    // Order List Routes
    Route::get('order-list/dashboard', [OrderListController::class, 'dashboard'])->name('order-list.dashboard');
    Route::get('order-list/{id}/close', [OrderListController::class, 'close'])->name('order-list.close');
    Route::get('order-list/{id}/submit', [OrderListController::class, 'submit'])->name('order-list.submit');
    Route::post('order-list/{id}/cancel', [OrderListController::class, 'cancel'])->name('order-list.cancel');
    Route::get('order-list/{id}/check-revision-eligibility', [OrderListController::class, 'checkRevisionEligibility'])->name('order-list.check-revision-eligibility');
    Route::get('order-list/{id}/revision-form', [OrderListController::class, 'showRevisionForm'])->name('order-list.revision-form');
    Route::get('order-list/{id}/revision-history', [OrderListController::class, 'showRevisionHistory'])->name('order-list.revision-history');
    Route::post('order-list/{id}/request-revision', [OrderListController::class, 'requestRevision'])->name('order-list.request-revision');
    Route::post('order-list/{id}/process-revision', [OrderListController::class, 'processRevision'])->name('order-list.process-revision');
    Route::post('order-list/{id}/add-po-info', [OrderListController::class, 'addPoInfo'])->name('order-list.add-po-info');
    Route::get('order-list/work-orders-by-unit', [OrderListController::class, 'getWorkOrdersByUnit'])->name('order-list.work-orders-by-unit');
    Route::get('order-list/work-order-items', [OrderListController::class, 'getWorkOrderItems'])->name('order-list.work-order-items');
    Route::get('order-list/search-work-orders', [OrderListController::class, 'searchWorkOrders'])->name('order-list.search-work-orders');
    Route::get('order-list/sparepart/data', [OrderListController::class, 'getSparepartData'])->name('order-list.sparepart.data');
    Route::get('order-list/sparepart/details', [OrderListController::class, 'getSparepartDetails'])->name('order-list.sparepart.details');
    Route::get('order-list/sparepart/check-exists', [OrderListController::class, 'checkSparepartExists'])->name('order-list.sparepart.check-exists');
    Route::get('order-list/{id}/items', [OrderListController::class, 'getItems'])->name('order-list.items');
    Route::get('order-list/{id}/print', [OrderListController::class, 'print'])->name('order-list.print');
    Route::get('order-list/{id}/print-browser', [OrderListController::class, 'printBrowser'])->name('order-list.print-browser');
    Route::resource('order-list', OrderListController::class);

    // Purchase Order Routes
    Route::get('purchase-order/dashboard', [PurchaseOrderController::class, 'dashboard'])->name('purchase-order.dashboard');
    Route::post('purchase-order/bulk-submit', [PurchaseOrderController::class, 'bulkSubmit'])->name('purchase-order.bulk-submit');
    Route::post('purchase-order/bulk-approve', [PurchaseOrderController::class, 'bulkApprove'])->name('purchase-order.bulk-approve');
    Route::post('purchase-order/bulk-process', [PurchaseOrderController::class, 'bulkProcess'])->name('purchase-order.bulk-process');
    Route::get('purchase-order/view', [PurchaseOrderController::class, 'viewFromOrderList'])->name('purchase-order.view-from-ol');
    Route::post('purchase-order/{purchase_order}/submit', [PurchaseOrderController::class, 'submit'])->name('purchase-order.submit');
    Route::post('purchase-order/{purchase_order}/acknowledge', [PurchaseOrderController::class, 'acknowledge'])->name('purchase-order.acknowledge');
    Route::post('purchase-order/{purchase_order}/approve', [PurchaseOrderController::class, 'approve'])->name('purchase-order.approve');
    Route::post('purchase-order/{purchase_order}/reject', [PurchaseOrderController::class, 'reject'])->name('purchase-order.reject');
    Route::post('purchase-order/{purchase_order}/process', [PurchaseOrderController::class, 'process'])->name('purchase-order.process');
    Route::post('purchase-order/{purchase_order}/close', [PurchaseOrderController::class, 'close'])->name('purchase-order.close');
    Route::post('purchase-order/{purchase_order}/cancel', [PurchaseOrderController::class, 'cancel'])->name('purchase-order.cancel');
Route::get('purchase-order/{purchase_order}/check-revision-eligibility', [PurchaseOrderController::class, 'checkRevisionEligibility'])->name('purchase-order.check-revision-eligibility');
Route::get('purchase-order/{purchase_order}/revision-form', [PurchaseOrderController::class, 'showRevisionForm'])->name('purchase-order.revision-form');
Route::post('purchase-order/{purchase_order}/create-revision', [PurchaseOrderController::class, 'createRevision'])->name('purchase-order.create-revision');
Route::get('purchase-order/{purchase_order}/revision-history', [PurchaseOrderController::class, 'revisionHistory'])->name('purchase-order.revision-history');
Route::get('purchase-order/{id}/print', [PurchaseOrderController::class, 'print'])->name('purchase-order.print');
Route::get('purchase-order/{id}/print-browser', [PurchaseOrderController::class, 'printBrowser'])->name('purchase-order.print-browser');
    Route::get('purchase-order/sparepart/{id}/info', [PurchaseOrderController::class, 'getSparepartInfo'])->name('purchase-order.sparepart.info');
    Route::get('purchase-order/order-list/{id}/items', [PurchaseOrderController::class, 'getOrderListItems'])->name('purchase-order.order-list.items');
    Route::get('purchase-order/sparepart/data', [PurchaseOrderController::class, 'getSparepartData'])->name('purchase-order.sparepart.data');
    Route::get('purchase-order/search-order-lists', [PurchaseOrderController::class, 'searchOrderLists'])->name('purchase-order.search-order-lists');
    Route::resource('purchase-order', PurchaseOrderController::class);

    // Delivery Order Routes
    Route::post('delivery-order/{delivery_order}/submit', [DeliveryOrderController::class, 'submit'])->name('delivery-order.submit');
    Route::post('delivery-order/{delivery_order}/acknowledge', [DeliveryOrderController::class, 'acknowledge'])->name('delivery-order.acknowledge');
    Route::post('delivery-order/{delivery_order}/approve', [DeliveryOrderController::class, 'approve'])->name('delivery-order.approve');
    Route::post('delivery-order/{delivery_order}/reject', [DeliveryOrderController::class, 'reject'])->name('delivery-order.reject');
    Route::post('delivery-order/{delivery_order}/in-transit', [DeliveryOrderController::class, 'inTransit'])->name('delivery-order.in-transit');
    Route::post('delivery-order/{delivery_order}/deliver', [DeliveryOrderController::class, 'deliver'])->name('delivery-order.deliver');
    Route::post('delivery-order/{delivery_order}/receive', [DeliveryOrderController::class, 'receive'])->name('delivery-order.receive');
    Route::post('delivery-order/{delivery_order}/close', [DeliveryOrderController::class, 'close'])->name('delivery-order.close');
    Route::post('delivery-order/{delivery_order}/cancel', [DeliveryOrderController::class, 'cancel'])->name('delivery-order.cancel');
    Route::get('delivery-order/po/{id}/details', [DeliveryOrderController::class, 'getPODetails'])->name('delivery-order.po.details');
Route::get('delivery-order/ol/{id}/details', [DeliveryOrderController::class, 'getOLDetails'])->name('delivery-order.ol.details');
    Route::get('delivery-order/{delivery_order}/check-revision-eligibility', [DeliveryOrderController::class, 'checkRevisionEligibility'])->name('delivery-order.check-revision-eligibility');
    Route::get('delivery-order/{id}/print', [DeliveryOrderController::class, 'print'])->name('delivery-order.print');
    Route::get('delivery-order/{id}/print-browser', [DeliveryOrderController::class, 'printBrowser'])->name('delivery-order.print-browser');
    Route::resource('delivery-order', DeliveryOrderController::class);

    // Dashboard Analytics routes
    Route::get('dashboard-analytics', [App\Http\Controllers\DashboardAnalyticsController::class, 'index'])->name('dashboard-analytics.index');
    Route::get('dashboard-analytics/chart-data', [App\Http\Controllers\DashboardAnalyticsController::class, 'getChartData'])->name('dashboard-analytics.chart-data');

    // Goods Receipt Routes
    Route::post('goods-receipt/{goods_receipt}/submit', [GoodsReceiptController::class, 'submit'])->name('goods-receipt.submit');
    Route::post('goods-receipt/{goods_receipt}/cancel', [GoodsReceiptController::class, 'cancel'])->name('goods-receipt.cancel');
    Route::get('goods-receipt/{goods_receipt}/revision-form', [GoodsReceiptController::class, 'showRevisionForm'])->name('goods-receipt.revision-form');
    Route::post('goods-receipt/{goods_receipt}/revision', [GoodsReceiptController::class, 'createRevision'])->name('goods-receipt.revision');
    Route::get('goods-receipt/po/{id}/details', [GoodsReceiptController::class, 'getPODetails'])->name('goods-receipt.po.details');
    Route::get('goods-receipt/do/{id}/details', [GoodsReceiptController::class, 'getDODetails'])->name('goods-receipt.do.details');
    Route::get('goods-receipt/search-po', [GoodsReceiptController::class, 'searchPO'])->name('goods-receipt.search-po');
    Route::resource('goods-receipt', GoodsReceiptController::class);

    // Purchase Invoice Routes
    Route::post('purchase-invoice/{purchase_invoice}/submit', [App\Http\Controllers\PurchaseInvoiceController::class, 'submit'])->name('purchase-invoice.submit');
    Route::post('purchase-invoice/{purchase_invoice}/acknowledge', [App\Http\Controllers\PurchaseInvoiceController::class, 'acknowledge'])->name('purchase-invoice.acknowledge');
    Route::post('purchase-invoice/{purchase_invoice}/approve', [App\Http\Controllers\PurchaseInvoiceController::class, 'approve'])->name('purchase-invoice.approve');
    Route::post('purchase-invoice/{purchase_invoice}/reject', [App\Http\Controllers\PurchaseInvoiceController::class, 'reject'])->name('purchase-invoice.reject');
    Route::post('purchase-invoice/{purchase_invoice}/pay', [App\Http\Controllers\PurchaseInvoiceController::class, 'pay'])->name('purchase-invoice.pay');
    Route::post('purchase-invoice/{purchase_invoice}/cancel', [App\Http\Controllers\PurchaseInvoiceController::class, 'cancel'])->name('purchase-invoice.cancel');
    Route::get('purchase-invoice/{purchase_invoice}/print', [App\Http\Controllers\PurchaseInvoiceController::class, 'print'])->name('purchase-invoice.print');
    Route::get('purchase-invoice/{purchase_invoice}/print-browser', [App\Http\Controllers\PurchaseInvoiceController::class, 'printBrowser'])->name('purchase-invoice.print-browser');
    Route::get('purchase-invoice/get-po-details/{id}', [App\Http\Controllers\PurchaseInvoiceController::class, 'getPODetails'])->name('purchase-invoice.get-po-details');
Route::resource('purchase-invoice', App\Http\Controllers\PurchaseInvoiceController::class);

// Stock Opname Routes
Route::post('stock-opname/{stockOpname}/start', [App\Http\Controllers\StockOpnameController::class, 'start'])->name('stock-opname.start');
Route::post('stock-opname/{stockOpname}/complete', [App\Http\Controllers\StockOpnameController::class, 'complete'])->name('stock-opname.complete');
Route::post('stock-opname/{stockOpname}/cancel', [App\Http\Controllers\StockOpnameController::class, 'cancel'])->name('stock-opname.cancel');
Route::post('stock-opname/{stockOpname}/approve', [App\Http\Controllers\StockOpnameController::class, 'approve'])->name('stock-opname.approve');
Route::post('stock-opname-detail/{detail}/update-physical-quantity', [App\Http\Controllers\StockOpnameController::class, 'updatePhysicalQuantity'])->name('stock-opname.update-physical-quantity');
Route::post('stock-opname-detail/{detail}/apply-adjustment', [App\Http\Controllers\StockOpnameController::class, 'applyAdjustment'])->name('stock-opname.apply-adjustment');
Route::post('stock-opname-detail/{detail}/verify', [App\Http\Controllers\StockOpnameController::class, 'verifyDetail'])->name('stock-opname.verify-detail');
Route::post('stock-opname/{stockOpname}/add-item', [App\Http\Controllers\StockOpnameController::class, 'addItem'])->name('stock-opname.add-item');
Route::get('stock-opname/{stockOpname}/print', [App\Http\Controllers\StockOpnameController::class, 'print'])->name('stock-opname.print');
Route::get('stock-opname/{stockOpname}/print-browser', [App\Http\Controllers\StockOpnameController::class, 'printBrowser'])->name('stock-opname.print-browser');
Route::resource('stock-opname', App\Http\Controllers\StockOpnameController::class);
Route::resource('stock-management', App\Http\Controllers\StockManagementController::class);

    // Documentation Routes
    Route::get('documentation', [DocumentationController::class, 'index'])->name('documentation.index');
    Route::get('documentation/{filename}', [DocumentationController::class, 'show'])->name('documentation.show');
    Route::get('documentation/{filename}/download', [DocumentationController::class, 'download'])->name('documentation.download');

    // Notification Routes
    Route::get('notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::get('notifications/unread-count', [App\Http\Controllers\NotificationController::class, 'getUnreadCount'])->name('notifications.unread-count');
    Route::get('notifications/recent', [App\Http\Controllers\NotificationController::class, 'getRecent'])->name('notifications.recent');
    Route::post('notifications/{id}/mark-as-read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.mark-as-read');
    Route::post('notifications/mark-all-as-read', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-as-read');

    // Impersonate Routes
    Route::middleware(['role:super-admin'])->group(function () {
        Route::get('/impersonate/{user}', [App\Http\Controllers\UserController::class, 'impersonate'])->name('users.impersonate');
    });

    // Test route for impersonate without middleware (temporary)
    Route::get('/test-impersonate/{user}', [App\Http\Controllers\UserController::class, 'impersonate'])->name('users.impersonate.test');

    // Test route for debugging
    Route::get('/test-impersonate', function() {
        return response()->json([
            'session_impersonate' => session('impersonate'),
            'user_id' => auth()->id(),
            'user_name' => auth()->user()->name,
            'user_roles' => auth()->user()->roles->pluck('name'),
            'has_impersonate_session' => session()->has('impersonate')
        ]);
    })->name('test.impersonate');

    Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::get('profile/avatar/{id}', [ProfileController::class, 'getAvatar'])->name('profile.avatar');
    Route::get('profile/signature/{id}', [ProfileController::class, 'getSignature'])->name('profile.signature');

    // View Environment Variables
    Route::get('view-env', function() {
        $envPath = base_path('.env');
        
        if (!file_exists($envPath)) {
            return response()->json([
                'error' => 'File .env tidak ditemukan',
                'path' => $envPath
            ], 404);
        }

        $envContent = file_get_contents($envPath);
        $lines = explode("\n", $envContent);
        
        $envVars = [];
        foreach ($lines as $line) {
            $line = trim($line);
            
            // Skip empty lines and comments
            if (empty($line) || strpos($line, '#') === 0) {
                continue;
            }
            
            // Parse KEY=VALUE format
            if (strpos($line, '=') !== false) {
                list($key, $value) = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value);
                
                // Remove quotes if present
                $value = trim($value, '"\'');
                
                $envVars[$key] = $value;
            }
        }
        
        // Return HTML view
        return view('view-env', ['envVars' => $envVars]);
    })->name('view-env');

    // Brand Routes
    Route::resource('brand', BrandController::class);

    // Item Groups Routes
    Route::resource('item-groups', ItemGroupController::class);

    // Global Filters (shared across pages)
    Route::get('filters/spareparts', [FilterController::class, 'spareparts'])->name('filters.spareparts');

    // Stock Out Routes
    Route::get('stock-outs/search-spareparts', [StockOutController::class, 'searchSpareparts'])->name('stock-outs.search-spareparts');
    Route::get('stock-outs/sparepart-list/{kelompokId}', [StockOutController::class, 'sparepartList']);
    Route::get('stock-outs/work-order/{id}/details', [StockOutController::class, 'getWODetails'])->name('stock-outs.wo.details');
    Route::post('stock-outs/{stockOut}/submit', [StockOutController::class, 'submit'])->name('stock-outs.submit');
    Route::post('stock-outs/{stockOut}/cancel', [StockOutController::class, 'cancel'])->name('stock-outs.cancel');
    Route::resource('stock-outs', StockOutController::class);

    // Inquiry Routes
Route::resource('inquiry', InquiryController::class);
Route::post('inquiry/order-lists-by-supplier', [InquiryController::class, 'getOrderListsBySupplier'])->name('inquiry.order-lists-by-supplier');
Route::get('inquiry-api/available-order-lists', [InquiryController::class, 'getAvailableOrderLists'])->name('inquiry.available-order-lists');
Route::post('inquiry-api/order-list-items', [InquiryController::class, 'getOrderListItems'])->name('inquiry.order-list-items');
Route::get('inquiry-api/available-spareparts', [InquiryController::class, 'getAvailableSpareparts'])->name('inquiry.available-spareparts');
Route::get('inquiry/{id}/print', [InquiryController::class, 'print'])->name('inquiry.print');
Route::get('inquiry/{id}/print-browser', [InquiryController::class, 'printBrowser'])->name('inquiry.print-browser');
Route::post('inquiry/{inquiry}/supplier/{supplier}/feedback', [App\Http\Controllers\InquiryController::class, 'supplierFeedback'])->name('inquiry.supplier-feedback');
Route::get('inquiry/{id}/print-feedback', [InquiryController::class, 'printFeedback'])->name('inquiry.print-feedback');

// Number Format Example Routes
Route::prefix('format-example')->name('format-example.')->group(function () {
    Route::get('/', [App\Http\Controllers\ExampleFormatController::class, 'index'])->name('index');
    Route::get('/parse-form', [App\Http\Controllers\ExampleFormatController::class, 'showParseForm'])->name('parse-form');
    Route::post('/parse', [App\Http\Controllers\ExampleFormatController::class, 'parseNumbers'])->name('parse');
    Route::get('/multiple', [App\Http\Controllers\ExampleFormatController::class, 'multipleFormat'])->name('multiple');
    Route::get('/config', [App\Http\Controllers\ExampleFormatController::class, 'showConfig'])->name('config');

    // API routes for AJAX calls
    Route::post('/api/format', [App\Http\Controllers\ExampleFormatController::class, 'apiFormat'])->name('api.format');
    Route::post('/api/parse', [App\Http\Controllers\ExampleFormatController::class, 'apiParse'])->name('api.parse');
});

// Test route for debugging inquiry API without auth - OUTSIDE middleware group
Route::get('test-inquiry-api-no-auth', function() {
    $orderLists = \App\Models\OrderList::whereIn('status', ['draft', 'processed_to_po', 'outstanding_po'])
                                      ->whereNotIn('status', ['closed', 'cancelled'])
                                      ->with(['lokasi', 'details.sparepart.supplier'])
                                      ->orderByDesc('created_at')
                                      ->get();

    return response()->json([
        'order_lists_count' => $orderLists->count(),
        'order_lists' => $orderLists->map(function($ol) {
            return [
                'id' => $ol->id,
                'nomor_ol' => $ol->nomor_ol,
                'status' => $ol->status,
                'lokasi_id' => $ol->lokasi_id,
                'lokasi_nama' => $ol->lokasi ? $ol->lokasi->lokasi_nama : 'N/A',
                'details_count' => $ol->details->count()
            ];
        })
    ]);
})->name('test.inquiry.api.no.auth');

// Test route for debugging authentication - OUTSIDE middleware group
Route::get('test-auth', function() {
    return response()->json([
        'authenticated' => Auth::check(),
        'user' => Auth::user() ? [
            'id' => Auth::user()->id,
            'name' => Auth::user()->name,
            'lokasi_id' => Auth::user()->id_lokasi
        ] : null,
        'session_id' => session()->getId(),
        'timestamp' => now()
    ]);
})->name('test.auth');
});

// Impersonate leave routes - completely outside any middleware groups
Route::get('/impersonate/leave', [App\Http\Controllers\UserController::class, 'leaveImpersonate'])
    ->middleware('auth')
    ->name('users.leaveImpersonate');

// Test route for impersonate leave - completely bypass all middleware
Route::get('/impersonate/leave-test', [App\Http\Controllers\UserController::class, 'leaveImpersonateTest'])
    ->name('users.leaveImpersonateTest');

// Alternative route with different path to avoid any conflicts
Route::get('/switch-back-admin', [App\Http\Controllers\UserController::class, 'leaveImpersonate'])
    ->middleware('auth')
    ->name('users.switchBackAdmin');

// Database Backup Routes
Route::middleware(['auth'])->group(function () {
    Route::get('database-backup', [\App\Http\Controllers\DatabaseBackupController::class, 'index'])->name('database-backup.index');
    Route::post('database-backup/create', [\App\Http\Controllers\DatabaseBackupController::class, 'createBackup'])->name('database-backup.create');
    Route::delete('database-backup/delete/{filename}', [\App\Http\Controllers\DatabaseBackupController::class, 'deleteBackup'])->name('database-backup.delete');
    Route::get('database-backup/download/{filename}', [\App\Http\Controllers\DatabaseBackupController::class, 'downloadBackup'])->name('database-backup.download');
    Route::get('database-backup/export-structure', [\App\Http\Controllers\DatabaseBackupController::class, 'exportStructure'])->name('database-backup.export-structure');
    Route::post('database-backup/import-structure', [\App\Http\Controllers\DatabaseBackupController::class, 'importStructure'])->name('database-backup.import-structure');
    Route::post('database-backup/restore', [\App\Http\Controllers\DatabaseBackupController::class, 'restoreBackup'])->name('database-backup.restore');
});

// Test route tanpa authentication
Route::get('test-backup', function() {
    return view('test-backup');
})->name('test-backup');

// Test backup route tanpa CSRF
Route::post('test-backup-create', function() {
    try {
        $type = request('type', 'structure');
        $description = request('description', 'Test backup');

        $timestamp = \Carbon\Carbon::now()->format('Y-m-d_H-i-s');
        $filename = "wms_backup_{$type}_{$timestamp}.sql";

        $backupPath = storage_path('app/backups');
        if (!file_exists($backupPath)) {
            mkdir($backupPath, 0755, true);
        }

        $fullPath = $backupPath . '/' . $filename;

        // Get database configuration
        $database = config('database.connections.mysql.database');
        $username = config('database.connections.mysql.username');
        $password = config('database.connections.mysql.password');
        $host = config('database.connections.mysql.host');
        $port = config('database.connections.mysql.port');

        // Build mysqldump command
        $command = "/usr/local/mysql/bin/mysqldump";
        $command .= " --host={$host}";
        $command .= " --port={$port}";
        $command .= " --user={$username}";
        if ($password) {
            $command .= " --password={$password}";
        }

        // Add type-specific options
        if ($type === 'structure') {
            $command .= " --no-data"; // Structure only
        } elseif ($type === 'data') {
            $command .= " --no-create-info"; // Data only
        }
        // For 'full', no additional options needed

        $command .= " --single-transaction";
        $command .= " --routines";
        $command .= " --triggers";
        $command .= " --events";
        $command .= " {$database} > {$fullPath}";

        // Debug info
        $debug = [
            'command' => $command,
            'backup_path' => $backupPath,
            'full_path' => $fullPath,
            'database' => $database,
            'username' => $username,
            'host' => $host,
            'port' => $port,
            'has_password' => !empty($password)
        ];

        // Execute backup command
        $output = [];
        $returnCode = 0;
        exec($command . " 2>&1", $output, $returnCode);

        if ($returnCode !== 0) {
            return response()->json([
                'success' => false,
                'message' => 'Backup failed: ' . implode("\n", $output),
                'debug' => $debug,
                'return_code' => $returnCode,
                'output' => $output
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => "Backup created successfully: {$filename}",
            'filename' => $filename,
            'size' => filesize($fullPath),
            'debug' => $debug
        ]);

    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => 'Backup failed: ' . $e->getMessage()]);
    }
})->name('test-backup-create');

// Reports Routes
Route::prefix('reports')->name('reports.')->group(function () {
    Route::get('/mutasi-stock', [ReportController::class, 'mutasiStock'])->name('mutasi-stock');
    Route::get('/mutasi-pembelian', [ReportController::class, 'mutasiPembelian'])->middleware('permission:view_mutasi_pembelian')->name('mutasi-pembelian');
    Route::get('/rekap-pengeluaran-unit', [ReportController::class, 'rekapPengeluaranUnit'])->name('rekap-pengeluaran-unit');
    Route::get('/detail-pengeluaran-unit', [ReportController::class, 'detailPengeluaranUnit'])->name('detail-pengeluaran-unit');
    Route::get('/rekap-supplier', [ReportController::class, 'rekapSupplier'])->name('rekap-supplier');
    Route::get('/detail-supplier', [ReportController::class, 'detailSupplier'])->name('detail-supplier');

    // Print routes
    Route::get('/mutasi-stock/print', [ReportController::class, 'printMutasiStock'])->name('mutasi-stock.print');
    Route::get('/mutasi-pembelian/print', [ReportController::class, 'printMutasiPembelian'])->middleware('permission:view_mutasi_pembelian')->name('mutasi-pembelian.print');
    Route::get('/rekap-pengeluaran-unit/print', [ReportController::class, 'printRekapPengeluaranUnit'])->name('rekap-pengeluaran-unit.print');
    Route::get('/detail-pengeluaran-unit/print', [ReportController::class, 'printDetailPengeluaranUnit'])->name('detail-pengeluaran-unit.print');
    Route::get('/rekap-supplier/print', [ReportController::class, 'printRekapSupplier'])->name('rekap-supplier.print');
    Route::get('/detail-supplier/print', [ReportController::class, 'printDetailSupplier'])->name('detail-supplier.print');

    // Autocomplete for reports
    Route::get('/autocomplete', [ReportController::class, 'autocomplete'])->name('autocomplete');
});

// Autocomplete API Routes
Route::prefix('api/autocomplete')->group(function () {
    Route::get('/merek/search', [MerekController::class, 'search'])->name('api.merek.search');
    Route::get('/jenis-unit/search', [JenisUnitController::class, 'search'])->name('api.jenis-unit.search');
    Route::get('/lokasi/search', [LokasiController::class, 'search'])->name('api.lokasi.search');
    Route::get('/kelompok/search', [KelompokController::class, 'search'])->name('api.kelompok.search');
    Route::get('/biaya-tambahan/search', [BiayaTambahanController::class, 'search'])->name('api.biaya-tambahan.search');
    Route::get('/status-order/search', [StatusOrderController::class, 'search'])->name('api.status-order.search');
    Route::get('/supplier/search', [SupplierController::class, 'search'])->name('api.supplier.search');
});
