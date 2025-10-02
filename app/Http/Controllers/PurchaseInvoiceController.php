<?php

namespace App\Http\Controllers;

use App\Models\PurchaseInvoice;
use App\Models\PurchaseInvoiceDetail;
use App\Models\PurchaseOrder;
use App\Models\DeliveryOrder;
use App\Models\GoodsReceipt;
use App\Models\MasterSupplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;

class PurchaseInvoiceController extends Controller
{
    /**
     * Generate Invoice Number
     */
    public function generateInvoiceNumber()
    {
        $year = date('y');
        $currentUser = auth()->user();

        // Get user's location initial
        $lokasiInitial = 'HO'; // Default fallback
        if ($currentUser && $currentUser->id_lokasi) {
            $lokasi = \App\Models\MasterDataLokasi::find($currentUser->id_lokasi);
            if ($lokasi && $lokasi->lokasi_initial) {
                $lokasiInitial = $lokasi->lokasi_initial;
            }
        }

        // Get last Invoice for current year and location
        $lastInvoice = PurchaseInvoice::whereYear('created_at', date('Y'))
                                     ->where('lokasi_id', $currentUser ? $currentUser->id_lokasi : null)
                                     ->orderBy('id', 'desc')
                                     ->first();

        $sequence = 1;
        if ($lastInvoice && $lastInvoice->nomor_invoice) {
            // Extract sequence number from existing Invoice number
            $parts = explode('/', $lastInvoice->nomor_invoice);
            if (count($parts) >= 1) {
                $sequence = intval($parts[0]) + 1;
            }
        }

        return sprintf('%04d/INV-%s/%s/%s', $sequence, $lokasiInitial, $this->getRomanMonth(), $year);
    }

