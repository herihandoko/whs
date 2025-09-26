<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Inventory;
use App\Models\GoodsReceipt;
use App\Models\GoodsReceiptDetail;
use App\Models\StockOut;
use App\Models\StockOutItem;
use App\Models\OrderList;
use App\Models\OrderListDetail;
use App\Models\StockOpname;
use App\Models\StockOpnameDetail;
use App\Models\Sparepart;
use App\Models\MasterUnit;
use App\Models\MasterJenisUnit;
use App\Models\MasterDataLokasi;
use App\Services\LocationAccessService;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Spatie\Permission\Traits\HasRoles;

class ReportController extends Controller
{
    use HasRoles;

    protected $locationService;

    public function __construct(LocationAccessService $locationService)
    {
        $this->locationService = $locationService;
        $this->middleware('permission:view_reports');
    }

    /**
     * Stock Mutation Report
     */
    public function mutasiStock(Request $request)
    {
        // Get accessible locations
        $lokasi = $this->locationService->getAccessibleLocations();

        // Get filter parameters
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        $lokasiId = $request->get('lokasi_id');
        $sparepartId = $request->get('sparepart_id');
        $search = $request->get('search');

        // Build query for stock mutation
        $query = DB::table('inventory as i')
            ->leftJoin('master_sparepart as s', 'i.sparepart_id', '=', 's.id')
            ->leftJoin('master_data_lokasi as l', 'i.lokasi_id', '=', 'l.id')
            ->select([
                'i.id',
                'i.sparepart_id',
                's.nomor_part',
                's.nama_part',
                'i.lokasi_id',
                'l.lokasi_nama',
                'i.quantity as stock_akhir',
                'i.unit'
            ]);

        // Apply filters
        if ($lokasiId) {
            $query->where('i.lokasi_id', $lokasiId);
        } elseif (!Auth::user()->hasRole('super-admin')) {
            $query->where('i.lokasi_id', Auth::user()->id_lokasi);
        }

        if ($sparepartId) {
            $query->where('i.sparepart_id', $sparepartId);
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('s.nomor_part', 'like', "%{$search}%")
                  ->orWhere('s.nama_part', 'like', "%{$search}%");
            });
        }

        $inventoryItems = $query->get();

        // Calculate stock movements for each item
        foreach ($inventoryItems as $item) {
            // Stock awal (sebelum periode)
            $item->stock_awal = $this->getStockAwal($item->sparepart_id, $item->lokasi_id, $startDate);

            // Stock masuk (dalam periode)
            $item->stock_masuk = $this->getStockMasuk($item->sparepart_id, $item->lokasi_id, $startDate, $endDate);

            // Stock keluar (dalam periode)
            $item->stock_keluar = $this->getStockKeluar($item->sparepart_id, $item->lokasi_id, $startDate, $endDate);

            // Adjustment (dalam periode)
            $item->adjustment = $this->getAdjustment($item->sparepart_id, $item->lokasi_id, $startDate, $endDate);

            // Stock akhir (setelah periode)
            $item->stock_akhir_calculated = $item->stock_awal + $item->stock_masuk - $item->stock_keluar + $item->adjustment;
        }

        // Get spareparts for filter
        $spareparts = Sparepart::orderBy('nama_part')->get();

        return view('reports.mutasi-stock', compact(
            'inventoryItems',
            'lokasi',
            'spareparts',
            'startDate',
            'endDate',
            'lokasiId',
            'sparepartId',
            'search'
        ));
    }

    /**
     * Unit Expenditure Summary Report
     */
    public function rekapPengeluaranUnit(Request $request)
    {
        // Get accessible locations
        $lokasi = $this->locationService->getAccessibleLocations();

        // Get filter parameters
        $startDate = $request->get('start_date', Carbon::now()->subDays(90)->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
        $lokasiId = $request->get('lokasi_id');
        $unitId = $request->get('unit_id');
        $jenisUnitId = $request->get('jenis_unit_id');
        $kodeUnit = $request->get('kode_unit');
        $namaUnit = $request->get('nama_unit');
        $serialNumber = $request->get('serial_number');

        // Get user location for filtering
        $userLocation = Auth::user()->id_lokasi;
        $targetLocation = $lokasiId ?: $userLocation;

        // Build Order List query with all filters applied
        $orderListQuery = DB::table('order_list as ol')
            ->join('order_list_detail as old', 'ol.id', '=', 'old.order_list_id')
            ->join('master_sparepart as s', 'old.sparepart_id', '=', 's.id')
            ->join('master_data_lokasi as l', 'ol.lokasi_id', '=', 'l.id')
            ->leftJoin('master_unit as mu', DB::raw('ol.unit_code COLLATE utf8mb4_unicode_ci'), '=', DB::raw('mu.kode_unit COLLATE utf8mb4_unicode_ci'))
            ->leftJoin('master_jenis_unit as mju', 'mu.id_jenis_unit', '=', 'mju.id')
            ->leftJoin('purchase_order_order_list as pool', 'ol.id', '=', 'pool.order_list_id')
            ->leftJoin('purchase_orders as po', 'pool.purchase_order_id', '=', 'po.id')
            ->whereBetween('ol.tanggal_ol', [$startDate, $endDate])
            ->whereNotNull('po.id')
            ->where('ol.lokasi_id', $targetLocation);

        // Apply additional filters to Order List
        if ($unitId) {
            $orderListQuery->where(DB::raw('ol.unit_code COLLATE utf8mb4_unicode_ci'), $unitId);
        }
        if ($jenisUnitId) {
            $orderListQuery->where('mu.id_jenis_unit', $jenisUnitId);
        }
        if ($kodeUnit) {
            $orderListQuery->where('ol.unit_code', 'like', "%{$kodeUnit}%");
        }
        if ($namaUnit) {
            $orderListQuery->where('ol.unit_name', 'like', "%{$namaUnit}%");
        }
        if ($serialNumber) {
            $orderListQuery->where('ol.serial_number', 'like', "%{$serialNumber}%");
        }

        $orderListQuery->select([
            DB::raw('CAST(ol.unit_code AS CHAR) as kode_unit'),
            DB::raw('CAST(ol.unit_name AS CHAR) as nama_unit'),
            DB::raw('CAST(ol.serial_number AS CHAR) as serial_number'),
            DB::raw('CAST(l.lokasi_nama AS CHAR) as lokasi_nama'),
            DB::raw('CAST(mju.nama AS CHAR) as jenis_unit'),
            DB::raw('COUNT(DISTINCT ol.id) as jumlah_transaksi'),
            DB::raw('SUM(old.jumlah_permintaan) as total_quantity'),
            DB::raw('SUM(DISTINCT COALESCE((SELECT pod2.unit_price FROM purchase_order_details pod2 JOIN purchase_orders po2 ON pod2.purchase_order_id = po2.id JOIN purchase_order_order_list pool2 ON po2.id = pool2.purchase_order_id WHERE pool2.order_list_id = ol.id AND pod2.sparepart_id = old.sparepart_id LIMIT 1), 0) * old.jumlah_permintaan) as total_value'),
            DB::raw('COUNT(DISTINCT po.id) as jumlah_po'),
            DB::raw('GROUP_CONCAT(DISTINCT po.nomor_po SEPARATOR ", ") as nomor_pos'),
            DB::raw("'order_list' as source_type")
        ])
        ->groupBy('ol.unit_code', 'ol.unit_name', 'ol.serial_number', 'l.lokasi_nama', 'mju.nama');

        // Build StockOut query with all filters applied
        $stockOutQuery = DB::table('stock_outs as so')
            ->join('stock_out_items as soi', 'so.id', '=', 'soi.stock_out_id')
            ->join('master_sparepart as s', 'soi.sparepart_id', '=', 's.id')
            ->join('master_data_lokasi as l', 'so.lokasi_id', '=', 'l.id')
            ->leftJoin('master_unit as mu', 'so.unit_id', '=', 'mu.id')
            ->leftJoin('master_jenis_unit as mju', 'mu.id_jenis_unit', '=', 'mju.id')
            ->whereBetween('so.tanggal', [$startDate, $endDate])
            ->where('so.status', 'approved');

        // Apply location filter only if targetLocation is set
        if ($targetLocation) {
            $stockOutQuery->where('so.lokasi_id', $targetLocation);
        }

        // Apply additional filters to StockOut
        if ($unitId) {
            $stockOutQuery->where('mu.id', $unitId);
        }
        if ($jenisUnitId) {
            $stockOutQuery->where('mu.id_jenis_unit', $jenisUnitId);
        }
        if ($kodeUnit) {
            $stockOutQuery->where('mu.kode_unit', 'like', "%{$kodeUnit}%");
        }
        if ($namaUnit) {
            $stockOutQuery->where('mu.nama_unit', 'like', "%{$namaUnit}%");
        }
        // StockOut doesn't have serial_number, so we skip this filter

        $stockOutQuery->select([
            DB::raw('CAST(mu.kode_unit AS CHAR) as kode_unit'),
            DB::raw('CAST(mu.nama_unit AS CHAR) as nama_unit'),
            DB::raw('CAST(NULL AS CHAR) as serial_number'),
            DB::raw('CAST(l.lokasi_nama AS CHAR) as lokasi_nama'),
            DB::raw('CAST(mju.nama AS CHAR) as jenis_unit'),
            DB::raw('COUNT(DISTINCT so.id) as jumlah_transaksi'),
            DB::raw('SUM(soi.qty) as total_quantity'),
            DB::raw('SUM(soi.qty * COALESCE(s.unit_price, 0)) as total_value'),
            DB::raw('0 as jumlah_po'),
            DB::raw('GROUP_CONCAT(DISTINCT so.nomor_barang_keluar SEPARATOR ", ") as nomor_pos'),
            DB::raw("'stock_out' as source_type")
        ])
        ->groupBy('mu.kode_unit', 'mu.nama_unit', 'l.lokasi_nama', 'mju.nama');

        // Only use StockOut query for unit expenditures (no Order List)
        $unitExpenditures = $stockOutQuery->get();

        // Get units for filter
        $units = MasterUnit::orderBy('nama_unit')->get();

        // Get jenis units for filter
        $jenisUnits = \App\Models\MasterJenisUnit::orderBy('nama')->get();

        // Get initial data for autocomplete
        $initialKodeUnits = DB::table('order_list')
            ->whereNotNull('unit_code')
            ->distinct()
            ->pluck('unit_code')
            ->take(10)
            ->toArray();

        $initialNamaUnits = DB::table('order_list')
            ->whereNotNull('unit_name')
            ->distinct()
            ->pluck('unit_name')
            ->take(10)
            ->toArray();

        $initialSerialNumbers = DB::table('order_list')
            ->whereNotNull('serial_number')
            ->distinct()
            ->pluck('serial_number')
            ->take(10)
            ->toArray();

        return view('reports.rekap-pengeluaran-unit', compact(
            'unitExpenditures',
            'lokasi',
            'units',
            'jenisUnits',
            'startDate',
            'endDate',
            'lokasiId',
            'unitId',
            'jenisUnitId',
            'initialKodeUnits',
            'initialNamaUnits',
            'initialSerialNumbers'
        ));
    }

    /**
     * Unit Expenditure Detail Report
     */
    public function detailPengeluaranUnit(Request $request)
    {
        // Get accessible locations
        $lokasi = $this->locationService->getAccessibleLocations();

        // Get filter parameters
        $startDate = $request->get('start_date', Carbon::now()->subDays(90)->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
        $lokasiId = $request->get('lokasi_id');
        $unitId = $request->get('unit_id');
        $jenisUnitId = $request->get('jenis_unit_id');
        $kodeUnit = $request->get('kode_unit');
        $namaUnit = $request->get('nama_unit');
        $serialNumber = $request->get('serial_number');
        $nomorPo = $request->get('nomor_po');

        // Get user location for filtering
        $user = Auth::user();
        $userLocation = $user->id_lokasi;

        // If user is not HO or super-admin, filter by their location
        if (!$user->roles->whereIn('name', ['ho', 'super-admin'])->count()) {
            $targetLocation = $lokasiId ?: $userLocation;
        } else {
            // HO or super-admin can see all locations, but can filter by specific location
            $targetLocation = $lokasiId;
        }

        // Build Order List query with all filters applied
        $orderListQuery = DB::table('order_list as ol')
            ->join('order_list_detail as old', 'ol.id', '=', 'old.order_list_id')
            ->join('master_sparepart as s', 'old.sparepart_id', '=', 's.id')
            ->join('master_data_lokasi as l', 'ol.lokasi_id', '=', 'l.id')
            ->leftJoin('master_unit as mu', DB::raw('ol.unit_code COLLATE utf8mb4_unicode_ci'), '=', DB::raw('mu.kode_unit COLLATE utf8mb4_unicode_ci'))
            ->leftJoin('master_jenis_unit as mju', 'mu.id_jenis_unit', '=', 'mju.id')
            ->leftJoin('purchase_order_order_list as pool', 'ol.id', '=', 'pool.order_list_id')
            ->leftJoin('purchase_orders as po', 'pool.purchase_order_id', '=', 'po.id')
            ->leftJoin('purchase_order_details as pod', function($join) {
                $join->on('po.id', '=', 'pod.purchase_order_id')
                     ->on('old.sparepart_id', '=', 'pod.sparepart_id');
            })
            ->whereBetween('ol.tanggal_ol', [$startDate, $endDate]);

        // Apply location filter only if targetLocation is set
        if ($targetLocation) {
            $orderListQuery->where('ol.lokasi_id', $targetLocation);
        }

        // Apply additional filters to Order List
        if ($unitId) {
            $orderListQuery->where(DB::raw('ol.unit_code COLLATE utf8mb4_unicode_ci'), $unitId);
        }
        if ($jenisUnitId) {
            $orderListQuery->where('mju.id', $jenisUnitId);
        }
        if ($kodeUnit) {
            $orderListQuery->where(DB::raw('ol.unit_code COLLATE utf8mb4_unicode_ci'), $kodeUnit);
        }
        if ($namaUnit) {
            $orderListQuery->where('ol.unit_name', 'like', "%{$namaUnit}%");
        }
        if ($serialNumber) {
            $orderListQuery->where('ol.serial_number', 'like', "%{$serialNumber}%");
        }
        if ($nomorPo) {
            $orderListQuery->where('po.nomor_po', $nomorPo);
        }

        $orderListQuery->select([
            'ol.id',
            DB::raw('CAST(ol.nomor_ol AS CHAR) as nomor_transaksi'),
            'ol.tanggal_ol as tanggal',
            'ol.status',
            'ol.category',
            DB::raw('CAST(ol.unit_code AS CHAR) as kode_unit'),
            DB::raw('CAST(ol.unit_name AS CHAR) as nama_unit'),
            DB::raw('CAST(ol.serial_number AS CHAR) as serial_number'),
            DB::raw('CAST(l.lokasi_nama AS CHAR) as lokasi_nama'),
            's.nomor_part',
            's.nama_part',
            'old.jumlah_permintaan as quantity',
            DB::raw('COALESCE((SELECT pod2.unit_price FROM purchase_order_details pod2 JOIN purchase_orders po2 ON pod2.purchase_order_id = po2.id JOIN purchase_order_order_list pool2 ON po2.id = pool2.purchase_order_id WHERE pool2.order_list_id = ol.id AND pod2.sparepart_id = old.sparepart_id LIMIT 1), 0) as harga'),
            DB::raw('"PCS" as unit'),
            DB::raw('(COALESCE((SELECT pod2.unit_price FROM purchase_order_details pod2 JOIN purchase_orders po2 ON pod2.purchase_order_id = po2.id JOIN purchase_order_order_list pool2 ON po2.id = pool2.purchase_order_id WHERE pool2.order_list_id = ol.id AND pod2.sparepart_id = old.sparepart_id LIMIT 1), 0) * old.jumlah_permintaan) as total_value'),
            DB::raw('GROUP_CONCAT(DISTINCT po.nomor_po SEPARATOR ", ") as nomor_pos'),
            DB::raw("'order_list' as source_type")
        ])
        ->groupBy('ol.id', 'ol.nomor_ol', 'ol.tanggal_ol', 'ol.status', 'ol.category', 'ol.unit_code', 'ol.unit_name', 'ol.serial_number', 'l.lokasi_nama', 's.nomor_part', 's.nama_part', 'old.jumlah_permintaan');

        // Build StockOut query - simplified, direct from GI
        $stockOutQuery = DB::table('stock_outs as so')
            ->join('stock_out_items as soi', 'so.id', '=', 'soi.stock_out_id')
            ->join('master_sparepart as s', 'soi.sparepart_id', '=', 's.id')
            ->join('master_data_lokasi as l', 'so.lokasi_id', '=', 'l.id')
            ->leftJoin('master_unit as mu', 'so.unit_id', '=', 'mu.id')
            ->whereBetween('so.tanggal', [$startDate, $endDate])
            ->where('so.status', 'approved');

        // Apply location filter only if targetLocation is set
        if ($targetLocation) {
            $stockOutQuery->where('so.lokasi_id', $targetLocation);
        }

        // Apply additional filters to StockOut
        if ($unitId) {
            $stockOutQuery->where('mu.id', $unitId);
        }
        if ($kodeUnit) {
            $stockOutQuery->where('mu.kode_unit', $kodeUnit);
        }
        if ($namaUnit) {
            $stockOutQuery->where('mu.nama_unit', 'like', "%{$namaUnit}%");
        }

        $stockOutQuery->select([
            'so.id',
            DB::raw('CAST(so.nomor_barang_keluar AS CHAR) as nomor_transaksi'),
            'so.tanggal as tanggal',
            'so.status',
            DB::raw('"manual" as category'),
            DB::raw('CAST(mu.kode_unit AS CHAR) as kode_unit'),
            DB::raw('CAST(mu.nama_unit AS CHAR) as nama_unit'),
            DB::raw('CAST(NULL AS CHAR) as serial_number'),
            DB::raw('CAST(l.lokasi_nama AS CHAR) as lokasi_nama'),
            's.nomor_part',
            's.nama_part',
            'soi.qty as quantity',
            DB::raw('COALESCE(s.unit_price, 0) as harga'),
            DB::raw('"PCS" as unit'),
            DB::raw('(COALESCE(s.unit_price, 0) * soi.qty) as total_value'),
            DB::raw('CAST(so.nomor_barang_keluar AS CHAR) as nomor_pos'),
            DB::raw("'stock_out' as source_type")
        ])
        ->groupBy('so.id', 'so.nomor_barang_keluar', 'so.tanggal', 'so.status', 'mu.kode_unit', 'mu.nama_unit', 'l.lokasi_nama', 's.nomor_part', 's.nama_part', 'soi.qty', 'soi.id');

        // Only use StockOut query for expenditure details (no Order List)
        $expenditureDetails = $stockOutQuery->paginate(50);

        // Get units for filter
        $units = MasterUnit::orderBy('nama_unit')->get();

        // Get jenis units for filter
        $jenisUnits = MasterJenisUnit::orderBy('nama')->get();

        // Get initial data for autocomplete
        $initialKodeUnits = DB::table('order_list')
            ->whereBetween('tanggal_ol', [$startDate, $endDate])
            ->whereNotNull('unit_code')
            ->distinct()
            ->pluck('unit_code')
            ->take(10)
            ->toArray();

        $initialNamaUnits = DB::table('order_list')
            ->whereBetween('tanggal_ol', [$startDate, $endDate])
            ->whereNotNull('unit_name')
            ->distinct()
            ->pluck('unit_name')
            ->take(10)
            ->toArray();

        $initialSerialNumbers = DB::table('order_list')
            ->whereBetween('tanggal_ol', [$startDate, $endDate])
            ->whereNotNull('serial_number')
            ->distinct()
            ->pluck('serial_number')
            ->take(10)
            ->toArray();

        return view('reports.detail-pengeluaran-unit', compact(
            'expenditureDetails',
            'lokasi',
            'units',
            'jenisUnits',
            'startDate',
            'endDate',
            'lokasiId',
            'unitId',
            'jenisUnitId',
            'kodeUnit',
            'namaUnit',
            'serialNumber',
            'nomorPo',
            'initialKodeUnits',
            'initialNamaUnits',
            'initialSerialNumbers'
        ));
    }

    /**
     * Print Stock Mutation Report
     */
    public function printMutasiStock(Request $request)
    {
        // Similar logic as mutasiStock but for PDF
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        $lokasiId = $request->get('lokasi_id');
        $sparepartId = $request->get('sparepart_id');

        // Build query (similar to mutasiStock method)
        $query = DB::table('inventory as i')
            ->leftJoin('master_sparepart as s', 'i.sparepart_id', '=', 's.id')
            ->leftJoin('master_data_lokasi as l', 'i.lokasi_id', '=', 'l.id')
            ->select([
                'i.id',
                'i.sparepart_id',
                's.nomor_part',
                's.nama_part',
                'i.lokasi_id',
                'l.lokasi_nama',
                'i.quantity as stock_akhir',
                'i.unit'
            ]);

        if ($lokasiId) {
            $query->where('i.lokasi_id', $lokasiId);
        } elseif (!Auth::user()->hasRole('super-admin')) {
            $query->where('i.lokasi_id', Auth::user()->id_lokasi);
        }

        if ($sparepartId) {
            $query->where('i.sparepart_id', $sparepartId);
        }

        $inventoryItems = $query->get();

        // Calculate stock movements
        foreach ($inventoryItems as $item) {
            $item->stock_awal = $this->getStockAwal($item->sparepart_id, $item->lokasi_id, $startDate);
            $item->stock_masuk = $this->getStockMasuk($item->sparepart_id, $item->lokasi_id, $startDate, $endDate);
            $item->stock_keluar = $this->getStockKeluar($item->sparepart_id, $item->lokasi_id, $startDate, $endDate);
            $item->adjustment = $this->getAdjustment($item->sparepart_id, $item->lokasi_id, $startDate, $endDate);
            $item->stock_akhir_calculated = $item->stock_awal + $item->stock_masuk - $item->stock_keluar + $item->adjustment;
        }

        $pdf = Pdf::loadView('reports.print.mutasi-stock', compact('inventoryItems', 'startDate', 'endDate'));
        return $pdf->stream('laporan-mutasi-stock.pdf');
    }

    /**
     * Print Unit Expenditure Summary Report
     */
    public function printRekapPengeluaranUnit(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->subDays(90)->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
        $lokasiId = $request->get('lokasi_id');
        $unitId = $request->get('unit_id');
        $jenisUnitId = $request->get('jenis_unit_id');
        $kodeUnit = $request->get('kode_unit');
        $namaUnit = $request->get('nama_unit');
        $serialNumber = $request->get('serial_number');

        $query = DB::table('order_list as ol')
            ->join('order_list_detail as old', 'ol.id', '=', 'old.order_list_id')
            ->join('master_sparepart as s', 'old.sparepart_id', '=', 's.id')
            ->join('master_data_lokasi as l', 'ol.lokasi_id', '=', 'l.id')
            ->leftJoin('master_unit as mu', DB::raw('ol.unit_code COLLATE utf8mb4_unicode_ci'), '=', DB::raw('mu.kode_unit COLLATE utf8mb4_unicode_ci'))
            ->leftJoin('master_jenis_unit as mju', 'mu.id_jenis_unit', '=', 'mju.id')
            ->leftJoin('purchase_order_order_list as pool', 'ol.id', '=', 'pool.order_list_id')
            ->leftJoin('purchase_orders as po', 'pool.purchase_order_id', '=', 'po.id')
            ->whereBetween('ol.tanggal_ol', [$startDate, $endDate])
            ->whereNotNull('po.id')
            ->select([
                'ol.unit_code as kode_unit',
                'ol.unit_name as nama_unit',
                'ol.serial_number',
                'l.lokasi_nama',
                'mju.nama as jenis_unit',
                DB::raw('COUNT(DISTINCT ol.id) as jumlah_transaksi'),
                DB::raw('SUM(old.jumlah_permintaan) as total_quantity'),
                DB::raw('COALESCE(po.total_amount, 0) as total_value'),
                DB::raw('COUNT(DISTINCT po.id) as jumlah_po'),
                DB::raw('GROUP_CONCAT(DISTINCT po.nomor_po SEPARATOR ", ") as nomor_pos')
            ])
            ->groupBy('ol.unit_code', 'ol.unit_name', 'ol.serial_number', 'l.lokasi_nama', 'mju.nama');

        if ($lokasiId) {
            $query->where('ol.lokasi_id', $lokasiId);
        } elseif (!Auth::user()->hasRole('super-admin')) {
            $query->where('ol.lokasi_id', Auth::user()->id_lokasi);
        }

        if ($unitId) {
            $query->where(DB::raw('ol.unit_code COLLATE utf8mb4_unicode_ci'), $unitId);
        }

        if ($jenisUnitId) {
            $query->where('mu.id_jenis_unit', $jenisUnitId);
        }

        if ($kodeUnit) {
            $query->where('ol.unit_code', 'like', "%{$kodeUnit}%");
        }

        if ($namaUnit) {
            $query->where('ol.unit_name', 'like', "%{$namaUnit}%");
        }

        if ($serialNumber) {
            $query->where('ol.serial_number', 'like', "%{$serialNumber}%");
        }

        $unitExpenditures = $query->get();

        // Get jenis units for print
        $jenisUnits = \App\Models\MasterJenisUnit::orderBy('nama')->get();

        $pdf = Pdf::loadView('reports.print.rekap-pengeluaran-unit', compact('unitExpenditures', 'startDate', 'endDate', 'jenisUnitId', 'jenisUnits'));
        return $pdf->stream('laporan-rekap-pengeluaran-unit.pdf');
    }

    /**
     * Purchase Mutation Report
     */
    public function mutasiPembelian(Request $request)
    {
        // Get accessible locations
        $lokasi = $this->locationService->getAccessibleLocations();

        // Get filter parameters - default to 3 months ago
        $startDate = $request->get('start_date', Carbon::now()->subDays(90)->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
        $lokasiId = $request->get('lokasi_id');
        $supplierId = $request->get('supplier_id');
        $search = $request->get('search');

        // Build query for purchase mutation
        $query = DB::table('purchase_order_details as pod')
            ->join('purchase_orders as po', 'pod.purchase_order_id', '=', 'po.id')
            ->join('master_supplier as s', 'po.supplier_id', '=', 's.id')
            ->join('master_data_lokasi as l', 'po.lokasi_id', '=', 'l.id')
            ->select([
                'po.tanggal_po',
                'pod.nomor_part',
                'pod.nama_part',
                'pod.kode_merek',
                'po.nomor_po',
                's.nama_supplier as supplier_name',
                'pod.qty_ordered as qty',
                'pod.unit_price as harga_satuan',
                'pod.total_price as total_harga',
                'l.lokasi_nama'
            ])
            ->whereBetween('po.tanggal_po', [$startDate, $endDate])
            ->whereIn('po.status', ['approved', 'processed', 'closed']);

        // Apply filters
        if ($lokasiId) {
            $query->where('po.lokasi_id', $lokasiId);
        } elseif (!Auth::user()->hasRole('super-admin')) {
            $query->where('po.lokasi_id', Auth::user()->id_lokasi);
        }

        if ($supplierId) {
            $query->where('po.supplier_id', $supplierId);
        }

        // Apply individual filters
        if ($request->get('part_number')) {
            $query->where('pod.nomor_part', 'like', "%{$request->get('part_number')}%");
        }

        if ($request->get('nama_part')) {
            $query->where('pod.nama_part', 'like', "%{$request->get('nama_part')}%");
        }

        if ($request->get('nomor_po')) {
            $query->where('po.nomor_po', 'like', "%{$request->get('nomor_po')}%");
        }

        if ($request->get('supplier_search')) {
            $query->where('s.nama_supplier', 'like', "%{$request->get('supplier_search')}%");
        }

        // Keep backward compatibility with old search parameter
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('pod.nomor_part', 'like', "%{$search}%")
                  ->orWhere('pod.nama_part', 'like', "%{$search}%")
                  ->orWhere('po.nomor_po', 'like', "%{$search}%")
                  ->orWhere('s.nama_supplier', 'like', "%{$search}%");
            });
        }

        $purchaseItems = $query->orderBy('po.tanggal_po', 'desc')->get();

        // Get suppliers for filter
        $suppliers = \App\Models\MasterSupplier::orderBy('nama_supplier')->get();

        // Get initial data for Select2 filters
        $baseQuery = DB::table('purchase_order_details as pod')
            ->join('purchase_orders as po', 'pod.purchase_order_id', '=', 'po.id')
            ->join('master_supplier as s', 'po.supplier_id', '=', 's.id')
            ->whereBetween('po.tanggal_po', [$startDate, $endDate])
            ->whereIn('po.status', ['approved', 'processed', 'closed']);

        // Apply location filter
        if (!Auth::user()->hasAnyRole('super-admin')) {
            $baseQuery->where('po.lokasi_id', Auth::user()->id_lokasi);
        }

        $initialPartNumbers = $baseQuery->distinct()->pluck('pod.nomor_part')->filter()->take(20)->values()->toArray();
        $initialNamaParts = $baseQuery->distinct()->pluck('pod.nama_part')->filter()->take(20)->values()->toArray();
        $initialNomorPOs = $baseQuery->distinct()->pluck('po.nomor_po')->filter()->take(20)->values()->toArray();

        return view('reports.mutasi-pembelian', compact(
            'purchaseItems',
            'lokasi',
            'suppliers',
            'startDate',
            'endDate',
            'lokasiId',
            'supplierId',
            'search',
            'initialPartNumbers',
            'initialNamaParts',
            'initialNomorPOs'
        ));
    }

    /**
     * Auto-complete for mutasi pembelian filters
     */
    public function autocomplete(Request $request)
    {
        $type = $request->get('type');
        $query = $request->get('query');
        $startDate = $request->get('start_date', Carbon::now()->subDays(90)->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));

        // Debug log
        \Log::info('Autocomplete request', [
            'type' => $type,
            'query' => $query,
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);

        // Base query for purchase order data
        $baseQuery = DB::table('purchase_order_details as pod')
            ->join('purchase_orders as po', 'pod.purchase_order_id', '=', 'po.id')
            ->join('master_supplier as s', 'po.supplier_id', '=', 's.id')
            ->whereBetween('po.tanggal_po', [$startDate, $endDate])
            ->whereIn('po.status', ['approved', 'processed', 'closed']);

        // Base query for order list data (for unit filters)
        $baseOrderListQuery = DB::table('order_list as ol')
            ->join('order_list_detail as old', 'ol.id', '=', 'old.order_list_id')
            ->leftJoin('purchase_order_order_list as pool', 'ol.id', '=', 'pool.order_list_id')
            ->leftJoin('purchase_orders as po', 'pool.purchase_order_id', '=', 'po.id')
            ->whereBetween('ol.tanggal_ol', [$startDate, $endDate])
            ->whereNotNull('po.id');

        // Apply location filter for purchase orders
        if (!Auth::user()->hasAnyRole('super-admin')) {
            $baseQuery->where('po.lokasi_id', Auth::user()->id_lokasi);
            $baseOrderListQuery->where('ol.lokasi_id', Auth::user()->id_lokasi);
        }

        $results = [];

        switch ($type) {
            case 'part_number':
                $results = $baseQuery->where('pod.nomor_part', 'like', "%{$query}%")
                    ->distinct()
                    ->pluck('pod.nomor_part')
                    ->filter() // Remove empty values
                    ->take(10)
                    ->values()
                    ->toArray();
                break;

            case 'nama_part':
                $results = $baseQuery->where('pod.nama_part', 'like', "%{$query}%")
                    ->distinct()
                    ->pluck('pod.nama_part')
                    ->filter() // Remove empty values
                    ->take(10)
                    ->values()
                    ->toArray();
                break;

            case 'nomor_po':
                $results = $baseQuery->where('po.nomor_po', 'like', "%{$query}%")
                    ->distinct()
                    ->pluck('po.nomor_po')
                    ->filter() // Remove empty values
                    ->take(10)
                    ->values()
                    ->toArray();
                break;

            case 'supplier':
                $results = $baseQuery->where('s.nama_supplier', 'like', "%{$query}%")
                    ->distinct()
                    ->pluck('s.nama_supplier')
                    ->filter() // Remove empty values
                    ->take(10)
                    ->values()
                    ->toArray();
                break;

            case 'kode_unit':
                $results = $baseOrderListQuery->where('ol.unit_code', 'like', "%{$query}%")
                    ->distinct()
                    ->pluck('ol.unit_code')
                    ->filter() // Remove empty values
                    ->take(10)
                    ->values()
                    ->toArray();
                break;

            case 'nama_unit':
                $results = $baseOrderListQuery->where('ol.unit_name', 'like', "%{$query}%")
                    ->distinct()
                    ->pluck('ol.unit_name')
                    ->filter() // Remove empty values
                    ->take(10)
                    ->values()
                    ->toArray();
                break;

            case 'serial_number':
                $results = $baseOrderListQuery->where('ol.serial_number', 'like', "%{$query}%")
                    ->distinct()
                    ->pluck('ol.serial_number')
                    ->filter() // Remove empty values
                    ->take(10)
                    ->values()
                    ->toArray();
                break;
        }

        // Debug log
        \Log::info('Autocomplete results', [
            'type' => $type,
            'count' => count($results),
            'results' => $results
        ]);

        return response()->json($results);
    }

    /**
     * Print Purchase Mutation Report
     */
    public function printMutasiPembelian(Request $request)
    {
        // Get filter parameters - default to 3 months ago
        $startDate = $request->get('start_date', Carbon::now()->subDays(90)->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
        $lokasiId = $request->get('lokasi_id');
        $supplierId = $request->get('supplier_id');
        $search = $request->get('search');

        // Build query (similar to mutasiPembelian method)
        $query = DB::table('purchase_order_details as pod')
            ->join('purchase_orders as po', 'pod.purchase_order_id', '=', 'po.id')
            ->join('master_supplier as s', 'po.supplier_id', '=', 's.id')
            ->join('master_data_lokasi as l', 'po.lokasi_id', '=', 'l.id')
            ->select([
                'po.tanggal_po',
                'pod.nomor_part',
                'pod.nama_part',
                'pod.kode_merek',
                'po.nomor_po',
                's.nama_supplier as supplier_name',
                'pod.qty_ordered as qty',
                'pod.unit_price as harga_satuan',
                'pod.total_price as total_harga',
                'l.lokasi_nama'
            ])
            ->whereBetween('po.tanggal_po', [$startDate, $endDate])
            ->whereIn('po.status', ['approved', 'processed', 'closed']);

        // Apply filters (same as mutasiPembelian method)
        if ($lokasiId) {
            $query->where('po.lokasi_id', $lokasiId);
        } elseif (!Auth::user()->hasRole('super-admin')) {
            $query->where('po.lokasi_id', Auth::user()->id_lokasi);
        }

        if ($supplierId) {
            $query->where('po.supplier_id', $supplierId);
        }

        // Apply individual filters
        if ($request->get('part_number')) {
            $query->where('pod.nomor_part', 'like', "%{$request->get('part_number')}%");
        }

        if ($request->get('nama_part')) {
            $query->where('pod.nama_part', 'like', "%{$request->get('nama_part')}%");
        }

        if ($request->get('nomor_po')) {
            $query->where('po.nomor_po', 'like', "%{$request->get('nomor_po')}%");
        }

        if ($request->get('supplier_search')) {
            $query->where('s.nama_supplier', 'like', "%{$request->get('supplier_search')}%");
        }

        // Keep backward compatibility with old search parameter
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('pod.nomor_part', 'like', "%{$search}%")
                  ->orWhere('pod.nama_part', 'like', "%{$search}%")
                  ->orWhere('po.nomor_po', 'like', "%{$search}%")
                  ->orWhere('s.nama_supplier', 'like', "%{$search}%");
            });
        }

        $purchaseItems = $query->orderBy('po.tanggal_po', 'desc')->get();

        $pdf = Pdf::loadView('reports.print.mutasi-pembelian', compact('purchaseItems', 'startDate', 'endDate'));
        return $pdf->stream('laporan-mutasi-pembelian.pdf');
    }

    /**
     * Print Unit Expenditure Detail Report
     */
    public function printDetailPengeluaranUnit(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->subDays(90)->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
        $lokasiId = $request->get('lokasi_id');
        $unitId = $request->get('unit_id');
        $jenisUnitId = $request->get('jenis_unit_id');
        $kodeUnit = $request->get('kode_unit');
        $namaUnit = $request->get('nama_unit');
        $serialNumber = $request->get('serial_number');
        $nomorPo = $request->get('nomor_po');

        // Get user location for filtering
        $userLocation = Auth::user()->id_lokasi;
        $targetLocation = $lokasiId ?: $userLocation;

        // Build Order List query with all filters applied
        $orderListQuery = DB::table('order_list as ol')
            ->join('order_list_detail as old', 'ol.id', '=', 'old.order_list_id')
            ->join('master_sparepart as s', 'old.sparepart_id', '=', 's.id')
            ->join('master_data_lokasi as l', 'ol.lokasi_id', '=', 'l.id')
            ->leftJoin('master_unit as mu', DB::raw('ol.unit_code COLLATE utf8mb4_unicode_ci'), '=', DB::raw('mu.kode_unit COLLATE utf8mb4_unicode_ci'))
            ->leftJoin('master_jenis_unit as mju', 'mu.id_jenis_unit', '=', 'mju.id')
            ->leftJoin('purchase_order_order_list as pool', 'ol.id', '=', 'pool.order_list_id')
            ->leftJoin('purchase_orders as po', 'pool.purchase_order_id', '=', 'po.id')
            ->leftJoin('purchase_order_details as pod', function($join) {
                $join->on('po.id', '=', 'pod.purchase_order_id')
                     ->on('old.sparepart_id', '=', 'pod.sparepart_id');
            })
            ->whereBetween('ol.tanggal_ol', [$startDate, $endDate]);

        // Apply location filter only if targetLocation is set
        if ($targetLocation) {
            $orderListQuery->where('ol.lokasi_id', $targetLocation);
        }

        // Apply additional filters to Order List
        if ($unitId) {
            $orderListQuery->where(DB::raw('ol.unit_code COLLATE utf8mb4_unicode_ci'), $unitId);
        }
        if ($jenisUnitId) {
            $orderListQuery->where('mju.id', $jenisUnitId);
        }
        if ($kodeUnit) {
            $orderListQuery->where(DB::raw('ol.unit_code COLLATE utf8mb4_unicode_ci'), $kodeUnit);
        }
        if ($namaUnit) {
            $orderListQuery->where('ol.unit_name', 'like', "%{$namaUnit}%");
        }
        if ($serialNumber) {
            $orderListQuery->where('ol.serial_number', 'like', "%{$serialNumber}%");
        }
        if ($nomorPo) {
            $orderListQuery->where('po.nomor_po', $nomorPo);
        }

        $orderListQuery->select([
            'ol.id',
            DB::raw('CAST(ol.nomor_ol AS CHAR) as nomor_transaksi'),
            'ol.tanggal_ol as tanggal',
            'ol.status',
            'ol.category',
            DB::raw('CAST(ol.unit_code AS CHAR) as kode_unit'),
            DB::raw('CAST(ol.unit_name AS CHAR) as nama_unit'),
            DB::raw('CAST(ol.serial_number AS CHAR) as serial_number'),
            DB::raw('CAST(l.lokasi_nama AS CHAR) as lokasi_nama'),
            's.nomor_part',
            's.nama_part',
            'old.jumlah_permintaan as quantity',
            DB::raw('COALESCE((SELECT pod2.unit_price FROM purchase_order_details pod2 JOIN purchase_orders po2 ON pod2.purchase_order_id = po2.id JOIN purchase_order_order_list pool2 ON po2.id = pool2.purchase_order_id WHERE pool2.order_list_id = ol.id AND pod2.sparepart_id = old.sparepart_id LIMIT 1), 0) as harga'),
            DB::raw('"PCS" as unit'),
            DB::raw('(COALESCE((SELECT pod2.unit_price FROM purchase_order_details pod2 JOIN purchase_orders po2 ON pod2.purchase_order_id = po2.id JOIN purchase_order_order_list pool2 ON po2.id = pool2.purchase_order_id WHERE pool2.order_list_id = ol.id AND pod2.sparepart_id = old.sparepart_id LIMIT 1), 0) * old.jumlah_permintaan) as total_value'),
            DB::raw('GROUP_CONCAT(DISTINCT po.nomor_po SEPARATOR ", ") as nomor_pos'),
            DB::raw("'order_list' as source_type")
        ])
        ->groupBy('ol.id', 'ol.nomor_ol', 'ol.tanggal_ol', 'ol.status', 'ol.category', 'ol.unit_code', 'ol.unit_name', 'ol.serial_number', 'l.lokasi_nama', 's.nomor_part', 's.nama_part', 'old.jumlah_permintaan');

        // Build StockOut query with all filters applied
        $stockOutQuery = DB::table('stock_outs as so')
            ->join('stock_out_items as soi', 'so.id', '=', 'soi.stock_out_id')
            ->join('master_sparepart as s', 'soi.sparepart_id', '=', 's.id')
            ->join('master_data_lokasi as l', 'so.lokasi_id', '=', 'l.id')
            ->leftJoin('master_unit as mu', 'so.unit_id', '=', 'mu.id')
            ->leftJoin('master_jenis_unit as mju', 'mu.id_jenis_unit', '=', 'mju.id')
            ->whereBetween('so.tanggal', [$startDate, $endDate])
            ->where('so.status', 'approved');

        // Apply location filter only if targetLocation is set
        if ($targetLocation) {
            $stockOutQuery->where('so.lokasi_id', $targetLocation);
        }

        // Apply additional filters to StockOut
        if ($unitId) {
            $stockOutQuery->where('mu.id', $unitId);
        }
        if ($jenisUnitId) {
            $stockOutQuery->where('mju.id', $jenisUnitId);
        }
        if ($kodeUnit) {
            $stockOutQuery->where('mu.kode_unit', $kodeUnit);
        }
        if ($namaUnit) {
            $stockOutQuery->where('mu.nama_unit', 'like', "%{$namaUnit}%");
        }
        // StockOut doesn't have serial_number or PO, so we skip these filters

        $stockOutQuery->select([
            'so.id',
            DB::raw('CAST(so.nomor_barang_keluar AS CHAR) as nomor_transaksi'),
            'so.tanggal as tanggal',
            'so.status',
            DB::raw('"manual" as category'),
            DB::raw('CAST(mu.kode_unit AS CHAR) as kode_unit'),
            DB::raw('CAST(mu.nama_unit AS CHAR) as nama_unit'),
            DB::raw('CAST(NULL AS CHAR) as serial_number'),
            DB::raw('CAST(l.lokasi_nama AS CHAR) as lokasi_nama'),
            's.nomor_part',
            's.nama_part',
            'soi.qty as quantity',
            DB::raw('COALESCE(s.unit_price, 0) as harga'),
            DB::raw('"PCS" as unit'),
            DB::raw('(COALESCE(s.unit_price, 0) * soi.qty) as total_value'),
            DB::raw('CAST(so.nomor_barang_keluar AS CHAR) as nomor_pos'),
            DB::raw("'stock_out' as source_type")
        ])
        ->groupBy('so.id', 'so.nomor_barang_keluar', 'so.tanggal', 'so.status', 'mu.kode_unit', 'mu.nama_unit', 'l.lokasi_nama', 's.nomor_part', 's.nama_part', 'soi.qty', 'soi.id');

        // Only use StockOut query for expenditure details (no Order List)
        $expenditureDetails = $stockOutQuery->orderBy('tanggal', 'desc')->get();

        // Get jenis unit name for display
        $jenisUnitName = 'Semua Jenis Unit';
        if ($jenisUnitId) {
            $jenisUnit = MasterJenisUnit::find($jenisUnitId);
            $jenisUnitName = $jenisUnit ? $jenisUnit->nama : 'Semua Jenis Unit';
        }

        $pdf = Pdf::loadView('reports.print.detail-pengeluaran-unit', compact('expenditureDetails', 'startDate', 'endDate', 'jenisUnitName'));
        return $pdf->stream('laporan-detail-pengeluaran-unit.pdf');
    }

    /**
     * Helper methods for stock calculations
     */
    private function getStockAwal($sparepartId, $lokasiId, $startDate)
    {
        // Get stock at the beginning of the period
        $stockAwal = Inventory::where('sparepart_id', $sparepartId)
            ->where('lokasi_id', $lokasiId)
            ->value('quantity') ?? 0;

        // Subtract movements that happened before the start date
        $stockMasukSebelum = $this->getStockMasuk($sparepartId, $lokasiId, '1900-01-01', Carbon::parse($startDate)->subDay());
        $stockKeluarSebelum = $this->getStockKeluar($sparepartId, $lokasiId, '1900-01-01', Carbon::parse($startDate)->subDay());
        $adjustmentSebelum = $this->getAdjustment($sparepartId, $lokasiId, '1900-01-01', Carbon::parse($startDate)->subDay());

        return $stockAwal - $stockMasukSebelum + $stockKeluarSebelum - $adjustmentSebelum;
    }

    private function getStockMasuk($sparepartId, $lokasiId, $startDate, $endDate)
    {
        return GoodsReceiptDetail::join('goods_receipts as gr', 'goods_receipt_details.goods_receipt_id', '=', 'gr.id')
            ->where('goods_receipt_details.sparepart_id', $sparepartId)
            ->where('gr.lokasi_id', $lokasiId)
            ->whereBetween('gr.tanggal_gr', [$startDate, $endDate])
            ->where('gr.status', 'approved')
            ->sum('goods_receipt_details.qty_received');
    }

    private function getStockKeluar($sparepartId, $lokasiId, $startDate, $endDate)
    {
        // Stock out from StockOut
        $stockOutQuantity = StockOutItem::join('stock_outs as so', 'stock_out_items.stock_out_id', '=', 'so.id')
            ->where('stock_out_items.sparepart_id', $sparepartId)
            ->where('so.lokasi_id', $lokasiId)
            ->whereBetween('so.tanggal', [$startDate, $endDate])
            ->where('so.status', 'approved')
            ->sum('stock_out_items.qty');

        // Stock out from OrderList
        $orderListQuantity = OrderListDetail::join('order_list as ol', 'order_list_detail.order_list_id', '=', 'ol.id')
            ->where('order_list_detail.sparepart_id', $sparepartId)
            ->where('ol.lokasi_id', $lokasiId)
            ->whereBetween('ol.tanggal_ol', [$startDate, $endDate])
            ->whereIn('ol.status', ['submitted', 'processed_to_po', 'processed_to_do', 'closed'])
            ->sum('order_list_detail.jumlah_permintaan');

        return $stockOutQuantity + $orderListQuantity;
    }

    private function getAdjustment($sparepartId, $lokasiId, $startDate, $endDate)
    {
        return StockOpnameDetail::join('stock_opnames as so', 'stock_opname_details.stock_opname_id', '=', 'so.id')
            ->where('stock_opname_details.sparepart_id', $sparepartId)
            ->where('so.lokasi_id', $lokasiId)
            ->whereBetween('so.tanggal_opname', [$startDate, $endDate])
            ->where('so.status', 'approved')
            ->sum(DB::raw('stock_opname_details.adjusted_quantity - stock_opname_details.system_quantity'));
    }

    /**
     * Supplier Summary Report
     */
    public function rekapSupplier(Request $request)
    {
        // Get accessible locations
        $lokasi = $this->locationService->getAccessibleLocations();

        // Get filter parameters
        $startDate = $request->get('start_date', Carbon::now()->subDays(90)->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
        $lokasiId = $request->get('lokasi_id');
        $supplierId = $request->get('supplier_id');

        // Build query for supplier summary
        $query = DB::table('purchase_orders as po')
            ->join('master_supplier as s', 'po.supplier_id', '=', 's.id')
            ->join('master_data_lokasi as l', 'po.lokasi_id', '=', 'l.id')
            ->leftJoin('purchase_order_details as pod', 'po.id', '=', 'pod.purchase_order_id')
            ->whereBetween('po.tanggal_po', [$startDate, $endDate])
            ->whereIn('po.status', ['approved', 'processed', 'closed'])
            ->select([
                's.id as supplier_id',
                's.nama_supplier',
                's.alamat',
                's.telepon',
                's.email',
                'l.lokasi_nama',
                DB::raw('COUNT(DISTINCT po.id) as jumlah_po'),
                DB::raw('SUM(pod.qty_ordered) as total_quantity'),
                DB::raw('SUM(pod.total_price) as total_value'),
                DB::raw('GROUP_CONCAT(DISTINCT po.nomor_po SEPARATOR ", ") as nomor_pos')
            ])
            ->groupBy('s.id', 's.nama_supplier', 's.alamat', 's.telepon', 's.email', 'l.lokasi_nama');

        // Apply filters
        if ($lokasiId) {
            $query->where('po.lokasi_id', $lokasiId);
        } elseif (!Auth::user()->hasRole('super-admin')) {
            $query->where('po.lokasi_id', Auth::user()->id_lokasi);
        }

        if ($supplierId) {
            $query->where('po.supplier_id', $supplierId);
        }

        $supplierSummaries = $query->get();

        // Get suppliers for filter
        $suppliers = DB::table('master_supplier')
            ->orderBy('nama_supplier')
            ->get();

        return view('reports.rekap-supplier', compact(
            'supplierSummaries',
            'lokasi',
            'suppliers',
            'startDate',
            'endDate',
            'lokasiId',
            'supplierId'
        ));
    }

    /**
     * Print Supplier Summary Report
     */
    public function printRekapSupplier(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->subDays(90)->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
        $lokasiId = $request->get('lokasi_id');
        $supplierId = $request->get('supplier_id');

        $query = DB::table('purchase_orders as po')
            ->join('master_supplier as s', 'po.supplier_id', '=', 's.id')
            ->join('master_data_lokasi as l', 'po.lokasi_id', '=', 'l.id')
            ->leftJoin('purchase_order_details as pod', 'po.id', '=', 'pod.purchase_order_id')
            ->whereBetween('po.tanggal_po', [$startDate, $endDate])
            ->whereIn('po.status', ['approved', 'processed', 'closed'])
            ->select([
                's.id as supplier_id',
                's.nama_supplier',
                's.alamat',
                's.telepon',
                's.email',
                'l.lokasi_nama',
                DB::raw('COUNT(DISTINCT po.id) as jumlah_po'),
                DB::raw('SUM(pod.qty_ordered) as total_quantity'),
                DB::raw('SUM(pod.total_price) as total_value'),
                DB::raw('GROUP_CONCAT(DISTINCT po.nomor_po SEPARATOR ", ") as nomor_pos')
            ])
            ->groupBy('s.id', 's.nama_supplier', 's.alamat', 's.telepon', 's.email', 'l.lokasi_nama');

        if ($lokasiId) {
            $query->where('po.lokasi_id', $lokasiId);
        } elseif (!Auth::user()->hasRole('super-admin')) {
            $query->where('po.lokasi_id', Auth::user()->id_lokasi);
        }

        if ($supplierId) {
            $query->where('po.supplier_id', $supplierId);
        }

        $supplierSummaries = $query->get();

        $pdf = Pdf::loadView('reports.print.rekap-supplier', compact('supplierSummaries', 'startDate', 'endDate'));
        return $pdf->stream('laporan-rekap-supplier.pdf');
    }

    /**
     * Supplier Detail Report
     */
    public function detailSupplier(Request $request)
    {
        // Get accessible locations
        $lokasi = $this->locationService->getAccessibleLocations();

        // Get filter parameters
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        $lokasiId = $request->get('lokasi_id');
        $supplierId = $request->get('supplier_id');
        $status = $request->get('status');
        $search = $request->get('search');
        $nomorPo = $request->get('nomor_po');

        // Build query for supplier details
        $query = DB::table('purchase_orders as po')
            ->join('master_supplier as s', 'po.supplier_id', '=', 's.id')
            ->join('master_data_lokasi as l', 'po.lokasi_id', '=', 'l.id')
            ->join('purchase_order_details as pod', 'po.id', '=', 'pod.purchase_order_id')
            ->whereBetween('po.tanggal_po', [$startDate, $endDate])
            ->whereIn('po.status', ['approved', 'processed', 'closed'])
            ->select([
                'po.id',
                'po.nomor_po',
                'po.tanggal_po',
                's.nama_supplier',
                'pod.nomor_part',
                'pod.nama_part',
                'pod.nama_merek',
                DB::raw('LEFT(pod.nama_merek, 3) as singkatan_merek'),
                'pod.qty_ordered as quantity',
                'pod.unit_price as harga_satuan',
                'pod.total_price as total_harga'
            ])
            ->orderBy('po.tanggal_po', 'desc')
            ->orderBy('po.nomor_po', 'desc');

        // Apply filters
        if ($lokasiId) {
            $query->where('po.lokasi_id', $lokasiId);
        } elseif (!Auth::user()->hasRole('super-admin')) {
            $query->where('po.lokasi_id', Auth::user()->id_lokasi);
        }

        if ($supplierId) {
            $query->where('po.supplier_id', $supplierId);
        }

        if ($status) {
            $query->where('po.status', $status);
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('po.nomor_po', 'like', "%{$search}%")
                  ->orWhere('s.nama_supplier', 'like', "%{$search}%")
                  ->orWhere('pod.nomor_part', 'like', "%{$search}%")
                  ->orWhere('pod.nama_part', 'like', "%{$search}%");
            });
        }

        if ($nomorPo) {
            $query->where('po.nomor_po', $nomorPo);
        }

        $supplierDetails = $query->paginate(50);

        // Get suppliers for filter
        $suppliers = \App\Models\MasterSupplier::orderBy('nama_supplier')->get();

        // Get status options
        $statusOptions = [
            'draft' => 'Draft',
            'submitted' => 'Submitted',
            'approved' => 'Approved',
            'processed' => 'Processed',
            'closed' => 'Closed',
            'cancelled' => 'Cancelled'
        ];

        return view('reports.detail-supplier', compact(
            'supplierDetails',
            'lokasi',
            'suppliers',
            'statusOptions',
            'startDate',
            'endDate',
            'lokasiId',
            'supplierId',
            'status',
            'search',
            'nomorPo'
        ));
    }

    /**
     * Print Supplier Detail Report
     */
    public function printDetailSupplier(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        $lokasiId = $request->get('lokasi_id');
        $supplierId = $request->get('supplier_id');
        $nomorPo = $request->get('nomor_po');

        $query = DB::table('purchase_orders as po')
            ->join('master_supplier as s', 'po.supplier_id', '=', 's.id')
            ->join('master_data_lokasi as l', 'po.lokasi_id', '=', 'l.id')
            ->join('purchase_order_details as pod', 'po.id', '=', 'pod.purchase_order_id')
            ->whereBetween('po.tanggal_po', [$startDate, $endDate])
            ->whereIn('po.status', ['approved', 'processed', 'closed'])
            ->select([
                'po.nomor_po',
                'po.tanggal_po',
                's.nama_supplier',
                'pod.nomor_part',
                'pod.nama_part',
                'pod.nama_merek',
                DB::raw('LEFT(pod.nama_merek, 3) as singkatan_merek'),
                'pod.qty_ordered as quantity',
                'pod.unit_price as harga_satuan',
                'pod.total_price as total_harga'
            ])
            ->orderBy('po.tanggal_po', 'desc')
            ->orderBy('po.nomor_po', 'desc');

        if ($lokasiId) {
            $query->where('po.lokasi_id', $lokasiId);
        } elseif (!Auth::user()->hasRole('super-admin')) {
            $query->where('po.lokasi_id', Auth::user()->id_lokasi);
        }

        if ($supplierId) {
            $query->where('po.supplier_id', $supplierId);
        }

        if ($nomorPo) {
            $query->where('po.nomor_po', $nomorPo);
        }

        $supplierDetails = $query->get();

        $pdf = Pdf::loadView('reports.print.detail-supplier', compact('supplierDetails', 'startDate', 'endDate'));
        return $pdf->stream('laporan-detail-supplier.pdf');
    }
}
