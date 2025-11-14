<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderDetail;
use App\Models\PurchaseOrderBiayaTambahan;
use App\Models\MasterSupplier;
use App\Models\MasterBiayaTambahan;
use App\Models\MasterJenisBarang;
use App\Models\Sparepart;
use App\Models\OrderList;
use App\Models\Inventory;
use App\Services\LocationAccessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class PurchaseOrderController extends Controller
{
    protected $locationService;

    public function __construct()
    {
        $this->middleware('permission:purchase-order-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:purchase-order-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:purchase-order-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:purchase-order-delete', ['only' => ['destroy']]);
        $this->middleware('permission:purchase-order-submit', ['only' => ['submit', 'cancel']]);
        $this->middleware('permission:purchase-order-acknowledge', ['only' => ['acknowledge']]);
        $this->middleware('permission:purchase-order-approve', ['only' => ['approve', 'reject']]);
        $this->middleware('permission:purchase-order-process', ['only' => ['process', 'close']]);
        $this->locationService = new LocationAccessService();
    }

    /**
     * Convert formatted numbers to numeric values
     */
    private function convertFormattedNumbers(Request $request)
    {
        // Convert financial fields
        $financialFields = [
            'ppn_percentage',
            'pph23_percentage',
            'discount_percentage',
            'discount_amount'
        ];

        foreach ($financialFields as $field) {
            if ($request->has($field) && !empty($request->input($field))) {
                $value = $request->input($field);
                if (is_string($value)) {
                    // For percentage fields, handle Indonesian format (comma as decimal separator)
                    if (in_array($field, ['ppn_percentage', 'pph23_percentage', 'discount_percentage'])) {
                        // Convert Indonesian format (5,00) to standard format (5.00)
                        $value = str_replace(',', '.', $value);
                    } else {
                        // For amount fields, handle US format (comma as thousands separator)
                        $value = str_replace(',', '', $value); // Remove thousands separator
                    }
                    $value = floatval($value);
                }
                $request->merge([$field => $value]);
            }
        }

        // Convert biaya tambahan nominal
        if ($request->has('biaya_tambahan')) {
            $biayaTambahan = $request->input('biaya_tambahan');
            foreach ($biayaTambahan as $index => $biaya) {
                if (isset($biaya['nominal']) && !empty($biaya['nominal'])) {
                    $nominal = $biaya['nominal'];
                    if (is_string($nominal)) {
                        $nominal = str_replace([',', '.'], '', $nominal);
                        $nominal = floatval($nominal);
                    }
                    $biayaTambahan[$index]['nominal'] = $nominal;
                }
            }
            $request->merge(['biaya_tambahan' => $biayaTambahan]);
        }

        // Convert detail items numeric fields
        if ($request->has('details')) {
            $details = $request->input('details');
            foreach ($details as $index => $detail) {
                $numericFields = ['qty_requested', 'qty_ordered', 'unit_price'];
                foreach ($numericFields as $field) {
                    if (isset($detail[$field]) && !empty($detail[$field])) {
                        $value = $detail[$field];
                        if (is_string($value)) {
                            $value = str_replace([',', '.'], '', $value);
                            $value = floatval($value);
                        }
                        $details[$index][$field] = $value;
                    }
                }
            }
            $request->merge(['details' => $details]);
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        ini_set('memory_limit', '2048M');

        $query = PurchaseOrder::with(['supplier', 'creator', 'approver', 'lokasi', 'details', 'biayaTambahan']);

        // Apply location-based filtering using service
        $this->locationService->applyLocationFilter($query, 'lokasi_id');

        // Sorting
        $sortBy = $request->input('sort_by', 'nomor_po');
        $sortDirection = $request->input('sort_direction', 'desc');

        // Validate sort direction
        $sortDirection = in_array(strtolower($sortDirection), ['asc', 'desc']) ? strtolower($sortDirection) : 'desc';

        // Handle different sort columns
        $allowedSortColumns = [
            'nomor_po',
            'tanggal_po',
            'tanggal_dibutuhkan',
            'status',
            'priority',
            'created_at',
            'total_amount',
            'supplier'
        ];

        if (in_array($sortBy, $allowedSortColumns)) {
            if ($sortBy === 'supplier') {
                // Sort by supplier name using leftJoin to avoid conflicts
                $query->leftJoin('master_suppliers', 'purchase_orders.supplier_id', '=', 'master_suppliers.id')
                      ->select('purchase_orders.*')
                      ->orderBy('master_suppliers.nama_supplier', $sortDirection);
            } else {
                $query->orderBy($sortBy, $sortDirection);
            }
        } else {
            $query->orderBy('nomor_po', 'desc');
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by priority
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        // Filter by type (inventory/non-inventory/mixed)
        if ($request->filled('type')) {
            $type = $request->type;

            switch ($type) {
                case 'inventory':
                    $query->whereDoesntHave('details', function($q) {
                        $q->where('is_non_inventory', true);
                    })->whereHas('details', function($q) {
                        $q->where('is_non_inventory', false);
                    });
                    break;
                case 'non_inventory':
                    $query->whereDoesntHave('details', function($q) {
                        $q->where('is_non_inventory', false);
                    })->whereHas('details', function($q) {
                        $q->where('is_non_inventory', true);
                    });
                    break;
                case 'mixed':
                    $query->whereHas('details', function($q) {
                        $q->where('is_non_inventory', true);
                    })->whereHas('details', function($q) {
                        $q->where('is_non_inventory', false);
                    });
                    break;
            }
        }

        // Filter by supplier
        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        // Filter by tanggal PO
        if ($request->filled('tanggal_po')) {
            $query->where('tanggal_po', $request->tanggal_po);
        }

        // Filter by tanggal dibutuhkan
        if ($request->filled('tanggal_dibutuhkan')) {
            $query->where('tanggal_dibutuhkan', $request->tanggal_dibutuhkan);
        }

        // Filter by date range
        if ($request->filled('date_range')) {
            $today = Carbon::today();

            switch ($request->date_range) {
                case 'today':
                    $query->whereDate('tanggal_po', $today);
                    break;
                case 'week':
                    $query->whereBetween('tanggal_po', [$today->startOfWeek(), $today->endOfWeek()]);
                    break;
                case 'month':
                    $query->whereBetween('tanggal_po', [$today->startOfMonth(), $today->endOfMonth()]);
                    break;
                case 'quarter':
                    $query->whereBetween('tanggal_po', [$today->startOfQuarter(), $today->endOfQuarter()]);
                    break;
            }
        }

        // Filter by created_at
        if ($request->filled('created_at')) {
            $query->whereDate('created_at', $request->created_at);
        }

        // Filter by PO number
        if ($request->filled('nomor_po')) {
            $query->where('nomor_po', 'like', '%' . $request->nomor_po . '%');
        }

        // Filter by attendance
        if ($request->filled('attendance')) {
            $query->where('attendance', 'like', '%' . $request->attendance . '%');
        }

        // Filter by part number
        if ($request->filled('nomor_part')) {
            $query->whereHas('details', function($q) use ($request) {
                $q->where('nomor_part', 'like', '%' . $request->nomor_part . '%');
            });
        }

        // Filter by due date
        if ($request->filled('due_date_filter')) {
            $today = Carbon::today();

            switch ($request->due_date_filter) {
                case 'overdue':
                    $query->where('tanggal_dibutuhkan', '<', $today)
                          ->whereNotIn('status', ['closed', 'cancelled']);
                    break;
                case 'due_soon':
                    $query->where('tanggal_dibutuhkan', '>=', $today)
                          ->where('tanggal_dibutuhkan', '<=', $today->copy()->addDays(3))
                          ->whereNotIn('status', ['closed', 'cancelled']);
                    break;
                case 'due_this_week':
                    $query->whereBetween('tanggal_dibutuhkan', [$today, $today->copy()->endOfWeek()])
                          ->whereNotIn('status', ['closed', 'cancelled']);
                    break;
                case 'due_this_month':
                    $query->whereBetween('tanggal_dibutuhkan', [$today, $today->copy()->endOfMonth()])
                          ->whereNotIn('status', ['closed', 'cancelled']);
                    break;
            }
        }

        // Filter by completion status (this will be applied after pagination)
        $completionStatus = $request->input('completion_status');

        $purchaseOrders = $query->paginate(10);

        // Calculate total amount for each PO and apply sorting if needed
        if ($sortBy === 'total_amount') {
            $purchaseOrders->getCollection()->transform(function ($po) {
                // Calculate total amount
                $subtotal = 0;
                $totalPPN = 0;
                $totalPPH23 = 0;
                foreach($po->details as $detail) {
                    $itemSubtotal = $detail->qty_ordered * $detail->unit_price;
                    $itemPPN = ($itemSubtotal * ($detail->ppn_percentage ?? 0)) / 100;
                    $itemPPH23 = ($itemSubtotal * ($detail->pph23_percentage ?? 0)) / 100;
                    $subtotal += $itemSubtotal;
                    $totalPPN += $itemPPN;
                    $totalPPH23 += $itemPPH23;
                }
                $discountTotal = $po->calculated_discount_total ?? 0;
                $subtotalAfterDiscount = max(0, $subtotal - $discountTotal);
                $biayaTambahanTotal = $po->biayaTambahan->sum('nominal');
                $grandTotal = $subtotalAfterDiscount + $totalPPN + $totalPPH23 + $biayaTambahanTotal;
                $po->calculated_total_amount = $grandTotal;
                return $po;
            });

            // Sort by calculated total amount
            $sorted = $purchaseOrders->getCollection()->sortBy('calculated_total_amount', SORT_REGULAR, $sortDirection === 'desc');
            $purchaseOrders->setCollection($sorted->values());
        }

        // Apply completion status filter after pagination
        if ($completionStatus) {
            $purchaseOrders->getCollection()->transform(function ($po) {
                $po->completion_percentage = $po->getCompletionPercentage();
                return $po;
            });

            $filtered = $purchaseOrders->getCollection()->filter(function ($po) use ($completionStatus) {
                switch ($completionStatus) {
                    case 'not_started':
                        return $po->completion_percentage == 0;
                    case 'in_progress':
                        return $po->completion_percentage > 0 && $po->completion_percentage < 100;
                    case 'completed':
                        return $po->completion_percentage == 100;
                    default:
                        return true;
                }
            });

            $purchaseOrders->setCollection($filtered);
        }

        $suppliers = MasterSupplier::orderBy('nama_supplier')->get();
        $statuses = PurchaseOrder::getStatusLabels();
        $priorities = PurchaseOrder::getPriorityLabels();
        // $spareparts = Sparepart::orderBy('nomor_part')->get();

        return view('purchase-order.index', compact('purchaseOrders', 'suppliers', 'statuses', 'priorities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers = MasterSupplier::orderBy('nama_supplier')->get();
        $jenisBarang = MasterJenisBarang::orderBy('nama_jenis')->get();
        $spareparts = Sparepart::with(['satuan'])
            ->orderBy('nama_part')
            ->get();
        $satuan = \App\Models\MasterSatuan::orderBy('nama_satuan')->get();
        $merek = \App\Models\MasterMerek::orderBy('nama_merek')->get();
        $biayaTambahan = MasterBiayaTambahan::orderBy('nama_biaya')->get();

        // Get Order Lists that can be used for PO creation
        $orderLists = OrderList::with(['details'])
            ->whereIn('status', [
                // OrderList::STATUS_DRAFT,
                OrderList::STATUS_SUBMITTED,
                OrderList::STATUS_PROCESSED_TO_PO,
                OrderList::STATUS_OUTSTANDING_PO
            ])
            ->where('masa_aktif', '>=', now()) // Belum expired
            ->orderBy('created_at', 'desc')
            ->get()
            ->filter(function($ol) {
                return $ol->canBeUsedForPO();
            });

        // Get all locations for delivery location selection
        $locations = \App\Models\MasterDataLokasi::orderBy('lokasi_nama')->get();

        $priorities = PurchaseOrder::getPriorityLabels();
        $poNumber = PurchaseOrder::generatePONumber();

        return view('purchase-order.create', compact('suppliers', 'jenisBarang', 'spareparts', 'satuan', 'merek', 'biayaTambahan', 'orderLists', 'priorities', 'poNumber', 'locations'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Debug: Log incoming request data
        \Log::info('PO CREATE: Request data received', [
            'all_data' => $request->all(),
            'pph23_percentage' => $request->input('pph23_percentage'),
            'ppn_percentage' => $request->input('ppn_percentage'),
            'details' => $request->input('details')
        ]);

        // Pre-process financial data to convert formatted numbers
        $this->convertFormattedNumbers($request);

        // Get jenis barang info for conditional validation
        $jenisBarang = MasterJenisBarang::findOrFail($request->jenis_barang_id);
        $isOthers = ($jenisBarang->nama_jenis === 'OTHERS');

        $validator = Validator::make($request->all(), [
            'nomor_po' => 'required|string|max:50|unique:purchase_orders,nomor_po',
            'action_type' => 'nullable|in:save,submit',
            'supplier_id' => 'required|exists:master_supplier,id',
            'jenis_barang_id' => 'required|exists:master_jenis_barang,id',
            'tanggal_po' => 'required|date',
            'tanggal_dibutuhkan' => 'required|date|after_or_equal:tanggal_po',
            'priority' => 'required|in:' . implode(',', array_keys(PurchaseOrder::getPriorityLabels())),
            'delivery_location_id' => 'nullable|exists:master_data_lokasi,id',
            'keterangan' => 'nullable|string',
            'remarks' => 'nullable|string',
            'payment_remarks' => 'nullable|string',
            'attendance' => 'nullable|string',
            'ppn_percentage' => 'nullable|numeric|min:0|max:100',
            'pph23_percentage' => 'nullable|numeric|min:0|max:100',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'discount_amount' => 'nullable|numeric|min:0',
            'order_list_ids' => 'nullable|array',
            'order_list_ids.*' => 'exists:order_list,id',
            'details' => 'required|array|min:1',
            'details.*.sparepart_id' => 'nullable|exists:master_sparepart,id',
            'details.*.merek_id' => 'required|exists:master_merek,id',
            'details.*.nomor_part' => $isOthers ? 'required|string|max:50' : 'nullable|string|max:50',
            'details.*.nama_part' => $isOthers ? 'required|string|max:255' : 'nullable|string|max:255',
            'details.*.nama_merek' => $isOthers ? 'required|string|max:100' : 'nullable|string|max:100',
            'details.*.satuan_id' => 'required|exists:master_satuan,id',
            'details.*.qty_requested' => 'required|integer|min:0',
            'details.*.qty_ordered' => 'required|integer|min:1',
            'details.*.unit_price' => 'required|numeric|min:0',
            'details.*.ppn_percentage' => 'nullable|numeric|min:0|max:100',
            'details.*.pph23_percentage' => 'nullable|numeric|min:0|max:100',
            'details.*.keterangan' => 'nullable|string',
            'details.*.is_non_inventory' => 'nullable|boolean',
            'details.*.manual_nomor_part' => 'nullable|string|max:50',
            'details.*.manual_nama_part' => 'nullable|string|max:255',
            'details.*.manual_nama_merek' => 'nullable|string|max:100',
            'biaya_tambahan' => 'nullable|array',
            'biaya_tambahan.*.master_biaya_tambahan_id' => 'nullable|exists:master_biaya_tambahan,id',
            'biaya_tambahan.*.nama_biaya' => 'nullable|string|max:150',
            'biaya_tambahan.*.nominal' => 'nullable|numeric|min:0',
            'biaya_tambahan.*.keterangan' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            \Log::error('PO CREATE: Validation failed', [
                'jenis_barang' => $jenisBarang->nama_jenis,
                'is_others' => $isOthers,
                'errors' => $validator->errors()->toArray(),
                'request_data' => $request->all()
            ]);

            // Add custom error messages for better user experience
            $errors = $validator->errors();
            if ($errors->has('details.*.merek_id')) {
                $errors->add('merek_required', 'Merek wajib dipilih untuk setiap item. Silakan pilih merek yang sesuai.');
            }

            return redirect()->back()
                ->withErrors($errors)
                ->withInput();
        }

        // Validate Order Lists if provided
        if ($request->filled('order_list_ids')) {
            $orderLists = OrderList::with(['details'])->whereIn('id', $request->order_list_ids)->get();

            foreach ($orderLists as $ol) {
                if (!$ol->canBeUsedForPO()) {
                    return redirect()->back()
                        ->withErrors(['order_list_ids' => "Order List {$ol->nomor_ol} tidak dapat digunakan karena sudah expired atau tidak memiliki quantity yang tersisa."])
                        ->withInput();
                }
            }
        }



        DB::beginTransaction();
        try {
            // Debug action_type
            \Log::info('PO Store - Action Type: ' . $request->input('action_type'));

            // Determine status based on action_type
            $status = $request->input('action_type') === 'submit' ?
                     PurchaseOrder::STATUS_SUBMITTED :
                     PurchaseOrder::STATUS_DRAFT;

            \Log::info('PO Store - Determined Status: ' . $status);

            // Get supplier info
            $supplier = MasterSupplier::findOrFail($request->supplier_id);

            // Calculate financial components
            $subtotal = 0;
            foreach ($request->details as $detail) {
                $subtotal += $detail['qty_ordered'] * $detail['unit_price'];
            }

            $discountPercentage = $request->discount_percentage ?? 0;
            $discountAmount = $request->discount_amount ?? 0;
            $ppnPercentage = $request->ppn_percentage ?? 0;
            $pph23Percentage = $request->pph23_percentage ?? 0;

            // Calculate discount
            $discountFromPercentage = ($subtotal * $discountPercentage) / 100;
            $totalDiscount = $discountFromPercentage + $discountAmount;

            // Calculate subtotal after discount
            $subtotalAfterDiscount = max(0, $subtotal - $totalDiscount);

            // Calculate PPN
            $ppnAmount = ($subtotalAfterDiscount * $ppnPercentage) / 100;

            // Calculate PPH23
            $pph23Amount = ($subtotalAfterDiscount * $pph23Percentage) / 100;

            // Calculate biaya tambahan
            $totalBiayaTambahan = 0;
            if ($request->filled('biaya_tambahan')) {
                foreach ($request->biaya_tambahan as $biaya) {
                    if (!empty($biaya['nominal']) && $biaya['nominal'] > 0) {
                        $totalBiayaTambahan += $biaya['nominal'];
                    }
                }
            }

            // Calculate grand total (including biaya tambahan)
            $grandTotal = $subtotalAfterDiscount + $ppnAmount + $pph23Amount + $totalBiayaTambahan;

            // Use the same variable for consistency
            $isManualInput = $isOthers;

            // Create PO
            $purchaseOrder = PurchaseOrder::create([
                'nomor_po' => $request->nomor_po,
                'supplier_id' => $request->supplier_id,
                'jenis_barang_id' => $request->jenis_barang_id,
                'is_manual_input' => $isManualInput,
                'supplier_name' => $supplier->nama_supplier,
                'supplier_address' => $supplier->alamat,
                'supplier_phone' => $supplier->telepon,
                'supplier_email' => $supplier->email,
                'tanggal_po' => $request->tanggal_po,
                'tanggal_dibutuhkan' => $request->tanggal_dibutuhkan,
                'status' => $status,
                'priority' => $request->priority,
                'keterangan' => $request->keterangan,
                'remarks' => $request->remarks,
                'payment_remarks' => $request->payment_remarks,
                'attendance' => $request->attendance,
                'ppn_percentage' => $ppnPercentage,
                'pph23_percentage' => $pph23Percentage,
                'discount_percentage' => $discountPercentage,
                'discount_amount' => $discountAmount,
                'calculated_subtotal' => $subtotal,
                'calculated_discount_total' => $totalDiscount,
                'calculated_subtotal_after_discount' => $subtotalAfterDiscount,
                'calculated_ppn_amount' => $ppnAmount,
                'calculated_pph23_amount' => $pph23Amount,
                'calculated_grand_total' => $grandTotal,
                'currency' => 'IDR',
                'lokasi_id' => Auth::user()->id_lokasi,
                'delivery_location_id' => $request->delivery_location_id,
                'created_by' => Auth::id(),
            ]);

            // Create PO details
            $nonInventoryCounter = 0; // Counter for non-inventory items that need auto-generation
            foreach ($request->details as $detail) {
                $satuan = \App\Models\MasterSatuan::findOrFail($detail['satuan_id']);

                // Calculate PPN/PPH amounts for all items
                $subtotal = $detail['qty_ordered'] * $detail['unit_price'];
                $ppnPercentage = (float)($detail['ppn_percentage'] ?? 0);
                $pph23Percentage = (float)($detail['pph23_percentage'] ?? 0);
                $ppnAmount = ($subtotal * $ppnPercentage) / 100;
                $pph23Amount = ($subtotal * $pph23Percentage) / 100;

                // Debug log for PPN/PPH calculation
                \Log::info('PO CREATE: PPN/PPH calculation', [
                    'detail' => $detail,
                    'subtotal' => $subtotal,
                    'ppn_percentage' => $ppnPercentage,
                    'pph23_percentage' => $pph23Percentage,
                    'ppn_amount' => $ppnAmount,
                    'pph23_amount' => $pph23Amount
                ]);

                // Debug log for data to be saved
                $detailData = [
                    'purchase_order_id' => $purchaseOrder->id,
                    'sparepart_id' => null,
                    'nomor_part' => $detail['nomor_part'],
                    'nama_part' => $detail['nama_part'],
                    'nama_merek' => $detail['nama_merek'],
                    'kode_merek' => $detail['kode_merek'] ?? null,
                    'nama_satuan' => $satuan->nama_satuan,
                    'kode_satuan' => $satuan->kode_satuan,
                    'qty_requested' => $detail['qty_requested'],
                    'qty_ordered' => $detail['qty_ordered'],
                    'unit_price' => $detail['unit_price'],
                    'ppn_percentage' => $ppnPercentage,
                    'pph23_percentage' => $pph23Percentage,
                    'ppn_amount' => $ppnAmount,
                    'pph23_amount' => $pph23Amount,
                    'keterangan' => $detail['keterangan'] ?? null,
                    'created_by' => Auth::id(),
                ];
                \Log::info('PO CREATE: Data to be saved', $detailData);

                // Check if this is a non-inventory item (global setting or individual)
                $poType = $request->input('po_type', 'inventory');
                $isNonInventory = ($poType === 'non-inventory') ||
                                 (isset($detail['is_non_inventory']) && $detail['is_non_inventory']);

                if ($isManualInput) {
                    // Manual input for "OTHERS" jenis barang
                    PurchaseOrderDetail::create($detailData);
                } else {
                    if ($isNonInventory) {
                        // Non-inventory item - check if sparepart already exists
                        $manualNomorPart = trim($detail['manual_nomor_part'] ?? '');
                        $manualNamaPart = $detail['manual_nama_part'] ?? '';
                        $manualNamaMerek = $detail['manual_nama_merek'] ?? '';

                        // Auto-generate nomor_part if empty with pattern "PO{timestamp}-{counter}"
                        // Using counter to ensure uniqueness within the same PO (starting from 001)
                        if (empty($manualNomorPart)) {
                            $timestamp = now()->format('YmdHis');
                            $nonInventoryCounter++;
                            $itemIndex = str_pad($nonInventoryCounter, 3, '0', STR_PAD_LEFT);
                            $manualNomorPart = 'NI' . $timestamp . '-' . $itemIndex;
                        }

                        // Try to find existing sparepart with same nomor_part
                        $sparepart = Sparepart::where('nomor_part', $manualNomorPart)
                                             ->where('is_non_inventory', true)
                                             ->first();

                        // Determine nama_part: use from sparepart if exists and not empty, otherwise use from request
                        $finalNamaPart = '';
                        if ($sparepart && !empty($sparepart->nama_part)) {
                            // Use nama_part from existing sparepart
                            $finalNamaPart = $sparepart->nama_part;
                        } else {
                            // Use nama_part from request (manual_nama_part)
                            $finalNamaPart = $manualNamaPart;

                            // If sparepart exists but nama_part is empty, update it
                            if ($sparepart && empty($sparepart->nama_part) && !empty($manualNamaPart)) {
                                $sparepart->update(['nama_part' => $manualNamaPart]);
                            }
                        }

                        if (!$sparepart) {
                            // Create new sparepart if doesn't exist
                            $sparepart = Sparepart::create([
                                'nomor_part' => $manualNomorPart,
                                'nama_part' => $finalNamaPart,
                                'ukuran_sparepart' => '',
                                'description_sparepart' => '',
                                'jenis_barang_id' => 8, // Use valid jenis_barang_id
                                'peringatan_stock' => 0,
                                'is_non_inventory' => true,
                                'created_by' => Auth::id()
                            ]);
                        }

                        // Get merek info for non-inventory items
                        $merek = \App\Models\MasterMerek::findOrFail($detail['merek_id']);

                        // Use the sparepart_id (either existing or newly created)
                        PurchaseOrderDetail::create([
                            'purchase_order_id' => $purchaseOrder->id,
                            'sparepart_id' => $sparepart->id,
                            'nomor_part' => $sparepart->nomor_part,
                            'nama_part' => $finalNamaPart,
                            'nama_merek' => $merek->nama_merek,
                            'kode_merek' => $merek->kode_merek,
                            'nama_satuan' => $satuan->nama_satuan,
                            'kode_satuan' => $satuan->kode_satuan,
                            'qty_requested' => $detail['qty_requested'],
                            'qty_ordered' => $detail['qty_ordered'],
                            'unit_price' => $detail['unit_price'],
                            'ppn_percentage' => $ppnPercentage,
                            'pph23_percentage' => $pph23Percentage,
                            'ppn_amount' => $ppnAmount,
                            'pph23_amount' => $pph23Amount,
                            'keterangan' => $detail['keterangan'] ?? null,
                            'is_non_inventory' => true,
                            'manual_nomor_part' => null,
                            'manual_nama_part' => null,
                            'manual_nama_merek' => null,
                            'created_by' => Auth::id(),
                        ]);
                    } else {
                        // Inventory item - use existing sparepart data
                        $sparepart = Sparepart::with(['satuan'])->findOrFail($detail['sparepart_id']);
                        $merek = \App\Models\MasterMerek::findOrFail($detail['merek_id']);

                        PurchaseOrderDetail::create([
                            'purchase_order_id' => $purchaseOrder->id,
                            'sparepart_id' => $detail['sparepart_id'],
                            'nomor_part' => $sparepart->nomor_part,
                            'nama_part' => $sparepart->nama_part,
                            'nama_merek' => $merek->nama_merek,
                            'kode_merek' => $merek->kode_merek,
                            'nama_satuan' => $satuan->nama_satuan,
                            'kode_satuan' => $satuan->kode_satuan,
                            'qty_requested' => $detail['qty_requested'],
                            'qty_ordered' => $detail['qty_ordered'],
                            'unit_price' => $detail['unit_price'],
                            'ppn_percentage' => $ppnPercentage,
                            'pph23_percentage' => $pph23Percentage,
                            'ppn_amount' => $ppnAmount,
                            'pph23_amount' => $pph23Amount,
                            'keterangan' => $detail['keterangan'] ?? null,
                            'is_non_inventory' => false,
                            'manual_nomor_part' => null,
                            'manual_nama_part' => null,
                            'manual_nama_merek' => null,
                            'created_by' => Auth::id(),
                        ]);
                    }
                }
            }

            // Attach Order Lists if provided and update OL quantities
            if ($request->filled('order_list_ids')) {
                $purchaseOrder->orderLists()->attach($request->order_list_ids);

                // Update OL quantities for items that came from OL
                foreach ($request->details as $detail) {
                    if (isset($detail['sparepart_id']) && $detail['sparepart_id']) {
                        foreach ($request->order_list_ids as $olId) {
                            $ol = OrderList::with(['details'])->find($olId);
                            if ($ol) {
                                $olDetail = $ol->details->where('sparepart_id', $detail['sparepart_id'])->first();
                                if ($olDetail) {
                                    $olDetail->update([
                                        'qty_po' => $olDetail->qty_po + $detail['qty_ordered']
                                    ]);

                                    // Create OrderListPo record to track PO information
                                    \App\Models\OrderListPo::create([
                                        'order_list_id' => $ol->id,
                                        'order_list_detail_id' => $olDetail->id,
                                        'nomor_po' => $purchaseOrder->nomor_po,
                                        'supplier_name' => $purchaseOrder->supplier_name ?: ($purchaseOrder->supplier ? $purchaseOrder->supplier->nama_supplier : '-'),
                                        'qty_po' => $detail['qty_ordered'],
                                        'tanggal_po' => $purchaseOrder->tanggal_po
                                    ]);
                                }
                            }
                        }
                    }
                }
            }

            // Create biaya tambahan if provided
            if ($request->filled('biaya_tambahan')) {
                foreach ($request->biaya_tambahan as $biaya) {
                    if (!empty($biaya['nominal']) && $biaya['nominal'] > 0) {
                        PurchaseOrderBiayaTambahan::create([
                            'purchase_order_id' => $purchaseOrder->id,
                            'master_biaya_tambahan_id' => $biaya['master_biaya_tambahan_id'],
                            'nama_biaya' => $biaya['nama_biaya'],
                            'nominal' => $biaya['nominal'],
                            'keterangan' => $biaya['keterangan'] ?? null,
                            'created_by' => Auth::id(),
                        ]);
                    }
                }
            }

            // Recalculate totals first, then calculate total amount
            $purchaseOrder->recalculateTotals();
            $purchaseOrder->calculateTotalAmount();

            DB::commit();

            activity()
                ->performedOn($purchaseOrder)
                ->log('Purchase Order created');

            $successMessage = $status === PurchaseOrder::STATUS_SUBMITTED ?
                             'Purchase Order berhasil dibuat dan disubmit!' :
                             'Purchase Order berhasil dibuat sebagai draft!';

            return redirect()->route('purchase-order.index')
                ->with('success', $successMessage);

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load([
            'details.sparepart',
            'supplier',
            'creator',
            'updater',
            'approver',
            'rejector',
            'orderLists',
            'biayaTambahan.masterBiayaTambahan'
        ]);

        return view('purchase-order.show', compact('purchaseOrder'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PurchaseOrder $purchaseOrder)
    {
        // Check if PO can be edited
        $canEditDraft = in_array($purchaseOrder->status, [PurchaseOrder::STATUS_DRAFT, PurchaseOrder::STATUS_REJECTED]);
        $canEditForRevision = $purchaseOrder->canBeRevised() && $purchaseOrder->canBeFullyEdited();

        if (!$canEditDraft && !$canEditForRevision) {
            return redirect()->route('purchase-order.show', $purchaseOrder)
                ->with('error', 'Purchase Order tidak dapat diedit dalam status ini atau sudah ada item yang diproses di DO/GR.');
        }

        $suppliers = MasterSupplier::orderBy('nama_supplier')->get();
        $jenisBarang = MasterJenisBarang::orderBy('nama_jenis')->get();
        $spareparts = Sparepart::with(['satuan'])
            ->orderBy('nama_part')
            ->get();
        $satuan = \App\Models\MasterSatuan::orderBy('nama_satuan')->get();
        $merek = \App\Models\MasterMerek::orderBy('nama_merek')->get();
        $biayaTambahan = MasterBiayaTambahan::orderBy('nama_biaya')->get();
        // Get Order Lists that can be used for PO creation
        // For edit, include already selected OLs even if fully processed
        $orderLists = OrderList::with(['details'])
            ->whereIn('status', [
                OrderList::STATUS_DRAFT,
                OrderList::STATUS_SUBMITTED,
                OrderList::STATUS_PROCESSED_TO_PO,
                OrderList::STATUS_OUTSTANDING_PO
            ])
            ->where(function($query) use ($purchaseOrder) {
                $query->where('masa_aktif', '>=', now()) // Belum expired
                      ->orWhereIn('id', $purchaseOrder->orderLists->pluck('id')); // Include already selected OLs
            })
            ->orderBy('created_at', 'desc')
            ->get()
            ->filter(function($ol) use ($purchaseOrder) {
                // Include if can be used for PO OR if already selected in this PO
                // For edit form, show all valid OLs even if none selected
                return $ol->canBeUsedForPO() || $purchaseOrder->orderLists->contains($ol->id) || $ol->status === OrderList::STATUS_SUBMITTED;
            });
        $priorities = PurchaseOrder::getPriorityLabels();

        // Get all locations for delivery location selection
        $locations = \App\Models\MasterDataLokasi::orderBy('lokasi_nama')->get();

        $purchaseOrder->load(['details.sparepart', 'orderLists', 'biayaTambahan.masterBiayaTambahan', 'jenisBarang']);

        // Prepare details for JavaScript
        $details = $purchaseOrder->details->map(function($detail) {
            return [
                'id' => $detail->id,
                'sparepart_id' => $detail->sparepart_id,
                'nomor_part' => $detail->nomor_part,
                'nama_part' => $detail->nama_part,
                'nama_merek' => $detail->nama_merek,
                'kode_merek' => $detail->kode_merek,
                'merek_id' => null, // Field tidak ada di database
                'satuan_id' => null, // Field tidak ada di database
                'qty_requested' => $detail->qty_requested,
                'qty_ordered' => $detail->qty_ordered,
                'unit_price' => $detail->unit_price,
                'ppn_percentage' => $detail->ppn_percentage,
                'pph23_percentage' => $detail->pph23_percentage,
                'ppn_amount' => $detail->ppn_amount,
                'pph23_amount' => $detail->pph23_amount,
                'keterangan' => $detail->keterangan,
                'is_non_inventory' => $detail->is_non_inventory,
                'is_revision' => $detail->is_revision
            ];
        });

        // Debug log for details mapping
        \Log::info('PO EDIT: Details mapping', [
            'details_count' => $details->count(),
            'first_detail' => $details->first(),
            'ppn_percentage' => $details->first()['ppn_percentage'] ?? 'NULL',
            'pph23_percentage' => $details->first()['pph23_percentage'] ?? 'NULL'
        ]);

        // Test raw detail data
        $firstDetail = $purchaseOrder->details->first();
        \Log::info('PO EDIT: Raw detail data', [
            'detail_id' => $firstDetail->id,
            'ppn_percentage_raw' => $firstDetail->ppn_percentage,
            'pph23_percentage_raw' => $firstDetail->pph23_percentage,
            'ppn_amount_raw' => $firstDetail->ppn_amount,
            'pph23_amount_raw' => $firstDetail->pph23_amount,
            'all_attributes' => $firstDetail->getAttributes()
        ]);

        return view('purchase-order.edit', compact('purchaseOrder', 'suppliers', 'jenisBarang', 'spareparts', 'satuan', 'merek', 'biayaTambahan', 'orderLists', 'priorities', 'locations', 'details'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PurchaseOrder $purchaseOrder)
    {
        \Log::info('PO UPDATE: Method called', [
            'po_id' => $purchaseOrder->id,
            'method' => $request->method(),
            'url' => $request->url()
        ]);

        // Debug: Log incoming request data
        \Log::info('PO UPDATE: Request data received', [
            'po_id' => $purchaseOrder->id,
            'biaya_tambahan' => $request->input('biaya_tambahan'),
            'details' => $request->input('details'),
            'all_data' => $request->all()
        ]);

        // Pre-process all formatted numbers
        $this->convertFormattedNumbers($request);

        // Debug: Log PPH23 value after conversion
        \Log::info('PO UPDATE: PPH23 after conversion', [
            'pph23_percentage' => $request->input('pph23_percentage'),
            'type' => gettype($request->input('pph23_percentage')),
            'all_data' => $request->all()
        ]);

        // Debug action_type
        \Log::info('PO Update - Action Type: ' . $request->input('action_type'));

        // Determine if we should submit the PO
        $shouldSubmit = $request->input('action_type') === 'submit';

        // Check if PO can be edited (only for update action, not submit)
        $canEditDraft = in_array($purchaseOrder->status, [PurchaseOrder::STATUS_DRAFT, PurchaseOrder::STATUS_REJECTED]);
        $canEditForRevision = $purchaseOrder->canBeRevised() && $purchaseOrder->canBeFullyEdited();

        if (!$shouldSubmit && !$canEditDraft && !$canEditForRevision) {
            return redirect()->route('purchase-order.show', $purchaseOrder)
                ->with('error', 'Purchase Order tidak dapat diedit dalam status ini atau sudah ada item yang diproses di DO/GR.');
        }

        // Get jenis barang info for conditional validation
        $jenisBarang = MasterJenisBarang::findOrFail($request->jenis_barang_id);
        $isOthers = ($jenisBarang->nama_jenis === 'OTHERS');

        $validator = Validator::make($request->all(), [
            'nomor_po' => [
                'required',
                'string',
                'max:50',
                Rule::unique('purchase_orders', 'nomor_po')->ignore($purchaseOrder->id),
            ],
            'action_type' => 'nullable|in:update,submit',
            'supplier_id' => 'required|exists:master_supplier,id',
            'jenis_barang_id' => 'required|exists:master_jenis_barang,id',
            'tanggal_po' => 'required|date',
            'tanggal_dibutuhkan' => 'required|date|after_or_equal:tanggal_po',
            'priority' => 'required|in:' . implode(',', array_keys(PurchaseOrder::getPriorityLabels())),
            'delivery_location_id' => 'nullable|exists:master_data_lokasi,id',
            'keterangan' => 'nullable|string',
            'remarks' => 'nullable|string',
            'payment_remarks' => 'nullable|string',
            'attendance' => 'nullable|string',
            'ppn_percentage' => 'nullable|numeric|min:0|max:100',
            'pph23_percentage' => 'nullable|numeric|min:0|max:100',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'discount_amount' => 'nullable|numeric|min:0',
            'order_list_ids' => 'nullable|array',
            'order_list_ids.*' => 'exists:order_list,id',
            'details' => 'required|array|min:1',
            'details.*.sparepart_id' => 'nullable|exists:master_sparepart,id',
            'details.*.merek_id' => 'required|exists:master_merek,id',
            'details.*.nomor_part' => $isOthers ? 'required|string|max:50' : 'nullable|string|max:50',
            'details.*.nama_part' => $isOthers ? 'required|string|max:255' : 'nullable|string|max:255',
            'details.*.nama_merek' => $isOthers ? 'required|string|max:100' : 'nullable|string|max:100',
            'details.*.satuan_id' => 'required|exists:master_satuan,id',
            'details.*.qty_requested' => 'required|integer|min:0',
            'details.*.qty_ordered' => 'required|integer|min:1',
            'details.*.unit_price' => 'required|numeric|min:0',
            'details.*.ppn_percentage' => 'nullable|numeric|min:0|max:100',
            'details.*.pph23_percentage' => 'nullable|numeric|min:0|max:100',
            'details.*.keterangan' => 'nullable|string',
            'details.*.is_non_inventory' => 'nullable|boolean',
            'details.*.manual_nomor_part' => 'nullable|string|max:50',
            'details.*.manual_nama_part' => 'nullable|string|max:255',
            'details.*.manual_nama_merek' => 'nullable|string|max:100',
            'biaya_tambahan' => 'nullable|array',
            'biaya_tambahan.*.master_biaya_tambahan_id' => 'nullable|exists:master_biaya_tambahan,id',
            'biaya_tambahan.*.nama_biaya' => 'nullable|string|max:150',
            'biaya_tambahan.*.nominal' => 'nullable|numeric|min:0',
            'biaya_tambahan.*.keterangan' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            \Log::error('PO UPDATE: Validation failed', [
                'errors' => $validator->errors(),
                'input' => $request->all()
            ]);

            // Add custom error messages for better user experience
            $errors = $validator->errors();
            if ($errors->has('details.*.merek_id')) {
                $errors->add('merek_required', 'Merek wajib dipilih untuk setiap item. Silakan pilih merek yang sesuai.');
            }

            return redirect()->back()
                ->withErrors($errors)
                ->withInput();
        }

        // Validate Order Lists if provided
        if ($request->filled('order_list_ids')) {
            \Log::info('PO UPDATE: Validating Order Lists', [
                'order_list_ids' => $request->order_list_ids
            ]);

            $orderLists = OrderList::with(['details'])->whereIn('id', $request->order_list_ids)->get();
            $validOrderListIds = [];

            foreach ($orderLists as $ol) {
                \Log::info('PO UPDATE: Checking Order List', [
                    'ol_id' => $ol->id,
                    'ol_nomor' => $ol->nomor_ol,
                    'can_be_used' => $ol->canBeUsedForPO(),
                    'status' => $ol->status
                ]);

                if ($ol->canBeUsedForPO()) {
                    $validOrderListIds[] = $ol->id;
                } else {
                    \Log::warning('PO UPDATE: Order List cannot be used, removing from request', [
                        'ol_id' => $ol->id,
                        'ol_nomor' => $ol->nomor_ol,
                        'status' => $ol->status
                    ]);
                }
            }

            // Update request with only valid Order Lists
            $request->merge(['order_list_ids' => $validOrderListIds]);

            \Log::info('PO UPDATE: Valid Order Lists after filtering', [
                'valid_order_list_ids' => $validOrderListIds
            ]);
        }

        \Log::info('PO UPDATE: Starting database transaction');
        DB::beginTransaction();
        try {
            // Get supplier info
            $supplier = MasterSupplier::findOrFail($request->supplier_id);

            // Calculate financial components
            $subtotal = 0;
            foreach ($request->details as $detail) {
                $subtotal += $detail['qty_ordered'] * $detail['unit_price'];
            }

            $discountPercentage = $request->discount_percentage ?? 0;
            $discountAmount = $request->discount_amount ?? 0;
            $ppnPercentage = $request->ppn_percentage ?? 0;
            $pph23Percentage = $request->pph23_percentage ?? 0;

            // Calculate discount
            $discountFromPercentage = ($subtotal * $discountPercentage) / 100;
            $totalDiscount = $discountFromPercentage + $discountAmount;

            // Calculate subtotal after discount
            $subtotalAfterDiscount = max(0, $subtotal - $totalDiscount);

            // Calculate PPN
            $ppnAmount = ($subtotalAfterDiscount * $ppnPercentage) / 100;

            // Calculate PPH23
            $pph23Amount = ($subtotalAfterDiscount * $pph23Percentage) / 100;

            // Calculate biaya tambahan
            $totalBiayaTambahan = 0;
            if ($request->filled('biaya_tambahan')) {
                foreach ($request->biaya_tambahan as $biaya) {
                    if (!empty($biaya['nominal']) && $biaya['nominal'] > 0) {
                        $totalBiayaTambahan += $biaya['nominal'];
                    }
                }
            }

            // Calculate grand total (including biaya tambahan)
            $grandTotal = $subtotalAfterDiscount + $ppnAmount + $pph23Amount + $totalBiayaTambahan;

            // Check if jenis barang is "OTHERS" (manual input)
            $jenisBarang = MasterJenisBarang::findOrFail($request->jenis_barang_id);
            $isManualInput = ($jenisBarang->nama_jenis === 'OTHERS');

            // Prepare update data
            $updateData = [
                'nomor_po' => $request->nomor_po,
                'supplier_id' => $request->supplier_id,
                'jenis_barang_id' => $request->jenis_barang_id,
                'is_manual_input' => $isManualInput,
                'supplier_name' => $supplier->nama_supplier,
                'supplier_address' => $supplier->alamat,
                'supplier_phone' => $supplier->telepon,
                'supplier_email' => $supplier->email,
                'tanggal_po' => $request->tanggal_po,
                'tanggal_dibutuhkan' => $request->tanggal_dibutuhkan,
                'priority' => $request->priority,
                'keterangan' => $request->keterangan,
                'remarks' => $request->remarks,
                'payment_remarks' => $request->payment_remarks,
                'attendance' => $request->attendance,
                'ppn_percentage' => $ppnPercentage,
                'pph23_percentage' => $pph23Percentage,
                'discount_percentage' => $discountPercentage,
                'discount_amount' => $discountAmount,
                'calculated_subtotal' => $subtotal,
                'calculated_discount_total' => $totalDiscount,
                'calculated_subtotal_after_discount' => $subtotalAfterDiscount,
                'calculated_ppn_amount' => $ppnAmount,
                'calculated_pph23_amount' => $pph23Amount,
                'calculated_grand_total' => $grandTotal,
                'updated_by' => Auth::id(),
            ];

            // Add status if submitting
            if ($shouldSubmit) {
                $updateData['status'] = PurchaseOrder::STATUS_SUBMITTED;
            }

            // Check if this is a revision (PO can be revised and fully edited)
            $isRevision = $canEditForRevision && !$canEditDraft;

            if ($isRevision) {
                // Create revision record before updating
                $purchaseOrder->createRevision('Full edit - items not in DO/GR', []);
            }

            // Update PO
            $purchaseOrder->update($updateData);

            // Delete existing details
            $purchaseOrder->details()->delete();

            // Create new PO details
            $nonInventoryCounter = 0; // Counter for non-inventory items that need auto-generation
            foreach ($request->details as $detail) {
                $satuan = \App\Models\MasterSatuan::findOrFail($detail['satuan_id']);

                // Calculate PPN/PPH amounts for all items
                $subtotal = $detail['qty_ordered'] * $detail['unit_price'];
                $ppnPercentage = (float)($detail['ppn_percentage'] ?? 0);
                $pph23Percentage = (float)($detail['pph23_percentage'] ?? 0);
                $ppnAmount = ($subtotal * $ppnPercentage) / 100;
                $pph23Amount = ($subtotal * $pph23Percentage) / 100;

                // Check if this is a non-inventory item (global setting or individual)
                $poType = $request->input('po_type', 'inventory');
                $isNonInventory = ($poType === 'non-inventory') ||
                                 (isset($detail['is_non_inventory']) && $detail['is_non_inventory']);

                if ($isManualInput) {
                    // Manual input for "OTHERS" jenis barang
                    PurchaseOrderDetail::create([
                        'purchase_order_id' => $purchaseOrder->id,
                        'sparepart_id' => null,
                        'nomor_part' => $detail['nomor_part'],
                        'nama_part' => $detail['nama_part'],
                        'nama_merek' => $detail['nama_merek'],
                        'kode_merek' => $detail['kode_merek'] ?? null,
                        'nama_satuan' => $satuan->nama_satuan,
                        'kode_satuan' => $satuan->kode_satuan,
                        'qty_requested' => $detail['qty_requested'],
                        'qty_ordered' => $detail['qty_ordered'],
                        'unit_price' => $detail['unit_price'],
                        'ppn_percentage' => $ppnPercentage,
                        'pph23_percentage' => $pph23Percentage,
                        'ppn_amount' => $ppnAmount,
                        'pph23_amount' => $pph23Amount,
                        'keterangan' => $detail['keterangan'] ?? null,
                        'created_by' => Auth::id(),
                    ]);
                } else {
                    if ($isNonInventory) {
                        // Non-inventory item - check if sparepart already exists
                        $manualNomorPart = trim($detail['manual_nomor_part'] ?? '');
                        $manualNamaPart = $detail['manual_nama_part'] ?? '';
                        $manualNamaMerek = $detail['manual_nama_merek'] ?? '';

                        // Auto-generate nomor_part if empty with pattern "PO{timestamp}-{counter}"
                        // Using counter to ensure uniqueness within the same PO (starting from 001)
                        if (empty($manualNomorPart)) {
                            $timestamp = now()->format('YmdHis');
                            $nonInventoryCounter++;
                            $itemIndex = str_pad($nonInventoryCounter, 3, '0', STR_PAD_LEFT);
                            $manualNomorPart = 'NI' . $timestamp . '-' . $itemIndex;
                        }

                        // Try to find existing sparepart with same nomor_part
                        $sparepart = Sparepart::where('nomor_part', $manualNomorPart)
                                             ->where('is_non_inventory', true)
                                             ->first();

                        // Determine nama_part: use from sparepart if exists and not empty, otherwise use from request
                        $finalNamaPart = '';
                        if ($sparepart && !empty($sparepart->nama_part)) {
                            // Use nama_part from existing sparepart
                            $finalNamaPart = $sparepart->nama_part;
                        } else {
                            // Use nama_part from request (manual_nama_part)
                            $finalNamaPart = $manualNamaPart;

                            // If sparepart exists but nama_part is empty, update it
                            if ($sparepart && empty($sparepart->nama_part) && !empty($manualNamaPart)) {
                                $sparepart->update(['nama_part' => $manualNamaPart]);
                            }
                        }

                        if (!$sparepart) {
                            // Create new sparepart if doesn't exist
                            $sparepart = Sparepart::create([
                                'nomor_part' => $manualNomorPart,
                                'nama_part' => $finalNamaPart,
                                'ukuran_sparepart' => '',
                                'description_sparepart' => '',
                                'jenis_barang_id' => 8, // Use valid jenis_barang_id
                                'peringatan_stock' => 0,
                                'is_non_inventory' => true,
                                'created_by' => Auth::id()
                            ]);
                        }

                        // Get merek info for non-inventory items
                        $merek = \App\Models\MasterMerek::findOrFail($detail['merek_id']);

                        // Use the sparepart_id (either existing or newly created)
                        PurchaseOrderDetail::create([
                            'purchase_order_id' => $purchaseOrder->id,
                            'sparepart_id' => $sparepart->id,
                            'nomor_part' => $sparepart->nomor_part,
                            'nama_part' => $finalNamaPart,
                            'nama_merek' => $merek->nama_merek,
                            'kode_merek' => $merek->kode_merek,
                            'nama_satuan' => $satuan->nama_satuan,
                            'kode_satuan' => $satuan->kode_satuan,
                            'qty_requested' => $detail['qty_requested'],
                            'qty_ordered' => $detail['qty_ordered'],
                            'unit_price' => $detail['unit_price'],
                            'ppn_percentage' => $ppnPercentage,
                            'pph23_percentage' => $pph23Percentage,
                            'ppn_amount' => $ppnAmount,
                            'pph23_amount' => $pph23Amount,
                            'keterangan' => $detail['keterangan'] ?? null,
                            'is_non_inventory' => true,
                            'manual_nomor_part' => null,
                            'manual_nama_part' => null,
                            'manual_nama_merek' => null,
                            'created_by' => Auth::id(),
                        ]);
                    } else {
                        // Inventory item - use existing sparepart data
                        $sparepart = Sparepart::with(['satuan'])->findOrFail($detail['sparepart_id']);
                        $merek = \App\Models\MasterMerek::findOrFail($detail['merek_id']);

                        PurchaseOrderDetail::create([
                            'purchase_order_id' => $purchaseOrder->id,
                            'sparepart_id' => $detail['sparepart_id'],
                            'nomor_part' => $sparepart->nomor_part,
                            'nama_part' => $sparepart->nama_part,
                            'nama_merek' => $merek->nama_merek,
                            'kode_merek' => $merek->kode_merek,
                            'nama_satuan' => $satuan->nama_satuan,
                            'kode_satuan' => $satuan->kode_satuan,
                            'qty_requested' => $detail['qty_requested'],
                            'qty_ordered' => $detail['qty_ordered'],
                            'unit_price' => $detail['unit_price'],
                            'ppn_percentage' => $ppnPercentage,
                            'pph23_percentage' => $pph23Percentage,
                            'ppn_amount' => $ppnAmount,
                            'pph23_amount' => $pph23Amount,
                            'keterangan' => $detail['keterangan'] ?? null,
                            'is_non_inventory' => false,
                            'manual_nomor_part' => null,
                            'manual_nama_part' => null,
                            'manual_nama_merek' => null,
                            'created_by' => Auth::id(),
                        ]);
                    }
                }
            }

            // Sync Order Lists
            $purchaseOrder->orderLists()->sync($request->order_list_ids ?? []);

            // Delete existing biaya tambahan
            $purchaseOrder->biayaTambahan()->delete();

            // Create new biaya tambahan if provided
            if ($request->filled('biaya_tambahan')) {
                foreach ($request->biaya_tambahan as $biaya) {
                    if (!empty($biaya['nominal']) && $biaya['nominal'] > 0) {
                        PurchaseOrderBiayaTambahan::create([
                            'purchase_order_id' => $purchaseOrder->id,
                            'master_biaya_tambahan_id' => $biaya['master_biaya_tambahan_id'],
                            'nama_biaya' => $biaya['nama_biaya'],
                            'nominal' => $biaya['nominal'],
                            'keterangan' => $biaya['keterangan'] ?? null,
                            'created_by' => Auth::id(),
                        ]);
                    }
                }
            }

            // Recalculate totals first, then calculate total amount
            $purchaseOrder->recalculateTotals();
            $purchaseOrder->calculateTotalAmount();

            DB::commit();

            activity()
                ->performedOn($purchaseOrder)
                ->log('Purchase Order updated');

            \Log::info('PO UPDATE: Success - redirecting to show page', [
                'po_id' => $purchaseOrder->id,
                'status' => $purchaseOrder->status
            ]);

            if ($isRevision) {
                $successMessage = $shouldSubmit ?
                                 'Purchase Order berhasil direvisi dan disubmit!' :
                                 'Purchase Order berhasil direvisi!';
            } else {
                $successMessage = $shouldSubmit ?
                                 'Purchase Order berhasil diperbarui dan disubmit!' :
                                 'Purchase Order berhasil diperbarui!';
            }

            return redirect()->route('purchase-order.show', $purchaseOrder)
                ->with('success', $successMessage);

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PurchaseOrder $purchaseOrder)
    {
        // Check if PO can be deleted
        if (!in_array($purchaseOrder->status, [PurchaseOrder::STATUS_DRAFT, PurchaseOrder::STATUS_REJECTED])) {
            return redirect()->route('purchase-order.show', $purchaseOrder)
                ->with('error', 'Purchase Order tidak dapat dihapus dalam status ini.');
        }

        try {
            $purchaseOrder->update(['deleted_by' => Auth::id()]);
            $purchaseOrder->delete();

            activity()
                ->performedOn($purchaseOrder)
                ->log('Purchase Order deleted');

            return redirect()->route('purchase-order.index')
                ->with('success', 'Purchase Order berhasil dihapus.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Acknowledge PO
     */
    public function acknowledge(PurchaseOrder $purchaseOrder)
    {
        // if (!$purchaseOrder->canBeAcknowledged()) {
        //     return redirect()->back()
        //         ->with('error', 'Purchase Order tidak dapat diakui dalam status ini.');
        // }

        try {
            $purchaseOrder->update([
                'status' => PurchaseOrder::STATUS_ACKNOWLEDGED,
                'acknowledged_by' => Auth::id(),
                'acknowledged_at' => now(),
                'updated_by' => Auth::id(),
            ]);

            Log::info('PO ACKNOWLEDGE: Status berhasil diupdate', [
                'po_id' => $purchaseOrder->id,
                'status_sesudah' => $purchaseOrder->status,
                'user_id' => Auth::id(),
            ]);

            activity()
                ->performedOn($purchaseOrder)
                ->log('Purchase Order acknowledged');

            return redirect()->back()
                ->with('success', 'Purchase Order berhasil diakui.');

        } catch (\Exception $e) {
            Log::error('PO ACKNOWLEDGE: Error saat acknowledge', [
                'po_id' => $purchaseOrder->id,
                'error' => $e->getMessage(),
                'user_id' => Auth::id(),
            ]);
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Submit PO for approval
     */
    public function submit(PurchaseOrder $purchaseOrder)
    {
        Log::info('PO SUBMIT: Mulai submit', [
            'po_id' => $purchaseOrder->id,
            'status_sebelum' => $purchaseOrder->status,
            'user_id' => Auth::id(),
        ]);
        if (!$purchaseOrder->canBeSubmitted()) {
            Log::warning('PO SUBMIT: Tidak bisa submit', [
                'po_id' => $purchaseOrder->id,
                'status' => $purchaseOrder->status,
                'user_id' => Auth::id(),
            ]);
            return redirect()->back()
                ->with('error', 'Purchase Order tidak dapat disubmit dalam status ini.');
        }

        try {
            $purchaseOrder->update([
                'status' => PurchaseOrder::STATUS_SUBMITTED,
                'updated_by' => Auth::id(),
            ]);

            Log::info('PO SUBMIT: Status berhasil diupdate', [
                'po_id' => $purchaseOrder->id,
                'status_sesudah' => $purchaseOrder->status,
                'user_id' => Auth::id(),
            ]);

            activity()
                ->performedOn($purchaseOrder)
                ->log('Purchase Order submitted for approval');

            return redirect()->back()
                ->with('success', 'Purchase Order berhasil disubmit untuk approval.');

        } catch (\Exception $e) {
            Log::error('PO SUBMIT: Error saat submit', [
                'po_id' => $purchaseOrder->id,
                'error' => $e->getMessage(),
                'user_id' => Auth::id(),
            ]);
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Approve PO
     */
    public function approve(PurchaseOrder $purchaseOrder)
    {
        if (!$purchaseOrder->canBeApproved()) {
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Purchase Order tidak dapat diapprove dalam status ini.']);
            }
            return redirect()->back()
                ->with('error', 'Purchase Order tidak dapat diapprove dalam status ini.');
        }

        try {
            $purchaseOrder->update([
                'status' => PurchaseOrder::STATUS_APPROVED,
                'approved_by' => Auth::id(),
                'approved_at' => now(),
                'updated_by' => Auth::id(),
            ]);

            activity()
                ->performedOn($purchaseOrder)
                ->log('Purchase Order approved');

            if (request()->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'Purchase Order berhasil diapprove.']);
            }

            return redirect()->back()
                ->with('success', 'Purchase Order berhasil diapprove.');

        } catch (\Exception $e) {
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()]);
            }
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Reject PO
     */
    public function reject(Request $request, PurchaseOrder $purchaseOrder)
    {
        if (!$purchaseOrder->canBeRejected()) {
            return redirect()->back()
                ->with('error', 'Purchase Order tidak dapat direject dalam status ini.');
        }

        $validator = Validator::make($request->all(), [
            'rejection_reason' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $purchaseOrder->update([
                'status' => PurchaseOrder::STATUS_REJECTED,
                'rejection_reason' => $request->rejection_reason,
                'rejected_by' => Auth::id(),
                'rejected_at' => now(),
                'updated_by' => Auth::id(),
            ]);

            // Update qty_po in order_list_detail back to 0 for rejected PO
            $poItems = \DB::table('order_list_po')
                ->where('nomor_po', $purchaseOrder->nomor_po)
                ->get();

            foreach ($poItems as $poItem) {
                $olDetail = \App\Models\OrderListDetail::find($poItem->order_list_detail_id);
                if ($olDetail) {
                    $olDetail->update([
                        'qty_po' => 0,
                        'remaining_qty' => $olDetail->jumlah_permintaan
                    ]);
                }
            }

            activity()
                ->performedOn($purchaseOrder)
                ->log('Purchase Order rejected');

            DB::commit();
            return redirect()->back()
                ->with('success', 'Purchase Order berhasil direject.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Process PO
     */
    public function process(PurchaseOrder $purchaseOrder)
    {
        if (!$purchaseOrder->canBeProcessed()) {
            return redirect()->back()
                ->with('error', 'Purchase Order tidak dapat diproses dalam status ini.');
        }

        try {
            $purchaseOrder->update([
                'status' => PurchaseOrder::STATUS_PROCESSED,
                'updated_by' => Auth::id(),
            ]);

            activity()
                ->performedOn($purchaseOrder)
                ->log('Purchase Order processed');

            return redirect()->back()
                ->with('success', 'Purchase Order berhasil diproses.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Close PO
     */
    public function close(PurchaseOrder $purchaseOrder)
    {
        if (!$purchaseOrder->canBeClosed()) {
            return redirect()->back()
                ->with('error', 'Purchase Order tidak dapat ditutup dalam status ini.');
        }

        try {
            $purchaseOrder->update([
                'status' => PurchaseOrder::STATUS_CLOSED,
                'updated_by' => Auth::id(),
            ]);

            activity()
                ->performedOn($purchaseOrder)
                ->log('Purchase Order closed');

            return redirect()->back()
                ->with('success', 'Purchase Order berhasil ditutup.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Cancel PO
     */
    public function cancel(PurchaseOrder $purchaseOrder)
    {
        if (!$purchaseOrder->canBeCancelled()) {
            return redirect()->back()
                ->with('error', 'Purchase Order tidak dapat dibatalkan dalam status ini.');
        }

        try {
            DB::beginTransaction();

            $purchaseOrder->update([
                'status' => PurchaseOrder::STATUS_CANCELLED,
                'updated_by' => Auth::id(),
            ]);

            // Update qty_po in order_list_detail back to 0 for cancelled PO
            $poItems = \DB::table('order_list_po')
                ->where('nomor_po', $purchaseOrder->nomor_po)
                ->get();

            foreach ($poItems as $poItem) {
                $olDetail = \App\Models\OrderListDetail::find($poItem->order_list_detail_id);
                if ($olDetail) {
                    $olDetail->update([
                        'qty_po' => 0,
                        'remaining_qty' => $olDetail->jumlah_permintaan
                    ]);
                }
            }

            activity()
                ->performedOn($purchaseOrder)
                ->log('Purchase Order cancelled');

            DB::commit();
            return redirect()->back()
                ->with('success', 'Purchase Order berhasil dibatalkan.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Check if Purchase Order can be revised (AJAX endpoint)
     */
    public function checkRevisionEligibility(PurchaseOrder $purchaseOrder)
    {
        // Check basic revision eligibility
        if (!$purchaseOrder->canBeRevised()) {
            return response()->json([
                'can_revise' => false,
                'message' => 'Purchase Order tidak dapat direvisi karena status tidak sesuai!'
            ]);
        }

        // Check if PO has related GR
        $relatedData = $purchaseOrder->hasRelatedGoodsReceipt();

        if ($relatedData['has_gr']) {
            $message = 'Purchase Order tidak dapat direvisi karena sudah dibuatkan GR dengan nomor: ' . implode(', ', $relatedData['gr_numbers']) . '. Harap cancel GR tersebut terlebih dahulu.';

            return response()->json([
                'can_revise' => false,
                'message' => $message,
                'related_data' => $relatedData
            ]);
        }

        return response()->json([
            'can_revise' => true,
            'message' => 'Purchase Order dapat direvisi.'
        ]);
    }

    /**
     * Show revision form
     */
    public function showRevisionForm(PurchaseOrder $purchaseOrder)
    {
        if (!$purchaseOrder->canBeRevised()) {
            return redirect()->back()
                ->with('error', 'Purchase Order ini tidak dapat direvisi.');
        }

        // Check if PO has related GR
        $relatedData = $purchaseOrder->hasRelatedGoodsReceipt();
        if ($relatedData['has_gr']) {
            $message = 'Purchase Order tidak dapat direvisi karena sudah dibuatkan GR dengan nomor: ' . implode(', ', $relatedData['gr_numbers']) . '. Harap cancel GR tersebut terlebih dahulu.';

            return redirect()->back()
                ->with('error', $message);
        }

        // Check if PO can be fully edited (no items in DO or GR)
        $canBeFullyEdited = $purchaseOrder->canBeFullyEdited();

        // If can be fully edited, redirect to edit form instead of revision form
        // if ($canBeFullyEdited) {
            return redirect()->route('purchase-order.edit', $purchaseOrder)
                ->with('info', 'Purchase Order dapat diedit secara penuh karena belum ada item yang diproses di DO atau GR.');
        // }

        // return view('purchase-order.revision-form', compact('purchaseOrder'));
    }

    /**
     * Create revision
     */
    public function createRevision(Request $request, PurchaseOrder $purchaseOrder)
    {
        try {
            $request->validate([
                'revision_reason' => 'required|string|max:500',
                'details' => 'required|array'
            ]);

            if (!$purchaseOrder->canBeRevised()) {
                return redirect()->back()
                    ->with('error', 'Purchase Order ini tidak dapat direvisi.');
            }

            // Prepare updated details
            $updatedDetails = [];
            foreach ($request->details as $detailId => $detailData) {
                $originalDetail = $purchaseOrder->details()->find($detailId);
                if ($originalDetail) {
                    $changes = [];

                    // Check if qty_ordered changed
                    if (isset($detailData['qty_ordered'])) {
                        // Remove thousand separators from formatted number
                        $qtyValue = str_replace(['.', ','], '', $detailData['qty_ordered']);
                        $qtyValue = (int) $qtyValue;

                        if ($qtyValue != $originalDetail->qty_ordered) {
                            $changes['qty_ordered'] = $qtyValue;
                        }
                    }

                    // Check if unit_price changed
                    if (isset($detailData['unit_price'])) {
                        // Remove thousand separators from formatted number
                        $priceValue = str_replace(['.', ','], '', $detailData['unit_price']);
                        $priceValue = (float) $priceValue;

                        if ($priceValue != $originalDetail->unit_price) {
                            $changes['unit_price'] = $priceValue;
                        }
                    }

                    if (!empty($changes)) {
                        $updatedDetails[$detailId] = $changes;
                    }
                }
            }

            if (empty($updatedDetails)) {
                return redirect()->back()
                    ->with('error', 'Tidak ada perubahan yang dilakukan.');
            }

            // Create revision
            $purchaseOrder->createRevision($request->revision_reason, $updatedDetails);

            return redirect()->route('purchase-order.show', $purchaseOrder->id)
                ->with('success', 'Revisi Purchase Order berhasil dibuat.');

        } catch (\Exception $e) {
            Log::error('Error creating PO revision: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat membuat revisi Purchase Order.');
        }
    }

    /**
     * Show revision history
     */
    public function revisionHistory(PurchaseOrder $purchaseOrder)
    {
        $revisions = $purchaseOrder->revisionHistory()->orderBy('revisi_no', 'desc')->get();

        return view('purchase-order.revision-history', compact('purchaseOrder', 'revisions'));
    }

    /**
     * Show PO dashboard with analytics
     */
    public function dashboard()
    {
        $user = Auth::user();
        $lokasiId = $user->id_lokasi;

        // Get current month and year
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        // PO Statistics
        $totalPO = PurchaseOrder::byLokasi()->count();
        $draftPO = PurchaseOrder::byLokasi()->draft()->count();
        $submittedPO = PurchaseOrder::byLokasi()->submitted()->count();
        $approvedPO = PurchaseOrder::byLokasi()->approved()->count();
        $rejectedPO = PurchaseOrder::byLokasi()->rejected()->count();
        $processedPO = PurchaseOrder::byLokasi()->processed()->count();
        $closedPO = PurchaseOrder::byLokasi()->closed()->count();

        // Monthly PO Count
        $monthlyPO = PurchaseOrder::byLokasi()
            ->whereYear('created_at', $currentYear)
            ->whereMonth('created_at', $currentMonth)
            ->count();

        // Total PO Value
        $totalPOValue = PurchaseOrder::byLokasi()->sum('total_amount');
        $monthlyPOValue = PurchaseOrder::byLokasi()
            ->whereYear('created_at', $currentYear)
            ->whereMonth('created_at', $currentMonth)
            ->sum('total_amount');

        // Urgent PO Count
        $urgentPO = PurchaseOrder::byLokasi()->urgent()->count();

        // Recent PO (last 10)
        $recentPO = PurchaseOrder::with(['supplier', 'creator'])
            ->byLokasi()
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // PO by Status Chart Data
        $poByStatus = [
            'Draft' => $draftPO,
            'Submitted' => $submittedPO,
            'Approved' => $approvedPO,
            'Rejected' => $rejectedPO,
            'Processed' => $processedPO,
            'Closed' => $closedPO,
        ];

        // PO by Priority Chart Data
        $poByPriority = [
            'Low' => PurchaseOrder::byLokasi()->byPriority(PurchaseOrder::PRIORITY_LOW)->count(),
            'Normal' => PurchaseOrder::byLokasi()->byPriority(PurchaseOrder::PRIORITY_NORMAL)->count(),
            'High' => PurchaseOrder::byLokasi()->byPriority(PurchaseOrder::PRIORITY_HIGH)->count(),
            'Urgent' => PurchaseOrder::byLokasi()->byPriority(PurchaseOrder::PRIORITY_URGENT)->count(),
        ];

        // Monthly PO Trend (last 6 months)
        $monthlyTrend = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthlyTrend[] = [
                'month' => $date->format('M Y'),
                'count' => PurchaseOrder::byLokasi()
                    ->whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count(),
                'value' => PurchaseOrder::byLokasi()
                    ->whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->sum('total_amount'),
            ];
        }

        // Top Suppliers by PO Count
        $topSuppliers = PurchaseOrder::byLokasi()
            ->with('supplier')
            ->selectRaw('supplier_id, COUNT(*) as po_count, SUM(total_amount) as total_value')
            ->groupBy('supplier_id')
            ->orderBy('po_count', 'desc')
            ->limit(5)
            ->get();

        return view('purchase-order.dashboard', compact(
            'totalPO',
            'draftPO',
            'submittedPO',
            'approvedPO',
            'rejectedPO',
            'processedPO',
            'closedPO',
            'monthlyPO',
            'totalPOValue',
            'monthlyPOValue',
            'urgentPO',
            'recentPO',
            'poByStatus',
            'poByPriority',
            'monthlyTrend',
            'topSuppliers'
        ));
    }

    /**
     * Get sparepart info for AJAX
     */
    public function getSparepartInfo($id)
    {
        $sparepart = Sparepart::with(['satuan'])->findOrFail($id);

        return response()->json([
            'nomor_part' => $sparepart->nomor_part,
            'nama_part' => $sparepart->nama_part,
            'nama_merek' => '-',
            'satuan' => $sparepart->satuan->nama_satuan ?? '',
        ]);
    }

    /**
     * Get sparepart data for AJAX search
     */
    public function getSparepartData(Request $request)
    {
        $currentUser = Auth::user();
        $search = $request->get('search', '');

        $query = Sparepart::with(['jenisBarang']);

        // Apply search
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nomor_part', 'like', "%{$search}%")
                  ->orWhere('nama_part', 'like', "%{$search}%");
            });
        }

        $spareparts = $query->limit(20)->get();

        // Convert to array and add current stock data
        $result = [];
        foreach ($spareparts as $sparepart) {
            $inventoryService = app(\App\Services\InventoryService::class);
            $stock = $inventoryService->getCurrentStock($sparepart->id, $currentUser->id_lokasi);
            $sparepartArray = $sparepart->toArray();
            $sparepartArray['current_stock'] = $stock;
            $sparepartArray['nama_merek'] = '-'; // Since merek field has been removed
            $sparepartArray['satuan_id'] = $sparepart->satuan_id ?? null;
            $result[] = $sparepartArray;
        }

        return response()->json($result);
    }

    /**
     * Get Order List items for a specific Order List
     */
    public function getOrderListItems($id)
    {
        $orderList = OrderList::with(['details.sparepart'])->findOrFail($id);

        $items = $orderList->details->filter(function($detail) {
            // Only include items that are NOT fully processed
            return !$detail->isFullyProcessed();
        })->map(function($detail) {
            $remainingQty = $detail->remaining_qty;
            $isFullyProcessed = $detail->isFullyProcessed();
            $isPartiallyProcessed = $detail->isPartiallyProcessed();

            // For non-inventory items, use manual fields if available
            $nomorPart = $detail->is_non_inventory && $detail->manual_nomor_part
                ? $detail->manual_nomor_part
                : $detail->nomor_part;
            $namaPart = $detail->is_non_inventory && $detail->manual_nama_part
                ? $detail->manual_nama_part
                : $detail->nama_part;

            return [
                'sparepart_id' => $detail->sparepart_id,
                'nomor_part' => $nomorPart,
                'nama_part' => $namaPart,
                'manual_nomor_part' => $detail->manual_nomor_part,
                'manual_nama_part' => $detail->manual_nama_part,
                'is_non_inventory' => $detail->is_non_inventory,
                'nama_merek' => $detail->nama_merek,
                'merek_id' => $detail->merek_id,
                'satuan_id' => $detail->satuan_id,
                'nama_satuan' => $detail->nama_satuan,
                'qty_requested' => $detail->jumlah_permintaan,
                'qty_ordered' => $remainingQty > 0 ? $remainingQty : $detail->jumlah_permintaan, // Use remaining qty if available, otherwise use requested qty
                'qty_po' => $detail->qty_po,
                'remaining_qty' => max(0, $remainingQty),
                'is_fully_processed' => $isFullyProcessed,
                'is_partially_processed' => $isPartiallyProcessed,
                'processing_status' => $isFullyProcessed ? 'fully_processed' : ($isPartiallyProcessed ? 'partially_processed' : 'not_processed'),
                'unit_price' => 0, // Default to 0, user can fill later
                'keterangan' => $detail->keterangan,
            ];
        });

        return response()->json($items->values());
    }

    /**
     * Search Order Lists for dropdown/autocomplete
     */
    public function searchOrderLists(Request $request)
    {
        $query = OrderList::with(['details'])
            ->where('status', OrderList::STATUS_DRAFT)
            ->where('lokasi_id', Auth::user()->id_lokasi)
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
            $orderListType = $ol->getOrderListType();

            return [
                'id' => $ol->id,
                'nomor_ol' => $ol->nomor_ol,
                'unit_name' => $ol->unit_name,
                'category' => $ol->category,
                'category_class' => $categoryClass,
                'category_text' => $categoryText,
                'tanggal_ol' => $ol->tanggal_ol->format('d/m/Y'),
                'item_count' => $ol->details->count(),
                'type' => $orderListType['type'],
                'display_text' => $ol->nomor_ol . ' - ' . $ol->unit_name . ' (' . $categoryText . ') - ' . $ol->details->count() . ' items'
            ];
        });

        return response()->json($formattedOrderLists);
    }

    /**
     * Print the specified Purchase Order as PDF
     */
    public function print($id)
    {
        $purchaseOrder = PurchaseOrder::with(['details.sparepart', 'supplier', 'creator', 'approver', 'acknowledger', 'lokasi', 'orderLists'])->findOrFail($id);

        // Load user data for signatures
        $requestedByUser = null;
        $acknowledgedByUser = null;
        $approvedByUser = null;

        if ($purchaseOrder->created_by) {
            $requestedByUser = \App\Models\User::find($purchaseOrder->created_by);
        }
        if ($purchaseOrder->acknowledged_by) {
            $acknowledgedByUser = \App\Models\User::find($purchaseOrder->acknowledged_by);
        }
        if ($purchaseOrder->approved_by) {
            $approvedByUser = \App\Models\User::find($purchaseOrder->approved_by);
        }

        $nomor = preg_replace('/[\/\\\\]/', '-', $purchaseOrder->nomor_po ?? $purchaseOrder->id);
        $filename = 'purchase-order-' . $nomor . '.pdf';
        // return view('purchase-order.print', compact('purchaseOrder', 'requestedByUser', 'acknowledgedByUser', 'approvedByUser'));

        // Configure DomPDF for better compatibility
        // return view('purchase-order.print', compact('purchaseOrder', 'requestedByUser', 'acknowledgedByUser', 'approvedByUser'));
        /** untuk cetak pdf ke kantor */
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('purchase-order.print', compact('purchaseOrder', 'requestedByUser', 'acknowledgedByUser', 'approvedByUser'));

        // Set paper size and orientation
        $pdf->setPaper('A4', 'portrait');

        // Set options for better rendering
        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'isPhpEnabled' => false,
            'defaultFont' => 'Arial',
            'chroot' => public_path(),
            'enable_font_subsetting' => false,
            'pdf_backend' => 'CPDF',
            'default_media_type' => 'screen',
            'default_paper_size' => 'a4',
            'default_font_size' => '12',
            'default_font' => 'Arial',
            'dpi' => 96,
            'font_height_ratio' => 0.9,
        ]);

        return $pdf->download($filename);
    }

    /**
     * Print the specified Purchase Order for browser
     */
    public function printBrowser($id)
    {
        $purchaseOrder = PurchaseOrder::with(['details.sparepart', 'supplier', 'creator', 'approver', 'acknowledger', 'lokasi', 'orderLists'])->findOrFail($id);

        return view('purchase-order.print-browser', compact('purchaseOrder'));
    }

    /**
     * Bulk submit PO
     */
    public function bulkSubmit(Request $request)
    {
        $poIds = json_decode($request->po_ids, true);

        if (!$poIds || !is_array($poIds)) {
            return redirect()->back()->with('error', 'Invalid PO IDs format.');
        }

        $request->validate([
            'po_ids' => 'required|string'
        ]);

        $successCount = 0;
        $errorCount = 0;
        $errors = [];

        foreach ($poIds as $poId) {
            try {
                $po = PurchaseOrder::findOrFail($poId);

                if ($po->canBeSubmitted()) {
                    $po->update([
                        'status' => PurchaseOrder::STATUS_SUBMITTED,
                        'updated_by' => Auth::id(),
                    ]);

                    activity()
                        ->performedOn($po)
                        ->log('Purchase Order submitted for approval');

                    $successCount++;
                } else {
                    $errorCount++;
                    $errors[] = "PO {$po->nomor_po} tidak dapat disubmit dalam status ini.";
                }
            } catch (\Exception $e) {
                $errorCount++;
                $errors[] = "Error pada PO ID {$poId}: " . $e->getMessage();
            }
        }

        $message = "Berhasil submit {$successCount} PO.";
        if ($errorCount > 0) {
            $message .= " Gagal submit {$errorCount} PO.";
        }

        return redirect()->back()
            ->with('success', $message)
            ->with('errors', $errors);
    }

    /**
     * Bulk approve PO
     */
    public function bulkApprove(Request $request)
    {
        $poIds = json_decode($request->po_ids, true);

        if (!$poIds || !is_array($poIds)) {
            return redirect()->back()->with('error', 'Invalid PO IDs format.');
        }

        $request->validate([
            'po_ids' => 'required|string'
        ]);

        $successCount = 0;
        $errorCount = 0;
        $errors = [];

        foreach ($poIds as $poId) {
            try {
                $po = PurchaseOrder::findOrFail($poId);

                if ($po->canBeApproved()) {
                    $po->update([
                        'status' => PurchaseOrder::STATUS_APPROVED,
                        'approved_by' => Auth::id(),
                        'approved_at' => now(),
                        'updated_by' => Auth::id(),
                    ]);

                    activity()
                        ->performedOn($po)
                        ->log('Purchase Order approved');

                    $successCount++;
                } else {
                    $errorCount++;
                    $errors[] = "PO {$po->nomor_po} tidak dapat diapprove dalam status ini.";
                }
            } catch (\Exception $e) {
                $errorCount++;
                $errors[] = "Error pada PO ID {$poId}: " . $e->getMessage();
            }
        }

        $message = "Berhasil approve {$successCount} PO.";
        if ($errorCount > 0) {
            $message .= " Gagal approve {$errorCount} PO.";
        }

        return redirect()->back()
            ->with('success', $message)
            ->with('errors', $errors);
    }

    /**
     * Bulk process PO
     */
    public function bulkProcess(Request $request)
    {
        $poIds = json_decode($request->po_ids, true);

        if (!$poIds || !is_array($poIds)) {
            return redirect()->back()->with('error', 'Invalid PO IDs format.');
        }

        $request->validate([
            'po_ids' => 'required|string'
        ]);

        $successCount = 0;
        $errorCount = 0;
        $errors = [];

        foreach ($poIds as $poId) {
            try {
                $po = PurchaseOrder::findOrFail($poId);

                if ($po->canBeProcessed()) {
                    $po->update([
                        'status' => PurchaseOrder::STATUS_PROCESSED,
                        'updated_by' => Auth::id(),
                    ]);

                    activity()
                        ->performedOn($po)
                        ->log('Purchase Order processed');

                    $successCount++;
                } else {
                    $errorCount++;
                    $errors[] = "PO {$po->nomor_po} tidak dapat diproses dalam status ini.";
                }
            } catch (\Exception $e) {
                $errorCount++;
                $errors[] = "Error pada PO ID {$poId}: " . $e->getMessage();
            }
        }

        $message = "Berhasil memproses {$successCount} PO.";
        if ($errorCount > 0) {
            $message .= " Gagal memproses {$errorCount} PO.";
        }

        return redirect()->back()
            ->with('success', $message)
            ->with('errors', $errors);
    }

    /**
     * View PO from Order List (view-only, no permissions required)
     */
    public function viewFromOrderList(Request $request)
    {
        $nomorPo = $request->get('po');

        if (!$nomorPo) {
            abort(404, 'Nomor PO tidak ditemukan');
        }

        $purchaseOrder = PurchaseOrder::with([
            'details.sparepart',
            'supplier',
            'lokasi',
            'creator',
            'updater'
        ])->where('nomor_po', $nomorPo)->firstOrFail();

        return view('purchase-order.view-from-ol', compact('purchaseOrder'));
    }

}