    /**
     * Get current month in Roman numerals
     */
    private function getRomanMonth()
    {
        $month = date('n');
        $romans = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        ];
                return $romans[$month] ?? 'I';
    }

    public function __construct()
    {
        $this->middleware('permission:purchase-invoice-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:purchase-invoice-create', ['only' => ['create', 'store', 'getGRDetails']]);
        $this->middleware('permission:purchase-invoice-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:purchase-invoice-delete', ['only' => ['destroy']]);
        $this->middleware('permission:purchase-invoice-submit', ['only' => ['submit', 'cancel']]);
        $this->middleware('permission:purchase-invoice-acknowledge', ['only' => ['acknowledge']]);
        $this->middleware('permission:purchase-invoice-approve', ['only' => ['approve', 'reject']]);
        $this->middleware('permission:purchase-invoice-pay', ['only' => ['pay']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        ini_set('memory_limit', '2048M');

        $query = PurchaseInvoice::with(['purchaseOrder', 'deliveryOrder', 'goodsReceipt', 'supplier', 'creator', 'lokasi'])
            ->withCount('details')
            ->byLokasi();

        // Apply filters
        if ($request->filled('nomor_invoice')) {
            $query->where('nomor_invoice', 'like', '%' . $request->nomor_invoice . '%');
        }

        if ($request->filled('nomor_po')) {
            $query->whereHas('purchaseOrder', function($q) use ($request) {
                $q->where('nomor_po', 'like', '%' . $request->nomor_po . '%');
            });
        }

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tanggal_invoice')) {
            $query->whereDate('tanggal_invoice', $request->tanggal_invoice);
        }

        $purchaseInvoices = $query->orderBy('created_at', 'desc')->paginate(10);

        $suppliers = MasterSupplier::orderBy('nama_supplier')->get();
        $statuses = PurchaseInvoice::getStatusLabels();

        return view('purchase-invoice.index', compact('purchaseInvoices', 'suppliers', 'statuses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Get processed POs that can be invoiced (has remaining quantities)
        $purchaseOrders = PurchaseOrder::whereIn('status', [PurchaseOrder::STATUS_APPROVED, PurchaseOrder::STATUS_PROCESSED, PurchaseOrder::STATUS_CLOSED])
            ->where(function($query) {
                $query->where('lokasi_id', Auth::user()->id_lokasi) // Same location
                      ->orWhere('delivery_location_id', Auth::user()->id_lokasi) // Cross-location
                      ->orWhereNull('delivery_location_id'); // Allow access to PO without delivery location
            })
            ->whereHas('details', function($query) {
                // Only include POs that have details with remaining quantities
                $query->whereRaw('qty_ordered > COALESCE((
                    SELECT SUM(pid.qty_invoiced)
                    FROM purchase_invoice_details pid
                    INNER JOIN purchase_invoices pi ON pid.purchase_invoice_id = pi.id
                    WHERE pid.purchase_order_detail_id = purchase_order_details.id
                    AND pi.status NOT IN ("draft", "cancelled")
                ), 0)');
            })
            ->with(['supplier', 'details.sparepart.satuan', 'details.purchaseInvoiceDetails.purchaseInvoice'])
            ->orderBy('created_at', 'desc')
            ->get();

        $suppliers = MasterSupplier::orderBy('nama_supplier')->get();
        $invoiceNumber = $this->generateInvoiceNumber();

        // Debug log
        Log::info('Purchase Invoice Create: Data prepared', [
            'purchase_orders_count' => $purchaseOrders->count(),
            'suppliers_count' => $suppliers->count(),
            'invoice_number' => $invoiceNumber,
            'user_id' => Auth::id(),
            'user_lokasi_id' => Auth::user()->id_lokasi
        ]);

        return view('purchase-invoice.create', compact('purchaseOrders', 'suppliers', 'invoiceNumber'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Log::info('Purchase Invoice Store: Request received', [
            'request_data' => $request->all(),
            'user_id' => Auth::id()
        ]);

        $validator = Validator::make($request->all(), [
            'nomor_invoice' => 'required|string|max:50|unique:purchase_invoices,nomor_invoice',
            'purchase_order_id' => 'required|exists:purchase_orders,id',
            'supplier_id' => 'required|exists:master_supplier,id',
            'tanggal_invoice' => 'required|date',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'tax_percentage' => 'nullable|numeric|min:0|max:100',
            'keterangan' => 'nullable|string',
            'remarks' => 'nullable|string',
            'action_type' => 'nullable|in:save,submit',
            'invoice_items' => 'required|array|min:1',
        ]);

        // Custom validation for invoice_items to handle gaps in array indices
        if ($validator->passes() && $request->has('invoice_items')) {
            $invoiceItems = $request->input('invoice_items');
            $errors = [];

            foreach ($invoiceItems as $index => $item) {
                if (!isset($item['purchase_order_detail_id']) || empty($item['purchase_order_detail_id'])) {
                    $errors["invoice_items.{$index}.purchase_order_detail_id"] = ['The purchase order detail ID is required.'];
                } elseif (!\App\Models\PurchaseOrderDetail::where('id', $item['purchase_order_detail_id'])->exists()) {
                    $errors["invoice_items.{$index}.purchase_order_detail_id"] = ['The selected purchase order detail is invalid.'];
                }

                if (!isset($item['qty_invoiced']) || $item['qty_invoiced'] === '' || $item['qty_invoiced'] === null) {
                    $errors["invoice_items.{$index}.qty_invoiced"] = ['The quantity invoiced field is required.'];
                } elseif (!is_numeric($item['qty_invoiced']) || $item['qty_invoiced'] < 0) {
                    $errors["invoice_items.{$index}.qty_invoiced"] = ['The quantity invoiced must be a number greater than or equal to 0.'];
                }
            }

            if (!empty($errors)) {
                $validator->errors()->merge($errors);
            }
        }

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            $purchaseOrder = PurchaseOrder::with(['details.sparepart.satuan', 'supplier'])->findOrFail($request->purchase_order_id);
            $supplier = MasterSupplier::findOrFail($request->supplier_id);

            // Determine status based on action_type
            $actionType = $request->input('action_type');
            Log::info('PI Store - Action type received:', ['action_type' => $actionType]);

            $status = $actionType === 'submit' ?
                     PurchaseInvoice::STATUS_SUBMITTED :
                     PurchaseInvoice::STATUS_DRAFT;

            Log::info('PI Store - Determined status:', ['status' => $status]);

            // Create Purchase Invoice with financial data from PO
            $purchaseInvoice = PurchaseInvoice::create([
                'nomor_invoice' => $request->nomor_invoice,
                'nomor_invoice_supplier' => $request->nomor_invoice_supplier,
                'purchase_order_id' => $purchaseOrder->id,
                'delivery_order_id' => null,
                'goods_receipt_id' => null,
                'supplier_id' => $request->supplier_id,
                'supplier_name' => $supplier->nama_supplier,
                'supplier_address' => $supplier->alamat,
                'supplier_phone' => $supplier->telepon,
                'supplier_email' => $supplier->email,
                'tanggal_invoice' => $request->tanggal_invoice,
                'tanggal_jatuh_tempo' => $request->tanggal_invoice, // Default to invoice date
                'status' => $status,
                'priority' => PurchaseInvoice::PRIORITY_NORMAL,
                // Copy financial data from PO
                'discount_percentage' => $purchaseOrder->discount_percentage ?? 0,
                'ppn_percentage' => $purchaseOrder->ppn_percentage ?? 0,
                'pph23_percentage' => $purchaseOrder->pph23_percentage ?? 0,
                'biaya_tambahan_total' => $purchaseOrder->biayaTambahan()->sum('nominal') ?? 0,
                'keterangan' => $request->keterangan,
                'remarks' => $request->remarks,
                'currency' => 'IDR',
                'lokasi_id' => Auth::user()->id_lokasi,
                'sending_lokasi_id' => $purchaseOrder->lokasi_id,
                'receiving_lokasi_id' => $purchaseOrder->delivery_location_id ?? $purchaseOrder->lokasi_id, // Fallback to PO location if no delivery location
                'created_by' => Auth::id(),
            ]);

            // Create Invoice details from request items
            foreach ($request->invoice_items as $item) {
                $poDetail = $purchaseOrder->details->find($item['purchase_order_detail_id']);

                if (!$poDetail) {
                    throw new \Exception('Purchase Order Detail not found');
                }

                // Validate qty_invoiced doesn't exceed remaining quantity
                $remainingQty = $poDetail->remaining_quantity;
                $qtyInvoiced = min($item['qty_invoiced'], $remainingQty);

                // Skip items with qty_invoiced = 0 (user doesn't want to invoice this item)
                if ($qtyInvoiced <= 0) {
                    continue;
                }

                $unitPrice = $poDetail->unit_price ?? 0;
                $subtotal = $qtyInvoiced * $unitPrice;

                // Get PPN/PPH from request (per item)
                $ppnPercentage = (float)($item['ppn_percentage'] ?? 0);
                $pph23Percentage = (float)($item['pph23_percentage'] ?? 0);

                // Calculate PPN/PPH amounts per item
                $ppnAmount = ($subtotal * $ppnPercentage) / 100;
                $pph23Amount = ($subtotal * $pph23Percentage) / 100;

                // Calculate total price including PPN/PPH
                $totalPrice = $subtotal + $ppnAmount + $pph23Amount;

                PurchaseInvoiceDetail::create([
                    'purchase_invoice_id' => $purchaseInvoice->id,
                    'purchase_order_detail_id' => $poDetail->id,
                    'delivery_order_detail_id' => null,
                    'goods_receipt_detail_id' => null,
                    'sparepart_id' => $poDetail->sparepart_id,
                    'nomor_part' => $poDetail->sparepart->nomor_part,
                    'nama_part' => $poDetail->sparepart->nama_part,
                    'nama_merek' => $poDetail->nama_merek ?? '',
                    'satuan_id' => $poDetail->sparepart->satuan_id ?? 11, // Default to 11 if not available
                    'qty_invoiced' => $qtyInvoiced,
                    'qty_received' => $qtyInvoiced,
                    'unit_price' => $unitPrice,
                    'ppn_percentage' => $ppnPercentage,
                    'pph23_percentage' => $pph23Percentage,
                    'ppn_amount' => $ppnAmount,
                    'pph23_amount' => $pph23Amount,
                    'subtotal' => $subtotal,
                    'total_price' => $totalPrice,
                    'discount_percentage' => 0,
                    'tax_percentage' => 0,
                    'keterangan' => $poDetail->keterangan,
                    'created_by' => Auth::id(),
                ]);
            }

            // Check if at least one item was invoiced
            $invoiceDetailsCount = $purchaseInvoice->details()->count();
            if ($invoiceDetailsCount === 0) {
                throw new \Exception('At least one item must be invoiced with quantity greater than 0.');
            }

            // Calculate total amount
            $purchaseInvoice->calculateTotalAmount();

            // Handle PO closing logic - PO becomes CLOSED when all items are fully invoiced
            if ($purchaseOrder && $status === PurchaseInvoice::STATUS_SUBMITTED) {
                // Check if PO is fully invoiced after this invoice
                $purchaseOrder->load('details.purchaseInvoiceDetails.purchaseInvoice');

                $isFullyInvoiced = $purchaseOrder->details->every(function($detail) {
                    return $detail->isFullyInvoiced();
                });

                if ($isFullyInvoiced) {
                    $purchaseOrder->update([
                        'status' => PurchaseOrder::STATUS_CLOSED,
                        'updated_by' => Auth::id(),
                    ]);

                    activity()
                        ->performedOn($purchaseOrder)
                        ->log('Purchase Order closed after all items fully invoiced');
                } else {
                    activity()
                        ->performedOn($purchaseOrder)
                        ->log('Purchase Invoice submitted - PO remains open for partial invoicing');
                }
            }

            DB::commit();

            activity()
                ->performedOn($purchaseInvoice)
                ->log('Purchase Invoice created');

            $message = 'Purchase Invoice berhasil dibuat.';
            if ($status === PurchaseInvoice::STATUS_SUBMITTED) {
                $message .= ' PI berstatus Submitted.';

                // Check if PO is fully invoiced
                $purchaseOrder->load('details.purchaseInvoiceDetails.purchaseInvoice');
                $isFullyInvoiced = $purchaseOrder->details->every(function($detail) {
                    return $detail->isFullyInvoiced();
                });

                if ($isFullyInvoiced) {
                    $message .= ' Purchase Order telah ditutup (semua item telah di-invoice).';
                } else {
                    $message .= ' Purchase Order tetap terbuka untuk partial invoicing.';
                }
            } else {
                $message .= ' PI berstatus Draft.';
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'redirect' => route('purchase-invoice.index')
                ]);
            }
            return redirect()->route('purchase-invoice.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Purchase Invoice Store Error: ' . $e->getMessage());

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(PurchaseInvoice $purchaseInvoice)
    {
        $purchaseInvoice->load([
            'details.sparepart.satuan',
            'purchaseOrder',
            'deliveryOrder',
            'goodsReceipt',
            'supplier',
            'creator',
            'approver',
            'acknowledger',
            'rejecter',
            'payer',
            'lokasi',
            'sendingLokasi',
            'receivingLokasi'
        ]);

        return view('purchase-invoice.show', compact('purchaseInvoice'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PurchaseInvoice $purchaseInvoice)
    {
        // Allow editing for draft, rejected, submitted, acknowledged, and approved statuses
        if (!in_array($purchaseInvoice->status, [
            PurchaseInvoice::STATUS_DRAFT,
            PurchaseInvoice::STATUS_REJECTED,
            PurchaseInvoice::STATUS_SUBMITTED,
            PurchaseInvoice::STATUS_ACKNOWLEDGED,
            PurchaseInvoice::STATUS_APPROVED
        ])) {
            return redirect()->route('purchase-invoice.index')
                ->with('error', 'Invoice tidak dapat diedit karena status tidak memungkinkan untuk revisi.');
        }

        $purchaseInvoice->load(['details.sparepart.satuan']);
        $suppliers = MasterSupplier::orderBy('nama_supplier')->get();

        return view('purchase-invoice.edit', compact('purchaseInvoice', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PurchaseInvoice $purchaseInvoice)
    {
        // Allow updating for draft, rejected, submitted, acknowledged, and approved statuses
        if (!in_array($purchaseInvoice->status, [
            PurchaseInvoice::STATUS_DRAFT,
            PurchaseInvoice::STATUS_REJECTED,
            PurchaseInvoice::STATUS_SUBMITTED,
            PurchaseInvoice::STATUS_ACKNOWLEDGED,
            PurchaseInvoice::STATUS_APPROVED
        ])) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invoice tidak dapat diedit karena status tidak memungkinkan untuk revisi.'
                ], 422);
            }
            return redirect()->route('purchase-invoice.index')
                ->with('error', 'Invoice tidak dapat diedit karena status tidak memungkinkan untuk revisi.');
        }

        $validator = Validator::make($request->all(), [
            'supplier_id' => 'required|exists:master_supplier,id',
            'tanggal_invoice' => 'required|date',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'ppn_percentage' => 'nullable|numeric|min:0|max:100',
            'pph23_percentage' => 'nullable|numeric|min:0|max:100',
            'biaya_tambahan_total' => 'nullable|numeric|min:0',
            'keterangan' => 'nullable|string',
            'remarks' => 'nullable|string',
            'action_type' => 'nullable|in:update,submit',
            'invoice_items' => 'required|array|min:1',
        ]);

        // Custom validation for invoice_items to handle gaps in array indices
        if ($validator->passes() && $request->has('invoice_items')) {
            $invoiceItems = $request->input('invoice_items');
            $errors = [];

            foreach ($invoiceItems as $index => $item) {
                if (!isset($item['purchase_order_detail_id']) || empty($item['purchase_order_detail_id'])) {
                    $errors["invoice_items.{$index}.purchase_order_detail_id"] = ['The purchase order detail ID is required.'];
                } elseif (!\App\Models\PurchaseOrderDetail::where('id', $item['purchase_order_detail_id'])->exists()) {
                    $errors["invoice_items.{$index}.purchase_order_detail_id"] = ['The selected purchase order detail is invalid.'];
                }

                if (!isset($item['qty_invoiced']) || $item['qty_invoiced'] === '' || $item['qty_invoiced'] === null) {
                    $errors["invoice_items.{$index}.qty_invoiced"] = ['The quantity invoiced field is required.'];
                } elseif (!is_numeric($item['qty_invoiced']) || $item['qty_invoiced'] < 0) {
                    $errors["invoice_items.{$index}.qty_invoiced"] = ['The quantity invoiced must be a number greater than or equal to 0.'];
                }
            }

            if (!empty($errors)) {
                $validator->errors()->merge($errors);
            }
        }

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            $supplier = MasterSupplier::findOrFail($request->supplier_id);

            // Prepare update data
            $updateData = [
                'supplier_id' => $request->supplier_id,
                'supplier_name' => $supplier->nama_supplier,
                'supplier_address' => $supplier->alamat,
                'supplier_phone' => $supplier->telepon,
                'supplier_email' => $supplier->email,
                'nomor_invoice_supplier' => $request->nomor_invoice_supplier,
                'tanggal_invoice' => $request->tanggal_invoice,
                'tanggal_jatuh_tempo' => $request->tanggal_jatuh_tempo ?? $request->tanggal_invoice,
                'priority' => $request->priority ?? $purchaseInvoice->priority,
                'discount_percentage' => $request->discount_percentage ?? 0,
                'ppn_percentage' => $request->ppn_percentage ?? 0,
                'pph23_percentage' => $request->pph23_percentage ?? 0,
                'biaya_tambahan_total' => $request->biaya_tambahan_total ?? 0,
                'keterangan' => $request->keterangan,
                'remarks' => $request->remarks,
                'updated_by' => Auth::id(),
            ];

            // Handle action_type for status update
            if ($request->input('action_type') === 'submit') {
                $updateData['status'] = PurchaseInvoice::STATUS_SUBMITTED;
            }

            $purchaseInvoice->update($updateData);

            // Increment revision number if this is an update (not initial creation)
            if ($purchaseInvoice->revisi_no == 0) {
                // This is the first revision, set original_pi_id to self
                $purchaseInvoice->update(['original_pi_id' => $purchaseInvoice->id]);
            }

            // Increment revision number
            $revisionReason = $request->input('revision_reason', 'PI updated via edit form');
            $purchaseInvoice->incrementRevision($revisionReason);

            // Update invoice items if provided
            if ($request->has('invoice_items')) {
                // Delete existing details
                $purchaseInvoice->details()->delete();

                // Create new details from request
                foreach ($request->invoice_items as $item) {
                    $poDetail = \App\Models\PurchaseOrderDetail::find($item['purchase_order_detail_id']);

                    if ($poDetail) {
                        $qtyInvoiced = $item['qty_invoiced'];

                        // Skip items with qty_invoiced = 0
                        if ($qtyInvoiced <= 0) {
                            continue;
                        }

                        $unitPrice = $poDetail->unit_price ?? 0;
                        $subtotal = $qtyInvoiced * $unitPrice;
                        
                        // Get PPN/PPH from request (per item)
                        $ppnPercentage = (float)($item['ppn_percentage'] ?? 0);
                        $pph23Percentage = (float)($item['pph23_percentage'] ?? 0);
                        
                        // Calculate PPN/PPH amounts per item
                        $ppnAmount = ($subtotal * $ppnPercentage) / 100;
                        $pph23Amount = ($subtotal * $pph23Percentage) / 100;
                        
                        // Calculate total price including PPN/PPH
                        $totalPrice = $subtotal + $ppnAmount + $pph23Amount;

                        \App\Models\PurchaseInvoiceDetail::create([
                            'purchase_invoice_id' => $purchaseInvoice->id,
                            'purchase_order_detail_id' => $poDetail->id,
                            'delivery_order_detail_id' => null,
                            'goods_receipt_detail_id' => null,
                            'sparepart_id' => $poDetail->sparepart_id,
                            'nomor_part' => $poDetail->sparepart->nomor_part,
                            'nama_part' => $poDetail->sparepart->nama_part,
                            'nama_merek' => $poDetail->nama_merek ?? '',
                            'satuan_id' => $poDetail->sparepart->satuan_id ?? 11,
                            'qty_invoiced' => $qtyInvoiced,
                            'qty_received' => $qtyInvoiced,
                            'unit_price' => $unitPrice,
                            'ppn_percentage' => $ppnPercentage,
                            'pph23_percentage' => $pph23Percentage,
                            'ppn_amount' => $ppnAmount,
                            'pph23_amount' => $pph23Amount,
                            'subtotal' => $subtotal,
                            'total_price' => $totalPrice,
                            'discount_percentage' => 0,
                            'tax_percentage' => 0,
                            'keterangan' => $poDetail->keterangan,
                            'created_by' => Auth::id(),
                        ]);
                    }
                }
            }

            // Recalculate total amount
            $purchaseInvoice->calculateTotalAmount();

            DB::commit();

            activity()
                ->performedOn($purchaseInvoice)
                ->log('Purchase Invoice updated');

            $message = 'Purchase Invoice berhasil diperbarui.';
            if ($request->input('action_type') === 'submit') {
                $message .= ' PI berstatus Submitted.';
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'redirect' => route('purchase-invoice.index')
                ]);
            }
            return redirect()->route('purchase-invoice.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollback();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PurchaseInvoice $purchaseInvoice)
    {
        if (!in_array($purchaseInvoice->status, [PurchaseInvoice::STATUS_DRAFT, PurchaseInvoice::STATUS_REJECTED])) {
            return redirect()->route('purchase-invoice.index')
                ->with('error', 'Invoice tidak dapat dihapus karena status bukan draft atau rejected.');
        }

        try {
            $purchaseInvoice->update(['deleted_by' => Auth::id()]);
            $purchaseInvoice->delete();

            activity()
                ->performedOn($purchaseInvoice)
                ->log('Purchase Invoice deleted');

            return redirect()->route('purchase-invoice.index')
                ->with('success', 'Purchase Invoice berhasil dihapus.');

        } catch (\Exception $e) {
            return redirect()->route('purchase-invoice.index')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Submit invoice for approval
     */
    public function submit(PurchaseInvoice $purchaseInvoice)
    {
        if (!$purchaseInvoice->canBeSubmitted()) {
            return redirect()->route('purchase-invoice.index')
                ->with('error', 'Invoice tidak dapat disubmit.');
        }

        try {
            $purchaseInvoice->update([
                'status' => PurchaseInvoice::STATUS_SUBMITTED,
                'updated_by' => Auth::id(),
            ]);

            activity()
                ->performedOn($purchaseInvoice)
                ->log('Purchase Invoice submitted');

            return redirect()->route('purchase-invoice.index')
                ->with('success', 'Purchase Invoice berhasil disubmit.');

        } catch (\Exception $e) {
            return redirect()->route('purchase-invoice.index')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Acknowledge invoice
     */
    public function acknowledge(PurchaseInvoice $purchaseInvoice)
    {
        if (!$purchaseInvoice->canBeAcknowledged()) {
            return redirect()->route('purchase-invoice.index')
                ->with('error', 'Invoice tidak dapat diacknowledge.');
        }

        try {
            $purchaseInvoice->update([
                'status' => PurchaseInvoice::STATUS_ACKNOWLEDGED,
                'acknowledged_by' => Auth::id(),
                'acknowledged_at' => now(),
                'updated_by' => Auth::id(),
            ]);

            activity()
                ->performedOn($purchaseInvoice)
                ->log('Purchase Invoice acknowledged');

            return redirect()->route('purchase-invoice.index')
                ->with('success', 'Purchase Invoice berhasil diacknowledge.');

        } catch (\Exception $e) {
            return redirect()->route('purchase-invoice.index')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Approve invoice
     */
    public function approve(PurchaseInvoice $purchaseInvoice)
    {
        if (!$purchaseInvoice->canBeApproved()) {
            return redirect()->route('purchase-invoice.index')
                ->with('error', 'Invoice tidak dapat diapprove.');
        }

        try {
            $purchaseInvoice->update([
                'status' => PurchaseInvoice::STATUS_APPROVED,
                'approved_by' => Auth::id(),
                'approved_at' => now(),
                'updated_by' => Auth::id(),
            ]);

            activity()
                ->performedOn($purchaseInvoice)
                ->log('Purchase Invoice approved');

            return redirect()->route('purchase-invoice.index')
                ->with('success', 'Purchase Invoice berhasil diapprove.');

        } catch (\Exception $e) {
            return redirect()->route('purchase-invoice.index')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Reject invoice
     */
    public function reject(Request $request, PurchaseInvoice $purchaseInvoice)
    {
        if (!$purchaseInvoice->canBeRejected()) {
            return redirect()->route('purchase-invoice.index')
                ->with('error', 'Invoice tidak dapat direject.');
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
            $purchaseInvoice->update([
                'status' => PurchaseInvoice::STATUS_REJECTED,
                'rejection_reason' => $request->rejection_reason,
                'rejected_by' => Auth::id(),
                'rejected_at' => now(),
                'updated_by' => Auth::id(),
            ]);

            activity()
                ->performedOn($purchaseInvoice)
                ->log('Purchase Invoice rejected');

            return redirect()->route('purchase-invoice.index')
                ->with('success', 'Purchase Invoice berhasil direject.');

        } catch (\Exception $e) {
            return redirect()->route('purchase-invoice.index')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Pay invoice
     */
    public function pay(Request $request, PurchaseInvoice $purchaseInvoice)
    {
        if (!$purchaseInvoice->canBePaid()) {
            return redirect()->route('purchase-invoice.index')
                ->with('error', 'Invoice tidak dapat dibayar.');
        }

        $validator = Validator::make($request->all(), [
            'paid_amount' => 'required|numeric|min:0|max:' . $purchaseInvoice->total_amount,
            'payment_method' => 'nullable|string|max:50',
            'payment_reference' => 'nullable|string|max:100',
            'tanggal_pembayaran' => 'required|date',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $paidAmount = $request->paid_amount;
            $newPaidAmount = $purchaseInvoice->paid_amount + $paidAmount;
            $remainingAmount = $purchaseInvoice->total_amount - $newPaidAmount;
            $status = $remainingAmount <= 0 ? PurchaseInvoice::STATUS_PAID : $purchaseInvoice->status;

            $purchaseInvoice->update([
                'paid_amount' => $newPaidAmount,
                'remaining_amount' => $remainingAmount,
                'status' => $status,
                'payment_method' => $request->payment_method,
                'payment_reference' => $request->payment_reference,
                'tanggal_pembayaran' => $request->tanggal_pembayaran,
                'paid_by' => Auth::id(),
                'paid_at' => now(),
                'updated_by' => Auth::id(),
            ]);

            // Check if invoice is fully paid and close related PO if applicable
            if ($status === PurchaseInvoice::STATUS_PAID) {
                $purchaseOrder = $purchaseInvoice->purchaseOrder;
                if ($purchaseOrder && $purchaseOrder->canBeClosed()) {
                    // Check if PO is fully invoiced
                    $purchaseOrder->load('details.purchaseInvoiceDetails.purchaseInvoice');
                    $isFullyInvoiced = $purchaseOrder->details->every(function($detail) {
                        return $detail->isFullyInvoiced();
                    });

                    if ($isFullyInvoiced) {
                        $purchaseOrder->update([
                            'status' => PurchaseOrder::STATUS_CLOSED,
                            'updated_by' => Auth::id(),
                        ]);

                        activity()
                            ->performedOn($purchaseOrder)
                            ->log('Purchase Order closed after invoice fully paid and all items invoiced');
                    }
                }
            }

            activity()
                ->performedOn($purchaseInvoice)
                ->log('Purchase Invoice payment recorded');

            return redirect()->route('purchase-invoice.index')
                ->with('success', 'Pembayaran invoice berhasil dicatat.');

        } catch (\Exception $e) {
            return redirect()->route('purchase-invoice.index')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Cancel invoice
     */
    public function cancel(PurchaseInvoice $purchaseInvoice)
    {
        if (!$purchaseInvoice->canBeCancelled()) {
            return redirect()->route('purchase-invoice.index')
                ->with('error', 'Invoice tidak dapat dibatalkan.');
        }

        try {
            $purchaseInvoice->update([
                'status' => PurchaseInvoice::STATUS_CANCELLED,
                'updated_by' => Auth::id(),
            ]);

            activity()
                ->performedOn($purchaseInvoice)
                ->log('Purchase Invoice cancelled');

            return redirect()->route('purchase-invoice.index')
                ->with('success', 'Purchase Invoice berhasil dibatalkan.');

        } catch (\Exception $e) {
            return redirect()->route('purchase-invoice.index')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Get PO details with remaining quantities for invoice
     */
    public function getPODetails($id)
    {
        try {
            $purchaseOrder = PurchaseOrder::with(['details.sparepart.satuan', 'details.purchaseInvoiceDetails.purchaseInvoice', 'supplier'])
                ->findOrFail($id);

            $details = $purchaseOrder->details->map(function($detail) {
                $remainingQty = $detail->remaining_quantity;
                $invoicedQty = $detail->invoiced_quantity;

                return [
                    'id' => $detail->id,
                    'sparepart_id' => $detail->sparepart_id,
                    'nomor_part' => $detail->nomor_part,
                    'nama_part' => $detail->nama_part,
                    'nama_merek' => $detail->nama_merek,
                    'satuan_id' => $detail->sparepart->satuan_id ?? 11,
                    'satuan_nama' => $detail->sparepart->satuan->nama_satuan ?? 'PCS',
                    'qty_ordered' => $detail->qty_ordered,
                    'qty_invoiced' => $invoicedQty,
                    'qty_remaining' => $remainingQty,
                    'unit_price' => $detail->unit_price,
                    'ppn_percentage' => $detail->ppn_percentage ?? 0,
                    'pph23_percentage' => $detail->pph23_percentage ?? 0,
                    'ppn_amount' => $detail->ppn_amount ?? 0,
                    'pph23_amount' => $detail->pph23_amount ?? 0,
                    'total_price' => $detail->total_price,
                    'keterangan' => $detail->keterangan,
                    'can_be_invoiced' => $detail->canBeInvoiced(),
                    'is_fully_invoiced' => $detail->isFullyInvoiced(),
                    'is_partially_invoiced' => $detail->isPartiallyInvoiced(),
                ];
            });

            // Add delivery location name
            if ($purchaseOrder->delivery_location_id) {
                $deliveryLokasi = \App\Models\MasterDataLokasi::find($purchaseOrder->delivery_location_id);
                $purchaseOrder->delivery_location_name = $deliveryLokasi ? $deliveryLokasi->lokasi_nama : 'N/A';
            } else {
                $purchaseOrder->delivery_location_name = 'Belum ditentukan';
            }

            return response()->json([
                'success' => true,
                'data' => $details,
                'po_info' => [
                    'nomor_po' => $purchaseOrder->nomor_po,
                    'supplier' => $purchaseOrder->supplier ? $purchaseOrder->supplier->nama_supplier : 'N/A',
                    'tanggal_po' => $purchaseOrder->tanggal_po ? $purchaseOrder->tanggal_po->format('Y-m-d') : 'N/A',
                    'status' => $purchaseOrder->status,
                    'delivery_location_name' => $purchaseOrder->delivery_location_name ?? 'Belum ditentukan',
                    // Financial data from PO
                    'discount_percentage' => $purchaseOrder->discount_percentage ?? 0,
                    'ppn_percentage' => $purchaseOrder->ppn_percentage ?? 0,
                    'pph23_percentage' => $purchaseOrder->pph23_percentage ?? 0,
                    'biaya_tambahan_total' => $purchaseOrder->biayaTambahan()->sum('nominal') ?? 0,
                    'calculated_subtotal' => $purchaseOrder->calculated_subtotal ?? 0,
                    'calculated_discount_total' => $purchaseOrder->calculated_discount_total ?? 0,
                    'calculated_subtotal_after_discount' => $purchaseOrder->calculated_subtotal_after_discount ?? 0,
                    'calculated_ppn_amount' => $purchaseOrder->calculated_ppn_amount ?? 0,
                    'calculated_pph23_amount' => $purchaseOrder->calculated_pph23_amount ?? 0,
                    'calculated_grand_total' => $purchaseOrder->calculated_grand_total ?? 0
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Print invoice
     */
    public function print($id)
    {
        $purchaseInvoice = PurchaseInvoice::with([
            'details.sparepart.satuan',
            'purchaseOrder',
            'deliveryOrder',
            'goodsReceipt',
            'supplier',
            'creator',
            'approver',
            'acknowledger',
            'rejecter',
            'payer',
            'lokasi'
        ])->findOrFail($id);

        $pdf = Pdf::loadView('purchase-invoice.print', compact('purchaseInvoice'));
        return $pdf->stream('Invoice-' . str_replace(['/', '\\'], '-', $purchaseInvoice->nomor_invoice) . '.pdf');
    }

    /**
     * Print invoice for browser
     */
    public function printBrowser($id)
    {
        $purchaseInvoice = PurchaseInvoice::with([
            'details.sparepart.satuan',
            'purchaseOrder',
            'deliveryOrder',
            'goodsReceipt',
            'supplier',
            'creator',
            'approver',
            'acknowledger',
            'rejecter',
            'payer',
            'lokasi'
        ])->findOrFail($id);

        return view('purchase-invoice.print-browser', compact('purchaseInvoice'));
    }
}
