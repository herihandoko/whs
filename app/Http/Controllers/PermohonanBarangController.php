<?php

namespace App\Http\Controllers;

use App\Models\PermohonanBarang;
use App\Models\PermohonanBarangDetail;
use App\Models\Sparepart;
use App\Models\MasterMerek;
use App\Models\MasterUnit;
use App\Models\User;
use App\Notifications\WorkOrderNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use App\Models\Inventory;

class PermohonanBarangController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view_work_order')->only(['index', 'show', 'getData']);
        $this->middleware('permission:create_work_order')->only(['create', 'store']);
        $this->middleware('permission:edit_work_order')->only(['edit', 'update']);
        $this->middleware('permission:delete_work_order')->only(['destroy']);
        $this->middleware('permission:acknowledge_work_order')->only(['acknowledge']);
        $this->middleware('permission:approve_work_order')->only(['approve']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = PermohonanBarang::with(['creator', 'details', 'unit', 'lokasi'])
            ->withCount('details')
            ->byLokasi(); // Filter by current user's location

        // Apply filters
        if ($request->filled('nomor_permohonan')) {
            $query->where('nomor_permohonan', 'like', '%' . $request->nomor_permohonan . '%');
        }

        if ($request->filled('tanggal_periode')) {
            $query->whereDate('tanggal_periode', $request->tanggal_periode);
        }

        if ($request->filled('unit_code')) {
            $query->where('unit_code', 'like', '%' . $request->unit_code . '%');
        }

        if ($request->filled('unit_name')) {
            $query->whereHas('unit', function($q) use ($request) {
                $q->where('nama_unit', 'like', '%' . $request->unit_name . '%');
            });
        }

        if ($request->filled('serial_number')) {
            $query->whereHas('unit', function($q) use ($request) {
                $q->where('serial_number', 'like', '%' . $request->serial_number . '%');
            });
        }

        if ($request->filled('status')) {
            if ($request->status == 'draft') {
                $query->where('status', PermohonanBarang::STATUS_DRAFT);
            } elseif ($request->status == 'submitted') {
                $query->where('status', PermohonanBarang::STATUS_SUBMITTED);
            } elseif ($request->status == 'approved') {
                $query->where('status', PermohonanBarang::STATUS_APPROVED);
            } elseif ($request->status == 'closed') {
                $query->where('status', PermohonanBarang::STATUS_CLOSED);
            } elseif ($request->status == 'cancelled') {
                $query->where('status', PermohonanBarang::STATUS_CANCELLED);
            }
        }

        if ($request->filled('requested_by')) {
            $query->where('requested_by', 'like', '%' . $request->requested_by . '%');
        }

        if ($request->filled('created_at')) {
            $query->whereDate('created_at', $request->created_at);
        }

        $workOrders = $query->orderBy('created_at', 'desc')->paginate(25);
            
        return view('work-order.index', compact('workOrders'));
    }

    /**
     * Get data for DataTables
     */
    public function getData()
    {
        $permohonan = PermohonanBarang::with(['creator', 'details', 'lokasi'])
            ->byLokasi() // Filter by current user's location
            ->orderBy('created_at', 'desc');

        return DataTables::of($permohonan)
            ->addColumn('action', function ($row) {
                $actions = '<div class="btn-group" role="group">';
                
                if (auth()->user()->can('view_work_order')) {
                    $actions .= '<a href="' . route('work-order.show', $row->id) . '" class="btn btn-sm btn-info"><i class="feather icon-eye"></i></a>';
                }
                
                if (!$row->approved_by) {
                    if (auth()->user()->can('edit_work_order')) {
                        $actions .= '<a href="' . route('work-order.edit', $row->id) . '" class="btn btn-sm btn-warning"><i class="feather icon-edit"></i></a>';
                    }
                    if (auth()->user()->can('delete_work_order')) {
                        $actions .= '<button type="button" class="btn btn-sm btn-danger delete-btn" data-id="' . $row->id . '"><i class="feather icon-trash"></i></button>';
                    }
                }
                
                $actions .= '</div>';
                return $actions;
            })
            ->addColumn('status', function ($row) {
                if ($row->approved_by) {
                    return '<span class="badge badge-success">Approved</span>';
                } elseif ($row->acknowledged_by) {
                    return '<span class="badge badge-warning">Acknowledged</span>';
                } else {
                    return '<span class="badge badge-info">Pending</span>';
                }
            })
            ->addColumn('total_items', function ($row) {
                return $row->details->count();
            })
            ->editColumn('tanggal_periode', function ($row) {
                return $row->tanggal_periode ? $row->tanggal_periode->format('d/m/Y') : '-';
            })
            ->editColumn('created_at', function ($row) {
                return $row->created_at->format('d/m/Y H:i');
            })
            ->rawColumns(['action', 'status'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $currentUser = Auth::user();
        
        $units = MasterUnit::all();
        
        // Get users by location
        $users = User::where('id_lokasi', $currentUser->id_lokasi)->get();
        
        // Get users with acknowledge permission (supervisor/manager roles)
        $acknowledgeUsers = User::where('id_lokasi', $currentUser->id_lokasi)
            ->whereHas('roles', function($query) {
                $query->whereIn('name', ['supervisor', 'manager', 'admin']);
            })
            ->get();
        
        // Get users with approve permission (manager/admin roles)
        $approveUsers = User::where('id_lokasi', $currentUser->id_lokasi)
            ->whereHas('roles', function($query) {
                $query->whereIn('name', ['manager', 'admin']);
            })
            ->get();
        
        $currentDate = Carbon::now()->format('d F Y');
        $woNumber = PermohonanBarang::generateWONumber();
        
        return view('work-order.create', compact('units', 'users', 'acknowledgeUsers', 'approveUsers', 'currentDate', 'woNumber'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal_periode' => 'required|date',
            'unit_code' => 'required|exists:master_unit,kode_unit',
            'periode_bulan' => 'nullable|string|max:50',
            'requested_by' => 'required|exists:users,id',
            'acknowledged_by' => 'nullable|exists:users,id',
            'approved_by' => 'nullable|exists:users,id',
            'details' => 'required|array|min:1',
            'details.*.sparepart_id' => 'required|exists:master_sparepart,id',
            'details.*.jumlah_permintaan' => 'required|integer|min:1',
            'details.*.keterangan' => 'nullable|string'
        ]);

        DB::beginTransaction();
        try {
            // Get user names
            $requestedByUser = User::find($request->requested_by);
            $acknowledgedByUser = $request->acknowledged_by ? User::find($request->acknowledged_by) : null;
            $approvedByUser = $request->approved_by ? User::find($request->approved_by) : null;

            // Get unit information
            $unit = MasterUnit::where('kode_unit', $request->unit_code)->first();

            // Create main permohonan
            $permohonan = PermohonanBarang::create([
                'tanggal_periode' => $request->tanggal_periode,
                'keperluan' => 'Permintaan barang untuk unit ' . $unit->nama_unit . ' (' . $unit->kode_unit . ')',
                'periode_bulan' => $request->periode_bulan,
                'nomor_permohonan' => PermohonanBarang::generateWONumber(),
                'requested_by' => $requestedByUser->name,
                'requested_at' => now(),
                'acknowledged_by' => $acknowledgedByUser ? $acknowledgedByUser->name : null,
                'approved_by' => $approvedByUser ? $approvedByUser->name : null,
                'status' => PermohonanBarang::STATUS_DRAFT,
                'unit_code' => $request->unit_code,
                'lokasi_id' => Auth::user()->id_lokasi,
                'created_by' => Auth::id()
            ]);

            // Create details
            foreach ($request->details as $index => $detail) {
                $sparepart = Sparepart::with('merek')->find($detail['sparepart_id']);
                
                PermohonanBarangDetail::create([
                    'permohonan_id' => $permohonan->id,
                    'no_item' => $index + 1,
                    'sparepart_id' => $detail['sparepart_id'],
                    'nomor_part' => $sparepart->nomor_part,
                    'nama_part' => $sparepart->nama_part,
                    'nama_merek' => $sparepart->merek ? $sparepart->merek->nama_merek : '-',
                    'sisa_barang' => $detail['sisa_barang'] ?? 0,
                    'jumlah_permintaan' => $detail['jumlah_permintaan'],
                    'keterangan' => $detail['keterangan'] ?? null,
                    'created_by' => Auth::id()
                ]);
            }

            DB::commit();
            return redirect()->route('work-order.index')->with('success', 'Work Order berhasil dibuat!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $permohonan = PermohonanBarang::with(['details.sparepart', 'creator', 'updater', 'unit'])->findOrFail($id);
        return view('work-order.show', compact('permohonan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $permohonan = PermohonanBarang::with(['details.sparepart'])->findOrFail($id);
        
        if ($permohonan->status !== PermohonanBarang::STATUS_DRAFT) {
            return redirect()->route('work-order.show', $id)->with('error', 'Work Order hanya dapat diedit dari status Draft!');
        }

        $spareparts = Sparepart::with('merek')->get();
        $units = MasterUnit::all();
        
        // Get users by location
        $currentUser = Auth::user();
        $users = User::where('id_lokasi', $currentUser->id_lokasi)->get();
        
        // Get users with acknowledge permission (supervisor/manager roles)
        $acknowledgeUsers = User::where('id_lokasi', $currentUser->id_lokasi)
            ->whereHas('roles', function($query) {
                $query->whereIn('name', ['supervisor', 'manager', 'admin']);
            })
            ->get();
        
        // Get users with approve permission (manager/admin roles)
        $approveUsers = User::where('id_lokasi', $currentUser->id_lokasi)
            ->whereHas('roles', function($query) {
                $query->whereIn('name', ['manager', 'admin']);
            })
            ->get();
        
        // Add current stock data to spareparts
        $spareparts->each(function($sparepart) use ($currentUser) {
            $sparepart->current_stock = Inventory::getCurrentStock($sparepart->id, $currentUser->id_lokasi);
        });
        
        return view('work-order.edit', compact('permohonan', 'spareparts', 'units', 'users', 'acknowledgeUsers', 'approveUsers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $permohonan = PermohonanBarang::findOrFail($id);
        
        if ($permohonan->status !== PermohonanBarang::STATUS_DRAFT) {
            return back()->with('error', 'Work Order hanya dapat diedit dari status Draft!');
        }

        $request->validate([
            'tanggal_periode' => 'required|date',
            'unit_code' => 'required|exists:master_unit,kode_unit',
            'periode_bulan' => 'nullable|string|max:50',
            'requested_by' => 'required|exists:users,id',
            'acknowledged_by' => 'nullable|exists:users,id',
            'approved_by' => 'nullable|exists:users,id',
            'details' => 'required|array|min:1',
            'details.*.sparepart_id' => 'required|exists:master_sparepart,id',
            'details.*.jumlah_permintaan' => 'required|integer|min:1',
            'details.*.keterangan' => 'nullable|string'
        ]);

        DB::beginTransaction();
        try {
            // Get user names
            $requestedByUser = User::find($request->requested_by);
            $acknowledgedByUser = $request->acknowledged_by ? User::find($request->acknowledged_by) : null;
            $approvedByUser = $request->approved_by ? User::find($request->approved_by) : null;

            // Get unit information
            $unit = MasterUnit::where('kode_unit', $request->unit_code)->first();

            // Update main permohonan
            $permohonan->update([
                'tanggal_periode' => $request->tanggal_periode,
                'keperluan' => 'Permintaan barang untuk unit ' . $unit->nama_unit . ' (' . $unit->kode_unit . ')',
                'periode_bulan' => $request->periode_bulan,
                'requested_by' => $requestedByUser->name,
                'acknowledged_by' => $acknowledgedByUser ? $acknowledgedByUser->name : null,
                'approved_by' => $approvedByUser ? $approvedByUser->name : null,
                'unit_code' => $request->unit_code,
                'updated_by' => Auth::id()
            ]);

            // Delete existing details
            $permohonan->details()->delete();

            // Create new details
            foreach ($request->details as $index => $detail) {
                $sparepart = Sparepart::with('merek')->find($detail['sparepart_id']);
                
                PermohonanBarangDetail::create([
                    'permohonan_id' => $permohonan->id,
                    'no_item' => $index + 1,
                    'sparepart_id' => $detail['sparepart_id'],
                    'nomor_part' => $sparepart->nomor_part,
                    'nama_part' => $sparepart->nama_part,
                    'nama_merek' => $sparepart->merek ? $sparepart->merek->nama_merek : '-',
                    'sisa_barang' => $detail['sisa_barang'] ?? 0,
                    'jumlah_permintaan' => $detail['jumlah_permintaan'],
                    'keterangan' => $detail['keterangan'] ?? null,
                    'created_by' => Auth::id()
                ]);
            }

            DB::commit();
            return redirect()->route('work-order.index')->with('success', 'Work Order berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $permohonan = PermohonanBarang::findOrFail($id);
        
        if ($permohonan->status !== PermohonanBarang::STATUS_DRAFT) {
            return response()->json(['success' => false, 'message' => 'Work Order hanya dapat dihapus dari status Draft!']);
        }

        try {
            $permohonan->update(['deleted_by' => Auth::id()]);
            $permohonan->delete();
            return response()->json(['success' => true, 'message' => 'Work Order berhasil dihapus!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    /**
     * Acknowledge the work order
     */
    public function acknowledge(string $id)
    {
        $permohonan = PermohonanBarang::findOrFail($id);
        
        if ($permohonan->acknowledged_by) {
            return back()->with('error', 'Work Order sudah diketahui!');
        }

        $permohonan->update([
            'acknowledged_by' => Auth::user()->name,
            'acknowledged_at' => now(),
            'updated_by' => Auth::id()
        ]);

        return back()->with('success', 'Work Order berhasil diketahui!');
    }

    /**
     * Approve the work order
     */
    public function approve(string $id)
    {
        $permohonan = PermohonanBarang::findOrFail($id);
        
        if ($permohonan->status !== PermohonanBarang::STATUS_SUBMITTED) {
            return back()->with('error', 'Work Order hanya dapat di-approve dari status Submitted!');
        }

        // Check if user has permission to approve (PJO or Kepala Plan)
        $approvedByUser = User::find(Auth::id());
        $permohonan->update([
            'status' => PermohonanBarang::STATUS_APPROVED,
            'approved_by' => $approvedByUser->name,
            'approved_at' => now(),
            'updated_by' => Auth::id()
        ]);

        // Send notification to work order creator
        $this->sendNotificationToCreator($permohonan, 'approved');

        return back()->with('success', 'Work Order berhasil di-approve!');
    }

    /**
     * Submit the work order
     */
    public function submit(string $id)
    {
        $permohonan = PermohonanBarang::findOrFail($id);
        
        if ($permohonan->status !== PermohonanBarang::STATUS_DRAFT) {
            return back()->with('error', 'Work Order hanya dapat di-submit dari status Draft!');
        }

        $permohonan->update([
            'status' => PermohonanBarang::STATUS_SUBMITTED,
            'updated_by' => Auth::id()
        ]);

        // Send notification to users who can approve
        $this->sendNotificationToApprovers($permohonan, 'submitted');

        return back()->with('success', 'Work Order berhasil di-submit!');
    }

    /**
     * Send notification to users who can approve work orders
     */
    private function sendNotificationToApprovers(PermohonanBarang $workOrder, $type)
    {
        // Get users who have approve_work_order permission
        $approvers = User::permission('approve_work_order')->get();
        
        foreach ($approvers as $approver) {
            $approver->notify(new WorkOrderNotification($workOrder, $type));
        }
    }

    /**
     * Send notification to work order creator
     */
    private function sendNotificationToCreator(PermohonanBarang $workOrder, $type)
    {
        if ($workOrder->creator) {
            $workOrder->creator->notify(new WorkOrderNotification($workOrder, $type));
        }
    }

    /**
     * Cancel the work order
     */
    public function cancel(Request $request, string $id)
    {
        $request->validate([
            'cancelled_reason' => 'required|string|max:500'
        ]);

        $permohonan = PermohonanBarang::findOrFail($id);
        
        if ($permohonan->status === PermohonanBarang::STATUS_APPROVED) {
            return back()->with('error', 'Work Order yang sudah di-approve tidak dapat di-cancel!');
        }

        if ($permohonan->status === PermohonanBarang::STATUS_CANCELLED) {
            return back()->with('error', 'Work Order sudah di-cancel!');
        }

        $permohonan->update([
            'status' => PermohonanBarang::STATUS_CANCELLED,
            'cancelled_reason' => $request->cancelled_reason,
            'updated_by' => Auth::id()
        ]);

        // Send notification to work order creator
        $this->sendNotificationToCreator($permohonan, 'cancelled');

        return back()->with('success', 'Work Order berhasil di-cancel!');
    }

    /**
     * Close the work order (when items are pulled to OL)
     */
    public function close(string $id)
    {
        $permohonan = PermohonanBarang::findOrFail($id);
        
        if ($permohonan->status !== PermohonanBarang::STATUS_APPROVED) {
            return back()->with('error', 'Work Order hanya dapat di-close dari status Approved!');
        }

        // TODO: Add validation to check if items are pulled to OL and OL status is submitted

        $permohonan->update([
            'status' => PermohonanBarang::STATUS_CLOSED,
            'updated_by' => Auth::id()
        ]);

        // Send notification to work order creator
        $this->sendNotificationToCreator($permohonan, 'closed');

        return back()->with('success', 'Work Order berhasil di-close!');
    }

    /**
     * Get sparepart data for AJAX search
     */
    public function getSparepartData(Request $request)
    {
        $currentUser = Auth::user();
        $search = $request->get('search', '');
        
        $query = Sparepart::with(['merek', 'jenis', 'kelompok', 'supplier', 'satuan']);
        
        // Filter by user location
        if (!$currentUser->hasRole('super-admin')) {
            $query->where('lokasi_id', $currentUser->id_lokasi);
        }
        
        // Apply search
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nomor_part', 'like', "%{$search}%")
                  ->orWhere('nama_part', 'like', "%{$search}%")
                  ->orWhereHas('merek', function($merekQ) use ($search) {
                      $merekQ->where('nama_merek', 'like', "%{$search}%");
                  });
            });
        }
        
        $spareparts = $query->limit(20)->get();
        
        // Convert to array and add current stock data
        $result = [];
        foreach ($spareparts as $sparepart) {
            $stock = Inventory::getCurrentStock($sparepart->id, $currentUser->id_lokasi);
            $sparepartArray = $sparepart->toArray();
            $sparepartArray['current_stock'] = $stock;
            $result[] = $sparepartArray;
        }
        
        return response()->json($result);
    }

    /**
     * Get sparepart stock data
     */
    public function getSparepartStock($id)
    {
        $currentUser = Auth::user();
        $stock = Inventory::getCurrentStock($id, $currentUser->id_lokasi);
        
        return response()->json(['stock' => $stock]);
    }
}
