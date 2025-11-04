<?php

namespace App\Http\Controllers;

use App\Models\PermohonanBarang;
use App\Models\PermohonanBarangDetail;
use App\Models\Sparepart;
use App\Models\MasterUnit;
use App\Models\User;
use App\Notifications\WorkOrderNotification;
use App\Services\LocationAccessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use App\Models\Inventory;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\MasterSatuan;

class PermohonanBarangController extends Controller
{
    protected $locationService;

    public function __construct()
    {
        $this->middleware('permission:view_work_order')->only(['index', 'show', 'getData']);
        $this->middleware('permission:create_work_order')->only(['create', 'store']);
        $this->middleware('permission:edit_work_order')->only(['edit', 'update']);
        $this->middleware('permission:delete_work_order')->only(['destroy']);
        $this->middleware('permission:acknowledge_work_order')->only(['acknowledge']);
        $this->middleware('permission:approve_work_order')->only(['approve']);
        $this->middleware('permission:submit_work_order')->only(['submit']);
        $this->locationService = new LocationAccessService();
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $currentUser = Auth::user();

        $query = PermohonanBarang::with(['creator', 'details', 'unit', 'lokasi'])
            ->withCount('details');

        // If user is not HO or super-admin, filter by their location
        if (!$currentUser->roles->whereIn('name', ['ho', 'super-admin'])->count()) {
            $query->where('lokasi_id', $currentUser->id_lokasi);
        }else{
            $query->whereIn('status', [PermohonanBarang::STATUS_SUBMITTED, PermohonanBarang::STATUS_ACKNOWLEDGED, PermohonanBarang::STATUS_APPROVED,PermohonanBarang::STATUS_CLOSED, PermohonanBarang::STATUS_CANCELLED]);
        }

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
            } elseif ($request->status == 'rejected') {
                $query->where('status', PermohonanBarang::STATUS_REJECTED);
            } elseif ($request->status == 'cancelled') {
                $query->where('status', PermohonanBarang::STATUS_CANCELLED);
            }
        }

        if ($request->filled('requested_by')) {
            $query->where('requested_by', 'like', '%' . $request->requested_by . '%');
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('created_at')) {
            $query->whereDate('created_at', $request->created_at);
        }

        if ($request->filled('nomor_part')) {
            $query->whereHas('details', function($q) use ($request) {
                $q->where('nomor_part', 'like', '%' . $request->nomor_part . '%');
            });
        }

        $workOrders = $query->orderBy('created_at', 'desc')->paginate(10);

        // Get units for filter autocomplete
        $units = MasterUnit::all();

        return view('work-order.index', compact('workOrders', 'units'));
    }

    /**
     * Get data for DataTables
     */
    public function getData()
    {
        $currentUser = Auth::user();

        $permohonan = PermohonanBarang::with(['creator', 'details', 'lokasi']);

        // If user is not HO or super-admin, filter by their location
        if (!$currentUser->roles->whereIn('name', ['ho', 'super-admin'])->count()) {
            $permohonan->byLokasi(); // Filter by current user's location
        }

        $permohonan->orderBy('created_at', 'desc');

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

        $satuan = MasterSatuan::orderBy('nama_satuan')->get();

        return view('work-order.create', compact('units', 'users', 'acknowledgeUsers', 'approveUsers', 'currentDate', 'woNumber', 'currentUser', 'satuan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Debug: Log all request data
        \Log::info('Work Order Store - Request received');
        \Log::info('Work Order Store - All request data: ' . json_encode($request->all()));

        try {
            $request->validate([
                'tanggal_periode' => 'required|date',
                'unit_code' => 'required|exists:master_unit,kode_unit',
                'priority' => 'required|in:normal,urgent',
                'keperluan' => 'nullable|string',
                'details' => 'required|array|min:1',
                'details.*.sparepart_id' => 'required|exists:master_sparepart,id',
                'details.*.satuan_id' => 'required|exists:master_satuan,id',
                'details.*.jumlah_permintaan' => 'required|integer|min:1',
                'details.*.keterangan' => 'nullable|string',
                'action_type' => 'nullable|in:draft,submit',
                'nomor_permohonan' => 'required|string|max:50|unique:permohonan_barang,nomor_permohonan'
            ]);
            \Log::info('Work Order Store - Validation passed');
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Work Order Store - Validation failed: ' . json_encode($e->errors()));
            throw $e;
        }

        DB::beginTransaction();
        try {
            $currentUser = Auth::user();
            $unit = MasterUnit::where('kode_unit', $request->unit_code)->first();

            // Debug action_type
            \Log::info('Work Order Store - Action Type: ' . $request->input('action_type'));
            \Log::info('Work Order Store - All Request Data: ' . json_encode($request->all()));

            // Determine status based on action_type
            $status = $request->input('action_type') === 'submit' ?
                     PermohonanBarang::STATUS_SUBMITTED :
                     PermohonanBarang::STATUS_DRAFT;

            \Log::info('Work Order Store - Determined Status: ' . $status);

            $permohonanData = [
                'tanggal_periode' => $request->tanggal_periode,
                'keperluan' => $request->keperluan ?? 'Permintaan barang untuk unit ' . $unit->nama_unit . ' (' . $unit->kode_unit . ')',
                'priority' => $request->priority,
                // 'nomor_permohonan' => PermohonanBarang::generateWONumber(),
                'nomor_permohonan' => $request->nomor_permohonan,
                'requested_by' => $currentUser->name,
                'requested_by_user_id' => $currentUser->id,
                'requested_at' => now(),
                'status' => $status,
                'unit_code' => $request->unit_code,
                'lokasi_id' => $currentUser->id_lokasi,
                'created_by' => $currentUser->id
            ];

            $permohonan = PermohonanBarang::create($permohonanData);

            foreach ($request->details as $index => $detail) {
                $sparepart = Sparepart::find($detail['sparepart_id']);

                PermohonanBarangDetail::create([
                    'permohonan_id' => $permohonan->id,
                    'no_item' => $index + 1,
                    'sparepart_id' => $detail['sparepart_id'],
                    'nomor_part' => $sparepart->nomor_part,
                    'nama_part' => $sparepart->nama_part,
                    'satuan_id' => $detail['satuan_id'] ?? null,
                    'nama_merek' => '-',
                    'sisa_barang' => $detail['sisa_barang'] ?? 0,
                    'jumlah_permintaan' => $detail['jumlah_permintaan'],
                    'keterangan' => $detail['keterangan'] ?? null,
                    'created_by' => $currentUser->id
                ]);
            }

            DB::commit();

            $successMessage = $status === PermohonanBarang::STATUS_SUBMITTED ?
                             'Work Order berhasil dibuat dan langsung disubmit!' :
                             'Work Order berhasil dibuat sebagai draft!';

            return redirect()->route('work-order.index')->with('success', $successMessage);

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

        $currentUser = Auth::user();
        $spareparts = Sparepart::all();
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

        $satuan = MasterSatuan::orderBy('nama_satuan')->get();

        return view('work-order.edit', compact('permohonan', 'spareparts', 'units', 'users', 'acknowledgeUsers', 'approveUsers', 'satuan'));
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
            'priority' => 'required|in:low,normal,high,urgent',
            'keperluan' => 'nullable|string',
            'details' => 'required|array|min:1',
            'details.*.sparepart_id' => 'required|exists:master_sparepart,id',
            'details.*.satuan_id' => 'required|exists:master_satuan,id',
            'details.*.jumlah_permintaan' => 'required|integer|min:1',
            'details.*.keterangan' => 'nullable|string',
            'action_type' => 'nullable|in:update,submit',
            'nomor_permohonan' => 'required|string|max:50|unique:permohonan_barang,nomor_permohonan' . ($id ? ',' . $id : '')
        ]);
        DB::beginTransaction();
        try {
            $currentUser = Auth::user();
            $unit = MasterUnit::where('kode_unit', $request->unit_code)->first();

            // Debug action_type
            \Log::info('Work Order Update - Action Type: ' . $request->input('action_type'));

            // Determine if we should submit the work order
            $shouldSubmit = $request->input('action_type') === 'submit';

            $updateData = [
                'tanggal_periode' => $request->tanggal_periode,
                'keperluan' => $request->keperluan ?? 'Permintaan barang untuk unit ' . $unit->nama_unit . ' (' . $unit->kode_unit . ')',
                'priority' => $request->priority,
                'requested_by' => $currentUser->name,
                'requested_by_user_id' => $currentUser->id,
                'updated_by' => $currentUser->id,
                'nomor_permohonan' => $request->nomor_permohonan
            ];

            // If submitting, update status and add submitted timestamp
            if ($shouldSubmit) {
                $updateData['status'] = PermohonanBarang::STATUS_SUBMITTED;
                $updateData['requested_at'] = now();
                \Log::info('Work Order Update - Submitting work order');
            }

            $permohonan->update($updateData);
            $permohonan->details()->delete();
            foreach ($request->details as $index => $detail) {
                $sparepart = Sparepart::find($detail['sparepart_id']);
                PermohonanBarangDetail::create([
                    'permohonan_id' => $permohonan->id,
                    'no_item' => $index + 1,
                    'sparepart_id' => $detail['sparepart_id'],
                    'nomor_part' => $sparepart->nomor_part,
                    'nama_part' => $sparepart->nama_part,
                    'satuan_id' => $detail['satuan_id'] ?? null,
                    'nama_merek' => '-',
                    'sisa_barang' => $detail['sisa_barang'] ?? 0,
                    'jumlah_permintaan' => $detail['jumlah_permintaan'],
                    'keterangan' => $detail['keterangan'] ?? null,
                    'created_by' => $currentUser->id
                ]);
            }
            DB::commit();

            $successMessage = $shouldSubmit ?
                             'Work Order berhasil diupdate dan disubmit!' :
                             'Work Order berhasil diupdate!';

            return redirect()->route('work-order.index')->with('success', $successMessage);
        } catch (\Exception $e) {
            DB::rollBack();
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
            // return response()->json(['success' => false, 'message' => 'Work Order hanya dapat dihapus dari status Draft!']);
            return redirect()
            ->route('work-order.index')
            ->with('error', 'Work Order hanya dapat dihapus dari status Draft!');
        }

        try {
            $permohonan->update(['deleted_by' => Auth::id()]);
            $permohonan->delete();
            // return response()->json(['success' => true, 'message' => 'Work Order berhasil dihapus!']);
            return redirect()
            ->route('work-order.index')
            ->with('success', 'Work Order berhasil dihapus!');
        } catch (\Exception $e) {
            // return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()]);
            return redirect()
            ->route('work-order.index')
            ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Submit Work Order
     */
    public function submit(string $id)
    {
        try {
            $permohonan = PermohonanBarang::findOrFail($id);

            if (!$permohonan->canBeSubmitted()) {
                return back()->with('error', 'Work Order tidak dapat disubmit!');
            }

            $requestedByUser = Auth::user();

            $permohonan->update([
                'status' => PermohonanBarang::STATUS_SUBMITTED,
                'requested_by' => $requestedByUser->name,
                'requested_by_user_id' => $requestedByUser->id,
                'updated_by' => $requestedByUser->id
            ]);

            // Send notification to approvers
            $this->sendNotification($permohonan, 'submitted');

            return redirect()->route('work-order.show', $id)->with('success', 'Work Order berhasil disubmit!');

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Acknowledge Work Order
     */
    public function acknowledge(string $id)
    {
        $permohonan = PermohonanBarang::findOrFail($id);

        // if (!Auth::user()->can('acknowledge_work_order') || Auth::user()->id_lokasi != $permohonan->lokasi_id) {
        //     return back()->with('error', 'Anda tidak memiliki hak untuk mengakui Work Order ini!');
        // }

        if (!Auth::user()->can('acknowledge_work_order')) {
            return back()->with('error', 'Anda tidak memiliki hak untuk mengakui Work Order ini!');
        }

        // Check if WO is in submitted status
        // if ($permohonan->status !== PermohonanBarang::STATUS_SUBMITTED) {
        //     return back()->with('error', 'Work Order hanya dapat diakui dalam status Submitted!');
        // }

        $acknowledgedByUser = Auth::user();
        $permohonan->update([
            'status' => $permohonan->status === PermohonanBarang::STATUS_APPROVED ? PermohonanBarang::STATUS_APPROVED : PermohonanBarang::STATUS_ACKNOWLEDGED,
            'acknowledged_by' => $acknowledgedByUser->name,
            'acknowledged_by_user_id' => $acknowledgedByUser->id,
            'acknowledged_at' => now(),
            'updated_by' => $acknowledgedByUser->id
        ]);

        // Send notification to approvers
        $this->sendNotification($permohonan, 'acknowledged');

        return redirect()->route('work-order.show', $id)->with('success', 'Work Order berhasil diakui!');
    }

    /**
     * Approve Work Order
     */
    public function approve(Request $request, string $id)
    {
        $permohonan = PermohonanBarang::findOrFail($id);

        // if (!Auth::user()->can('approve_work_order') || Auth::user()->id_lokasi != $permohonan->lokasi_id) {
        //     return back()->with('error', 'Anda tidak memiliki hak untuk approve Work Order ini!');
        // }
        if (!Auth::user()->can('approve_work_order')) {
            return back()->with('error', 'Anda tidak memiliki hak untuk approve Work Order ini!');
        }

        if (!$permohonan->canBeApproved()) {
            return back()->with('error', 'Work Order tidak dapat diapprove!');
        }

        $approvedByUser = Auth::user();
        $permohonan->update([
            'status' => PermohonanBarang::STATUS_APPROVED,
            'approved_by' => $approvedByUser->name,
            'approved_by_user_id' => $approvedByUser->id,
            'approved_at' => now(),
            'updated_by' => $approvedByUser->id
        ]);

        // Send notification to procurement team
        $this->sendNotification($permohonan, 'approved');

        return redirect()->route('work-order.show', $id)->with('success', 'Work Order berhasil diapprove!');
    }

    /**
     * Reject Work Order
     */
    public function reject(Request $request, string $id)
    {
        $permohonan = PermohonanBarang::findOrFail($id);

        if (!$permohonan->canBeRejected()) {
            return back()->with('error', 'Work Order tidak dapat direject!');
        }

        $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ]);

        $permohonan->update([
            'status' => PermohonanBarang::STATUS_REJECTED,
            'rejection_reason' => $request->rejection_reason,
            'updated_by' => Auth::id()
        ]);

        // Send notification to requester
        $this->sendNotification($permohonan, 'rejected');

        return redirect()->route('work-order.index')->with('success', 'Work Order berhasil direject!');
    }

    /**
     * Send notification for Work Order workflow
     */
    private function sendNotification($permohonan, $action)
    {
        // Determine recipients based on action
        $recipients = [];

        switch ($action) {
            case 'submitted':
                // Notify all acknowledgers and approvers in the same location (kecuali requester)
                $recipients = User::where('id_lokasi', $permohonan->lokasi_id)
                    ->where(function($q) {
                        $q->whereHas('roles.permissions', function($q2) {
                            $q2->whereIn('name', ['acknowledge_work_order', 'approve_work_order']);
                        });
                    })
                    ->where('id', '!=', $permohonan->requested_by_user_id)
                    ->get();
                break;

            case 'acknowledged':
                // Notify approvers (managers and admins)
                $recipients = User::whereHas('roles', function($query) {
                    $query->whereIn('name', ['manager', 'admin']);
                })->where('id_lokasi', $permohonan->lokasi_id)->get();
                break;

            case 'approved':
                // Notify procurement team (admin)
                $recipients = User::whereHas('roles', function($query) {
                    $query->whereIn('name', ['admin']);
                })->where('id_lokasi', $permohonan->lokasi_id)->get();
                break;

            case 'rejected':
                // Notify the requester
                if ($permohonan->requested_by_user_id) {
                    $recipients = User::where('id', $permohonan->requested_by_user_id)->get();
                }
                break;

            case 'cancelled':
                // Notify the requester
                if ($permohonan->requested_by_user_id) {
                    $recipients = User::where('id', $permohonan->requested_by_user_id)->get();
                }
                break;

            case 'closed':
                // Notify the requester
                if ($permohonan->requested_by_user_id) {
                    $recipients = User::where('id', $permohonan->requested_by_user_id)->get();
                }
                break;
        }

        // Send notifications using manual insert with complete data
        foreach ($recipients as $recipient) {
            if ($recipient->id !== Auth::id()) {
                $notificationData = [
                    'title' => $this->getNotificationTitle($action),
                    'message' => $this->getNotificationMessage($permohonan, $action),
                    'type' => 'work_order',
                    'permohonan_barang_id' => $permohonan->id,
                    'action' => $action,
                    'data' => json_encode([
                        'work_order_id' => $permohonan->id,
                        'work_order_number' => $permohonan->nomor_permohonan,
                        'type' => $action,
                        'message' => $this->getNotificationMessage($permohonan, $action),
                        'requested_by' => $permohonan->requested_by,
                        'keperluan' => $permohonan->keperluan,
                        'status' => $permohonan->status,
                        'url' => route('work-order.show', $permohonan->id),
                    ]),
                    'lokasi_id' => $permohonan->lokasi_id,
                    'notifiable_id' => $recipient->id,
                    'notifiable_type' => 'App\Models\User',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                DB::table('notifications')->insert($notificationData);
            }
        }
    }

    /**
     * Get notification title
     */
    private function getNotificationTitle($action)
    {
        switch ($action) {
            case 'submitted':
                return 'Work Order Baru Menunggu Approval';
            case 'acknowledged':
                return 'Work Order Telah Diakui';
            case 'approved':
                return 'Work Order Telah Disetujui';
            case 'rejected':
                return 'Work Order Telah Ditolak';
            case 'cancelled':
                return 'Work Order Telah Dibatalkan';
            case 'closed':
                return 'Work Order Telah Ditutup';
            default:
                return 'Notifikasi Work Order';
        }
    }

    /**
     * Get notification message
     */
    private function getNotificationMessage($permohonan, $action)
    {
        switch ($action) {
            case 'submitted':
                return "Work Order {$permohonan->nomor_permohonan} telah di-submit oleh {$permohonan->requested_by} dan menunggu approval Anda.";
            case 'acknowledged':
                return "Work Order {$permohonan->nomor_permohonan} telah diakui oleh {$permohonan->acknowledged_by} dan siap untuk approval.";
            case 'approved':
                return "Work Order {$permohonan->nomor_permohonan} telah disetujui.";
            case 'rejected':
                return "Work Order {$permohonan->nomor_permohonan} telah ditolak.";
            case 'cancelled':
                return "Work Order {$permohonan->nomor_permohonan} telah dibatalkan.";
            case 'closed':
                return "Work Order {$permohonan->nomor_permohonan} telah ditutup.";
            default:
                return "Ada update untuk Work Order {$permohonan->nomor_permohonan}.";
        }
    }

    /**
     * Get sparepart data for AJAX search
     */
    public function getSparepartData(Request $request)
    {
        $currentUser = Auth::user();
        $search = $request->get('search', '');

        $query = Sparepart::with(['jenisBarang'])->where('deleted_at', null)->where('is_non_inventory', false);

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
        $inventoryService = app(\App\Services\InventoryService::class);
        $stock = $inventoryService->getCurrentStock($id, $currentUser->id_lokasi);

        return response()->json(['stock' => $stock]);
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

        if (!$permohonan->canBeCancelled()) {
            return back()->with('error', 'Work Order tidak dapat di-cancel!');
        }

        $permohonan->update([
            'status' => PermohonanBarang::STATUS_CANCELLED,
            'cancelled_reason' => $request->cancelled_reason,
            'updated_by' => Auth::id()
        ]);

        // Send notification to requester
        $this->sendNotification($permohonan, 'cancelled');

        return redirect()->route('work-order.index')->with('success', 'Work Order berhasil di-cancel!');
    }

    /**
     * Close the work order
     */
    public function close(string $id)
    {
        $permohonan = PermohonanBarang::findOrFail($id);

        if ($permohonan->status !== PermohonanBarang::STATUS_APPROVED) {
            return back()->with('error', 'Work Order hanya dapat di-close jika status approved!');
        }

        $permohonan->update([
            'status' => 'closed',
            'closed_by' => Auth::user()->name,
            'closed_at' => now(),
            'updated_by' => Auth::id()
        ]);

        // Send notification to requester
        $this->sendNotification($permohonan, 'closed');

        return redirect()->route('work-order.show', $id)->with('success', 'Work Order berhasil di-close!');
    }

    /**
     * Print the specified Work Order as PDF
     */
    public function print($id)
    {
        $permohonan = \App\Models\PermohonanBarang::with(['details.sparepart', 'creator', 'updater', 'unit', 'lokasi'])->findOrFail($id);

        // Load user data for signatures
        $requestedByUser = null;
        $acknowledgedByUser = null;
        $approvedByUser = null;

        if ($permohonan->requested_by_user_id) {
            $requestedByUser = \App\Models\User::find($permohonan->requested_by_user_id);
        }
        if ($permohonan->acknowledged_by_user_id) {
            $acknowledgedByUser = \App\Models\User::find($permohonan->acknowledged_by_user_id);
        }
        if ($permohonan->approved_by_user_id) {
            $approvedByUser = \App\Models\User::find($permohonan->approved_by_user_id);
        }
        $nomor = preg_replace('/[\/\\\\]/', '-', $permohonan->nomor_permohonan ?? $permohonan->id);
        $filename = 'work-order-' . $nomor . '.pdf';
        $pdf = Pdf::loadView('work-order.print', compact('permohonan', 'requestedByUser', 'acknowledgedByUser', 'approvedByUser'));
        return $pdf->download($filename);
    }

    /**
     * Print the specified Work Order for browser
     */
    public function printBrowser($id)
    {
        $permohonan = \App\Models\PermohonanBarang::with(['details.sparepart', 'creator', 'updater', 'unit', 'lokasi'])->findOrFail($id);

        // Load user data for signatures
        $requestedByUser = null;
        $acknowledgedByUser = null;
        $approvedByUser = null;

        if ($permohonan->requested_by_user_id) {
            $requestedByUser = \App\Models\User::find($permohonan->requested_by_user_id);
        }
        if ($permohonan->acknowledged_by_user_id) {
            $acknowledgedByUser = \App\Models\User::find($permohonan->acknowledged_by_user_id);
        }
        if ($permohonan->approved_by_user_id) {
            $approvedByUser = \App\Models\User::find($permohonan->approved_by_user_id);
        }

        return view('work-order.print-browser', compact('permohonan', 'requestedByUser', 'acknowledgedByUser', 'approvedByUser'));
    }
}
