<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inquiry;
use App\Models\InquiryDetail;
use App\Models\InquirySuppliers;
use App\Models\InquirySupplierFeedback;
use App\Models\OrderList;
use App\Models\OrderListDetail;
use App\Models\MasterSupplier;
use App\Models\MasterUnit;
use App\Models\Sparepart;
use App\Models\MasterSatuan;
use App\Services\LocationAccessService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class InquiryController extends Controller
{
    protected $locationService;

    public function __construct()
    {
        $this->middleware('permission:view_inquiry')->only(['index', 'show']);
        $this->middleware('permission:create_inquiry')->only(['create', 'store']);
        $this->middleware('permission:edit_inquiry')->only(['edit', 'update']);
        $this->middleware('permission:delete_inquiry')->only(['destroy']);
        $this->locationService = new LocationAccessService();
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        ini_set('memory_limit', '2048M');

        $query = Inquiry::with(['creator', 'lokasi', 'suppliers']);

        // Apply location-based filtering using service
        $this->locationService->applyLocationFilter($query, 'lokasi_id');

        // Apply filters
        if ($request->filled('nomor_inquiry')) {
            $query->where('nomor_inquiry', 'like', '%' . $request->nomor_inquiry . '%');
        }

        if ($request->filled('tanggal_inquiry')) {
            $query->where('tanggal_inquiry', $request->tanggal_inquiry);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('unit_code')) {
            $query->where('unit_code', 'like', '%' . $request->unit_code . '%');
        }

        if ($request->filled('unit_name')) {
            $query->where('unit_name', 'like', '%' . $request->unit_name . '%');
        }

        if ($request->filled('supplier')) {
            $query->whereHas('suppliers', function($q) use ($request) {
                $q->where('nama_supplier', 'like', '%' . $request->supplier . '%');
            });
        }

        if ($request->filled('lokasi_id')) {
            // Check if user has access to the specific location
            if (!$this->locationService->hasAccessToLocation($request->lokasi_id)) {
                return redirect()->back()->with('error', 'Anda tidak memiliki akses ke lokasi tersebut.');
            }
            $query->where('lokasi_id', $request->lokasi_id);
        }

        if ($request->filled('created_by')) {
            $query->whereHas('creator', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->created_by . '%');
            });
        }

        if ($request->filled('created_at')) {
            $query->whereDate('created_at', $request->created_at);
        }

        if ($request->filled('nomor_part')) {
            $query->whereHas('details.sparepart', function($q) use ($request) {
                $q->where('nomor_part', 'like', '%' . $request->nomor_part . '%');
            });
        }

        $inquiries = $query->orderByDesc('created_at')->paginate(20);

        // Data for filter - only show accessible locations
        $lokasi = $this->locationService->getAccessibleLocations();
        $suppliers = \App\Models\MasterSupplier::orderBy('nama_supplier')->get();
        $spareparts = \App\Models\Sparepart::orderBy('nomor_part')->get();
        $units = \App\Models\MasterUnit::orderBy('kode_unit')->get();

        return view('inquiry.index', compact('inquiries', 'lokasi', 'suppliers', 'spareparts', 'units'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers = MasterSupplier::orderBy('nama_supplier')->get();
        $satuan = MasterSatuan::orderBy('nama_satuan')->get();
        $units = MasterUnit::orderBy('kode_unit')->get();
        $user = Auth::user()->load('lokasi');
        return view('inquiry.create', compact('suppliers', 'satuan', 'units', 'user'));
    }

    /**
     * Get available spareparts for manual inquiry
     */
    public function getAvailableSpareparts(Request $request)
    {
        try {
            $user = Auth::user();

            // Get spareparts (now global, no location filter needed)
            $sparepartsQuery = Sparepart::with(['jenisBarang', 'satuan']);

            // Add search filter if provided
            if ($request->filled('search')) {
                $search = $request->search;
                $sparepartsQuery->where(function($query) use ($search) {
                    $query->where('nomor_part', 'like', '%' . $search . '%')
                          ->orWhere('nama_part', 'like', '%' . $search . '%');
                });
            }

            $spareparts = $sparepartsQuery->orderBy('nomor_part')->limit(50)->get();

            $transformedData = $spareparts->map(function($sparepart) {
                return [
                    'id' => $sparepart->id,
                    'nomor_part' => $sparepart->nomor_part,
                    'nama_part' => $sparepart->nama_part,
                    'jenis_barang' => $sparepart->jenisBarang ? $sparepart->jenisBarang->nama_jenis : 'N/A',
                    'satuan_id' => $sparepart->satuan ? $sparepart->satuan->id : null,
                    'satuan_nama' => $sparepart->satuan ? $sparepart->satuan->nama_satuan : 'N/A',
                ];
            });

            return response()->json($transformedData);

        } catch (\Exception $e) {
            \Log::error('Error in getAvailableSpareparts: ' . $e->getMessage());
            return response()->json(['error' => 'Internal server error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Get Order Lists by Supplier
     */
    public function getOrderListsBySupplier(Request $request)
    {
        $supplierIds = explode(',', $request->supplier_ids);

        // Get Order Lists that have items related to the selected suppliers
        $orderLists = OrderList::whereIn('status', ['processed_to_po', 'outstanding_po'])
                              ->whereHas('details.sparepart', function($query) use ($supplierIds) {
                                  $query->whereIn('supplier_id', $supplierIds);
                              })
                              ->with(['details.sparepart.supplier', 'details.satuan', 'lokasi'])
                              ->orderByDesc('created_at')
                              ->get();

        // Transform data to include all details
        $transformedData = [];
        foreach ($orderLists as $ol) {
            foreach ($ol->details as $detail) {
                // Only include details from selected suppliers
                if (in_array($detail->sparepart->supplier_id, $supplierIds)) {
                    $transformedData[] = [
                        'order_list_id' => $ol->id,
                        'order_list_detail_id' => $detail->id,
                        'nomor_ol' => $ol->nomor_ol,
                        'unit_name' => $ol->unit_name,
                        'category' => $ol->category,
                        'tanggal_ol' => $ol->tanggal_ol,
                        'lokasi_nama' => $ol->lokasi ? $ol->lokasi->lokasi_nama : 'N/A',
                        'sparepart_id' => $detail->sparepart_id,
                        'nomor_part' => $detail->nomor_part,
                        'nama_part' => $detail->nama_part,
                        'qty' => $detail->jumlah_permintaan,
                        'satuan_id' => $detail->satuan_id,
                        'satuan_nama' => $detail->satuan ? $detail->satuan->nama_satuan : 'N/A',
                        'keterangan' => $detail->keterangan,
                        'supplier_nama' => '-',
                    ];
                }
            }
        }

        return response()->json($transformedData);
    }

    /**
     * Get available Order Lists for selection
     */
    public function getAvailableOrderLists(Request $request)
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return response()->json(['error' => 'User not authenticated'], 401);
            }

            // Get Order Lists that are available for inquiry (submitted, draft, processed_to_po, outstanding_po)
            // HO can see Order Lists from all Site locations
            $orderLists = OrderList::whereIn('status', ['submitted', 'draft', 'processed_to_po', 'outstanding_po'])
                                  ->with(['lokasi', 'details.sparepart.supplier'])
                                  ->orderByDesc('created_at')
                                  ->get();

            // Debug: Log the query results
            \Log::info('getAvailableOrderLists - User ID: ' . $user->id . ', Lokasi ID: ' . $user->id_lokasi . ', Found: ' . $orderLists->count() . ' Order Lists');

            $transformedData = [];
            foreach ($orderLists as $ol) {
                // Count items per supplier for this Order List
                $supplierItems = [];
                foreach ($ol->details as $detail) {
                    if ($detail->sparepart) {
                        $supplierId = $detail->sparepart->supplier_id;
                        $supplierName = $detail->sparepart->supplier ? $detail->sparepart->supplier->nama_supplier : 'N/A';

                        if (!isset($supplierItems[$supplierId])) {
                            $supplierItems[$supplierId] = [
                                'supplier_id' => $supplierId,
                                'supplier_name' => $supplierName,
                                'item_count' => 0
                            ];
                        }
                        $supplierItems[$supplierId]['item_count']++;
                    }
                }

                $transformedData[] = [
                    'id' => $ol->id,
                    'nomor_ol' => $ol->nomor_ol,
                    'unit_name' => $ol->unit_name,
                    'category' => $ol->category,
                    'tanggal_ol' => $ol->tanggal_ol,
                    'lokasi_nama' => $ol->lokasi ? $ol->lokasi->lokasi_nama : 'N/A',
                    'total_items' => $ol->details->count(),
                    'suppliers' => array_values($supplierItems)
                ];
            }

            return response()->json($transformedData);

        } catch (\Exception $e) {
            \Log::error('Error in getAvailableOrderLists: ' . $e->getMessage());
            return response()->json(['error' => 'Internal server error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Get Order List items by Order List IDs
     */
    public function getOrderListItems(Request $request)
    {
        try {
            $orderListIds = explode(',', $request->order_list_ids);

            $orderLists = OrderList::whereIn('id', $orderListIds)
                                  ->with(['details.sparepart.supplier', 'details.satuan', 'lokasi'])
                                  ->get();

            $transformedData = [];
            foreach ($orderLists as $ol) {
                foreach ($ol->details as $detail) {
                    if ($detail->sparepart) {
                        $transformedData[] = [
                            'order_list_id' => $ol->id,
                            'order_list_detail_id' => $detail->id,
                            'nomor_ol' => $ol->nomor_ol,
                            'unit_name' => $ol->unit_name,
                            'category' => $ol->category,
                            'tanggal_ol' => $ol->tanggal_ol,
                            'lokasi_nama' => $ol->lokasi ? $ol->lokasi->lokasi_nama : 'N/A',
                            'sparepart_id' => $detail->sparepart_id,
                            'nomor_part' => $detail->nomor_part,
                            'nama_part' => $detail->nama_part,
                            'qty' => $detail->jumlah_permintaan,
                            'satuan_id' => $detail->satuan_id,
                            'satuan_nama' => $detail->satuan ? $detail->satuan->nama_satuan : 'N/A',
                            'keterangan' => $detail->keterangan,
                            'supplier_nama' => '-',
                        ];
                    }
                }
            }

            return response()->json($transformedData);

        } catch (\Exception $e) {
            \Log::error('Error in getOrderListItems: ' . $e->getMessage());
            return response()->json(['error' => 'Internal server error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal_inquiry' => 'required|date',
            'category' => 'required|in:urgent,normal',
            'keterangan' => 'nullable|string',
            'unit_code' => 'nullable|string',
            'unit_name' => 'nullable|string',
            'serial_number' => 'nullable|string',
            'supplier_ids' => 'required|string',
            'order_list_ids' => 'nullable|string', // Made nullable
            'details' => 'required|array|min:1',
            'details.*.order_list_id' => 'nullable|exists:order_list,id', // Made nullable
            'details.*.order_list_detail_id' => 'nullable|exists:order_list_detail,id', // Made nullable
            'details.*.sparepart_id' => 'required|exists:master_sparepart,id',
            'details.*.qty' => 'required|integer|min:1',
            'details.*.satuan_id' => 'required|exists:master_satuan,id',
            'details.*.keterangan' => 'nullable|string',
        ]);

        $user = Auth::user();
        $inquiry = Inquiry::create([
            'nomor_inquiry' => Inquiry::generateNomorInquiry(),
            'tanggal_inquiry' => $request->tanggal_inquiry,
            'category' => $request->category,
            'keterangan' => $request->keterangan,
            'unit_code' => $request->unit_code,
            'unit_name' => $request->unit_name,
            'serial_number' => $request->serial_number,
            'lokasi_id' => $user->id_lokasi,
            'created_by' => $user->id,
        ]);

        // Simpan detail
        foreach ($request->details as $detail) {
            InquiryDetail::create([
                'inquiry_id' => $inquiry->id,
                'order_list_id' => $detail['order_list_id'] ?? null, // Allow null
                'order_list_detail_id' => $detail['order_list_detail_id'] ?? null, // Allow null
                'sparepart_id' => $detail['sparepart_id'],
                'qty' => $detail['qty'],
                'satuan_id' => $detail['satuan_id'],
                'keterangan' => $detail['keterangan'] ?? null,
                'lokasi_id' => $user->id_lokasi,
            ]);
        }

        // Simpan supplier (convert comma-separated string to array)
        $supplierIds = explode(',', $request->supplier_ids);
        foreach ($supplierIds as $supplierId) {
            if (!empty($supplierId)) {
                InquirySuppliers::create([
                    'inquiry_id' => $inquiry->id,
                    'supplier_id' => $supplierId,
                    'lokasi_id' => $user->id_lokasi,
                ]);
            }
        }

        return redirect()->route('inquiry.index')->with('success', 'Inquiry berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $inquiry = Inquiry::with(['details.sparepart', 'details.satuan', 'suppliers', 'lokasi', 'creator'])->findOrFail($id);
        
        // Check location access
        if (!$this->locationService->hasAccessToLocation($inquiry->lokasi_id)) {
            return redirect()->route('inquiry.index')->with('error', 'Anda tidak memiliki akses ke inquiry tersebut.');
        }
        
        return view('inquiry.show', compact('inquiry'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $inquiry = Inquiry::with([
            'details.sparepart',
            'details.satuan',
            'details.lokasi',
            'details.orderList',
            'details.orderList.lokasi',
            'suppliers'
        ])->findOrFail($id);
        
        // Check location access
        if (!$this->locationService->hasAccessToLocation($inquiry->lokasi_id)) {
            return redirect()->route('inquiry.index')->with('error', 'Anda tidak memiliki akses ke inquiry tersebut.');
        }
        
        $suppliers = MasterSupplier::orderBy('nama_supplier')->get();
        $satuan = MasterSatuan::orderBy('nama_satuan')->get();
        $units = MasterUnit::orderBy('kode_unit')->get();
        $user = Auth::user()->load('lokasi');

        // Serialize details for JS
        $details = $inquiry->details->map(function($detail) {
            $isManual = is_null($detail->order_list_id);

            return [
                'order_list_id' => $detail->order_list_id,
                'order_list_detail_id' => $detail->order_list_detail_id,
                'sparepart_id' => $detail->sparepart_id,
                'qty' => $detail->qty,
                'satuan_id' => $detail->satuan_id,
                'keterangan' => $detail->keterangan,
                'category' => $isManual ? 'manual' : ($detail->orderList ? $detail->orderList->category : 'normal'),
                'nomor_ol' => $isManual ? 'Manual' : ($detail->orderList ? $detail->orderList->nomor_ol : 'N/A'),
                'unit_name' => $isManual ? 'Manual' : ($detail->orderList ? $detail->orderList->unit_name : 'N/A'),
                'lokasi_nama' => $isManual ? ($detail->lokasi ? $detail->lokasi->lokasi_nama : 'N/A') : ($detail->orderList && $detail->orderList->lokasi ? $detail->orderList->lokasi->lokasi_nama : 'N/A'),
                'order_list' => $detail->orderList ? [
                    'nomor_ol' => $detail->orderList->nomor_ol,
                    'unit_name' => $detail->orderList->unit_name,
                    'lokasi' => $detail->orderList->lokasi ? [
                        'lokasi_nama' => $detail->orderList->lokasi->lokasi_nama
                    ] : null
                ] : null,
                'sparepart' => $detail->sparepart ? [
                    'nama_part' => $detail->sparepart->nama_part
                ] : null,
                'satuan' => $detail->satuan ? [
                    'nama_satuan' => $detail->satuan->nama_satuan
                ] : null,
            ];
        });

        return view('inquiry.edit', compact('inquiry', 'suppliers', 'satuan', 'units', 'details', 'user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $inquiry = Inquiry::findOrFail($id);
        
        // Check location access
        if (!$this->locationService->hasAccessToLocation($inquiry->lokasi_id)) {
            return redirect()->route('inquiry.index')->with('error', 'Anda tidak memiliki akses ke inquiry tersebut.');
        }

        $request->validate([
            'tanggal_inquiry' => 'required|date',
            'category' => 'required|in:urgent,normal',
            'keterangan' => 'nullable|string',
            'unit_code' => 'nullable|string',
            'unit_name' => 'nullable|string',
            'serial_number' => 'nullable|string',
            'supplier_ids' => 'required|string',
            'order_list_ids' => 'nullable|string',
            'details' => 'required|array|min:1',
            'details.*.order_list_id' => 'nullable|exists:order_list,id',
            'details.*.order_list_detail_id' => 'nullable|exists:order_list_detail,id',
            'details.*.sparepart_id' => 'required|exists:master_sparepart,id',
            'details.*.qty' => 'required|integer|min:1',
            'details.*.satuan_id' => 'required|exists:master_satuan,id',
            'details.*.keterangan' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            // Update inquiry header
            $inquiry->update([
                'tanggal_inquiry' => $request->tanggal_inquiry,
                'category' => $request->category,
                'keterangan' => $request->keterangan,
                'unit_code' => $request->unit_code,
                'unit_name' => $request->unit_name,
                'serial_number' => $request->serial_number,
            ]);

            // Delete existing details and suppliers
            $inquiry->details()->delete();
            $inquiry->suppliers()->detach();

            // Create new details
            foreach ($request->details as $detail) {
                InquiryDetail::create([
                    'inquiry_id' => $inquiry->id,
                    'order_list_id' => $detail['order_list_id'] ?? null,
                    'order_list_detail_id' => $detail['order_list_detail_id'] ?? null,
                    'sparepart_id' => $detail['sparepart_id'],
                    'qty' => $detail['qty'],
                    'satuan_id' => $detail['satuan_id'],
                    'keterangan' => $detail['keterangan'] ?? null,
                    'lokasi_id' => Auth::user()->id_lokasi,
                ]);
            }

            // Create new supplier relationships
            $supplierIds = explode(',', $request->supplier_ids);
            foreach ($supplierIds as $supplierId) {
                if (!empty($supplierId)) {
                    InquirySuppliers::create([
                        'inquiry_id' => $inquiry->id,
                        'supplier_id' => $supplierId,
                        'lokasi_id' => Auth::user()->id_lokasi,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('inquiry.index')->with('success', 'Inquiry berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $inquiry = Inquiry::findOrFail($id);
        
        // Check location access
        if (!$this->locationService->hasAccessToLocation($inquiry->lokasi_id)) {
            return redirect()->route('inquiry.index')->with('error', 'Anda tidak memiliki akses ke inquiry tersebut.');
        }

        DB::beginTransaction();
        try {
            // Delete related records
            $inquiry->details()->delete();
            $inquiry->suppliers()->detach();
            $inquiry->delete();

            DB::commit();
            return redirect()->route('inquiry.index')->with('success', 'Inquiry berhasil dihapus!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Print the specified Inquiry as PDF
     */
    public function print($id)
    {
        $inquiry = Inquiry::with(['details.sparepart', 'details.satuan', 'suppliers', 'lokasi', 'creator'])->findOrFail($id);
        $supplierIds = request()->query('suppliers');
        if ($supplierIds) {
            $ids = explode(',', $supplierIds);
            $inquiry->setRelation('suppliers', $inquiry->suppliers->whereIn('id', $ids)->values());
        }

        // Get supplier feedback data (multi-brand)
        $supplierFeedback = InquirySupplierFeedback::where('inquiry_id', $id)
            ->with(['supplier', 'inquiryDetail'])
            ->get()
            ->groupBy(['supplier_id', 'inquiry_detail_id']);

        $nomor = preg_replace('/[\/\\\\]/', '-', $inquiry->nomor_inquiry ?? $inquiry->id);
        $filename = 'inquiry-' . $nomor . '.pdf';

        // Jika ada supplier, buat halaman terpisah untuk setiap supplier
        if ($inquiry->suppliers->count() > 0) {
            $pdf = Pdf::loadView('inquiry.print-multi-supplier', compact('inquiry', 'supplierFeedback'));
        } else {
            $pdf = Pdf::loadView('inquiry.print', compact('inquiry', 'supplierFeedback'));
        }

        return $pdf->download($filename);
    }

    /**
     * Print the specified Inquiry for browser
     */
    public function printBrowser($id)
    {
        $inquiry = Inquiry::with(['details.sparepart', 'details.satuan', 'suppliers', 'lokasi', 'creator'])->findOrFail($id);
        $supplierIds = request()->query('suppliers');
        if ($supplierIds) {
            $ids = explode(',', $supplierIds);
            $inquiry->setRelation('suppliers', $inquiry->suppliers->whereIn('id', $ids)->values());
        }

        // Get supplier feedback data (multi-brand)
        $supplierFeedback = InquirySupplierFeedback::where('inquiry_id', $id)
            ->with(['supplier', 'inquiryDetail'])
            ->get()
            ->groupBy(['supplier_id', 'inquiry_detail_id']);

        return view('inquiry.print-browser', compact('inquiry', 'supplierFeedback'));
    }

    /**
     * Simpan feedback supplier untuk inquiry (multi-brand per sparepart)
     */
    public function supplierFeedback(Request $request, $inquiryId, $supplierId)
    {
        $request->validate([
            'feedback.*.*.brand' => 'nullable|string',
            'feedback.*.*.price' => 'nullable|numeric|min:0',
            'feedback.*.*.stock' => 'nullable|integer|min:0',
            'feedback.*.*.weight' => 'nullable|numeric|min:0',
            'feedback.*.*.satuan' => 'nullable|string|max:50',
            'feedback.*.*.location' => 'nullable|string',
        ]);

        $inquiry = Inquiry::findOrFail($inquiryId);

        DB::beginTransaction();
        try {
            // Hapus feedback lama untuk supplier ini
            InquirySupplierFeedback::where('inquiry_id', $inquiryId)
                ->where('supplier_id', $supplierId)
                ->delete();

            // Simpan feedback baru (multi-brand per sparepart)
            $feedbackData = $request->input('feedback', []);

            foreach ($feedbackData as $detailId => $brands) {
                foreach ($brands as $brandData) {
                    // Skip jika brand kosong
                    if (empty($brandData['brand']) && empty($brandData['price']) && empty($brandData['stock'])) {
                        continue;
                    }

                    InquirySupplierFeedback::create([
                        'inquiry_id' => $inquiryId,
                        'supplier_id' => $supplierId,
                        'inquiry_detail_id' => $detailId,
                        'brand' => $brandData['brand'] ?? null,
                        'price' => $brandData['price'] ?? null,
                        'stock' => $brandData['stock'] ?? null,
                        'weight' => $brandData['weight'] ?? null,
                        'satuan' => $brandData['satuan'] ?? null,
                        'location' => $brandData['location'] ?? null,
                        'keterangan' => $brandData['keterangan'] ?? null,
                    ]);
                }
            }

            DB::commit();
            return redirect()->back()->with('success', 'Feedback supplier berhasil disimpan!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function printFeedback($id)
    {
        $inquiry = Inquiry::with(['details.sparepart', 'details.satuan', 'suppliers', 'lokasi', 'creator'])->findOrFail($id);
        $supplierIds = request()->query('suppliers');
        if ($supplierIds) {
            $ids = explode(',', $supplierIds);
            $inquiry->setRelation('suppliers', $inquiry->suppliers->whereIn('id', $ids)->values());
        }
        $suppliers = $inquiry->suppliers;
        $details = $inquiry->details;

        // Ambil feedback multi-brand per supplier per detail
        $feedbacks = InquirySupplierFeedback::where('inquiry_id', $id)
            ->with(['supplier', 'inquiryDetail'])
            ->get()
            ->groupBy(['supplier_id', 'inquiry_detail_id']);

        return view('inquiry.print-feedback', compact('inquiry', 'suppliers', 'details', 'feedbacks'));
    }
}
