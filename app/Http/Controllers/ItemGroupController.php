<?php

namespace App\Http\Controllers;

use App\Models\ItemGroup;
use App\Models\ItemGroupItem;
use App\Models\Sparepart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class ItemGroupController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:super-admin|admin|manager|supervisor|staff-request');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Handle AJAX autocomplete requests
        if ($request->ajax()) {
            if ($request->filled('ajax_nomor_part')) {
                $query = $request->ajax_nomor_part;
                $spareparts = Sparepart::where('nomor_part', 'like', "%{$query}%")
                    ->select('nomor_part')
                    ->distinct()
                    ->limit(10)
                    ->get();

                return response()->json(['nomor_parts' => $spareparts]);
            }

            if ($request->filled('ajax_nama_part')) {
                $query = $request->ajax_nama_part;
                $spareparts = Sparepart::where('nama_part', 'like', "%{$query}%")
                    ->select('nama_part')
                    ->distinct()
                    ->limit(10)
                    ->get();

                return response()->json(['nama_parts' => $spareparts]);
            }
        }

        $query = ItemGroup::with(['items.sparepart.jenisBarang', 'creator']);

        // Filter by user location for non-super-admin users
        if (!$user->roles->contains('name', 'super-admin')) {
            $query->whereHas('items.sparepart', function($q) use ($user) {
                $q->where('lokasi_id', $user->id_lokasi);
            });
        }

        // Apply name filter
        if ($request->filled('name')) {
            $query->where('name', 'like', "%{$request->name}%");
        }

        // Apply description filter
        if ($request->filled('description')) {
            $query->where('description', 'like', "%{$request->description}%");
        }

        // Apply kode sparepart filter
        if ($request->filled('kode_sparepart')) {
            $query->whereHas('items.sparepart', function($q) use ($request) {
                $q->where('nomor_part', 'like', "%{$request->kode_sparepart}%");
            });
        }

        // Apply nama sparepart filter
        if ($request->filled('nama_sparepart')) {
            $query->whereHas('items.sparepart', function($q) use ($request) {
                $q->where('nama_part', 'like', "%{$request->nama_sparepart}%");
            });
        }

        // Apply jenis barang filter
        if ($request->filled('jenis_barang_id')) {
            $query->whereHas('items.sparepart', function($q) use ($request) {
                $q->where('jenis_barang_id', $request->jenis_barang_id);
            });
        }

        $itemGroups = $query->orderBy('created_at', 'desc')->paginate(15);

        // Get spareparts for autocomplete
        $sparepartsQuery = Sparepart::select('nomor_part', 'nama_part');
        if (!$user->roles->contains('name', 'super-admin')) {
            $sparepartsQuery->where('lokasi_id', $user->id_lokasi);
        }
        $spareparts = $sparepartsQuery->distinct()->get();

        // Get jenis barang for filter
        $jenisBarangQuery = \App\Models\MasterJenisBarang::select('id', 'nama_jenis');
        $jenisBarang = $jenisBarangQuery->orderBy('nama_jenis')->get();

        return view('item-groups.index', compact('itemGroups', 'spareparts', 'jenisBarang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();

        // Get spareparts filtered by user location
        $sparepartsQuery = Sparepart::with(['jenisBarang', 'supplier']);
        if (!$user->roles->contains('name', 'super-admin')) {
            $sparepartsQuery->where('lokasi_id', $user->id_lokasi);
        }
        $spareparts = $sparepartsQuery->get();

        return view('item-groups.create', compact('spareparts'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:item_groups,name',
            'description' => 'nullable|string',
            'sparepart_ids' => 'required|array|min:1',
            'sparepart_ids.*' => 'exists:master_sparepart,id',
            'default_sparepart_id' => 'required|exists:master_sparepart,id'
        ]);

        DB::beginTransaction();
        try {
            $itemGroup = ItemGroup::create([
                'name' => $request->name,
                'description' => $request->description,
                'created_by' => Auth::id()
            ]);

            // Add spareparts to the group
            foreach ($request->sparepart_ids as $sparepartId) {
                ItemGroupItem::create([
                    'item_group_id' => $itemGroup->id,
                    'sparepart_id' => $sparepartId,
                    'is_default' => $sparepartId == $request->default_sparepart_id,
                    'created_by' => Auth::id()
                ]);

                // Simpan relasi interchange jika ada
                if (isset($request->interchanges[$sparepartId]) && is_array($request->interchanges[$sparepartId])) {
                    foreach ($request->interchanges[$sparepartId] as $interchangeId) {
                        if ($interchangeId != $sparepartId) {
                            DB::table('sparepart_interchanges')->updateOrInsert([
                                'sparepart_id' => $sparepartId,
                                'interchange_id' => $interchangeId
                            ], []);
                        }
                    }
                }
            }

            DB::commit();

            return redirect()->route('item-groups.index')
                ->with('success', 'Kelompok barang berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Terjadi kesalahan saat menyimpan data.']);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(ItemGroup $itemGroup)
    {
        $itemGroup->load(['items.sparepart.jenisBarang', 'items.sparepart.supplier', 'creator']);
        // Load interchanges untuk setiap sparepart di kelompok
        foreach ($itemGroup->items as $item) {
            $item->sparepart->load('interchanges');
        }
        return view('item-groups.show', compact('itemGroup'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ItemGroup $itemGroup)
    {
        $user = Auth::user();

        $itemGroup->load(['items.sparepart']);

        // Get spareparts filtered by user location
        $sparepartsQuery = Sparepart::with(['jenisBarang', 'supplier']);
        if (!$user->roles->contains('name', 'super-admin')) {
            $sparepartsQuery->where('lokasi_id', $user->id_lokasi);
        }
        $spareparts = $sparepartsQuery->get();

        return view('item-groups.edit', compact('itemGroup', 'spareparts'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ItemGroup $itemGroup)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('item_groups', 'name')->ignore($itemGroup->id)
            ],
            'description' => 'nullable|string',
            'sparepart_ids' => 'required|array|min:1',
            'sparepart_ids.*' => 'exists:master_sparepart,id',
            'default_sparepart_id' => 'required|exists:master_sparepart,id'
        ]);

        DB::beginTransaction();
        try {
            $itemGroup->update([
                'name' => $request->name,
                'description' => $request->description
            ]);

            // Hapus semua item lama
            ItemGroupItem::where('item_group_id', $itemGroup->id)->delete();

            // Hapus semua relasi interchange untuk sparepart yang terkait kelompok ini
            $sparepartIds = $request->sparepart_ids;
            DB::table('sparepart_interchanges')
                ->whereIn('sparepart_id', $sparepartIds)
                ->delete();

            // Tambahkan item baru dan relasi interchange
            foreach ($sparepartIds as $sparepartId) {
                ItemGroupItem::create([
                    'item_group_id' => $itemGroup->id,
                    'sparepart_id' => $sparepartId,
                    'is_default' => $sparepartId == $request->default_sparepart_id,
                    'created_by' => Auth::id()
                ]);

                // Simpan relasi interchange jika ada
                if (isset($request->interchanges[$sparepartId]) && is_array($request->interchanges[$sparepartId])) {
                    foreach ($request->interchanges[$sparepartId] as $interchangeId) {
                        if ($interchangeId != $sparepartId) {
                            DB::table('sparepart_interchanges')->updateOrInsert([
                                'sparepart_id' => $sparepartId,
                                'interchange_id' => $interchangeId
                            ], []);
                        }
                    }
                }
            }

            DB::commit();

            return redirect()->route('item-groups.index')
                ->with('success', 'Kelompok barang berhasil diupdate.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Terjadi kesalahan saat menyimpan data.']);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ItemGroup $itemGroup)
    {
        try {
            $itemGroup->deleted_by = Auth::id();
            $itemGroup->save();
            $itemGroup->delete();

            return redirect()->route('item-groups.index')
                ->with('success', 'Kelompok barang berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Terjadi kesalahan saat menghapus data.']);
        }
    }
}
