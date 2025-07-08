<?php

namespace App\Http\Controllers;

use App\Models\MasterStatusOrderList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class MasterStatusOrderListController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:view_status_order|create_status_order|edit_status_order|delete_status_order']);
    }

    public function index(Request $request)
    {
        $this->middleware(['permission:view_status_order']);
        $query = MasterStatusOrderList::query();

        if ($request->has('status_name') && !empty($request->status_name)) {
            $query->where('status_name', 'like', '%' . $request->status_name . '%');
        }

        $statusOrders = $query->paginate(10);
        return view('master.status-order.index', compact('statusOrders'));
    }

    public function create()
    {
        $this->middleware(['permission:create_status_order']);
        return view('master.status-order.create');
    }

    public function store(Request $request)
    {
        $this->middleware(['permission:create_status_order']);
        
        $validator = Validator::make($request->all(), [
            'status_name' => [
                'required',
                'max:100',
                Rule::unique('master_status_order_list', 'status_name')->whereNull('deleted_at')
            ],
            'description' => 'nullable',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('status-order.create')
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->all();
        $data['status_name'] = strtoupper($data['status_name']);
        $data['created_by'] = Auth::id();
        
        MasterStatusOrderList::create($data);
        return redirect()
            ->route('status-order.index')
            ->with('success', 'Status order berhasil ditambahkan');
    }

    public function edit(MasterStatusOrderList $statusOrder)
    {
        $this->middleware(['permission:edit_status_order']);
        return view('master.status-order.edit', compact('statusOrder'));
    }

    public function update(Request $request, MasterStatusOrderList $statusOrder)
    {
        $this->middleware(['permission:edit_status_order']);
        
        $validator = Validator::make($request->all(), [
            'status_name' => [
                'required',
                'max:100',
                Rule::unique('master_status_order_list', 'status_name')
                    ->whereNull('deleted_at')
                    ->ignore($statusOrder->id)
            ],
            'description' => 'nullable',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('status-order.edit', $statusOrder->id)
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->all();
        $data['status_name'] = strtoupper($data['status_name']);
        $data['updated_by'] = Auth::id();
        
        $statusOrder->update($data);
        return redirect()
            ->route('status-order.index')
            ->with('success', 'Status order berhasil diperbarui');
    }

    public function destroy(MasterStatusOrderList $statusOrder)
    {
        $this->middleware(['permission:delete_status_order']);
        
        $statusOrder->deleted_by = Auth::id();
        $statusOrder->save();
        $statusOrder->delete();
        
        return redirect()
            ->route('status-order.index')
            ->with('success', 'Status order berhasil dihapus');
    }
}
