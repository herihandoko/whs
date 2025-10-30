<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Sparepart;

class FilterController extends Controller
{
    /**
     * Global spareparts lookup for Select2
     */
    public function spareparts(Request $request)
    {
        $currentUser = Auth::user();
        $search = $request->get('search', '');

        $query = Sparepart::with(['jenisBarang'])
            ->whereNull('deleted_at')
            ->where('is_non_inventory', false);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nomor_part', 'like', "%{$search}%")
                  ->orWhere('nama_part', 'like', "%{$search}%");
            });
        }

        $spareparts = $query->limit(20)->get();

        $result = [];
        $inventoryService = app(\App\Services\InventoryService::class);
        foreach ($spareparts as $sparepart) {
            $stock = $inventoryService->getCurrentStock($sparepart->id, $currentUser->id_lokasi ?? null);
            $sparepartArray = $sparepart->toArray();
            $sparepartArray['current_stock'] = $stock;
            $result[] = $sparepartArray;
        }

        return response()->json($result);
    }
}
