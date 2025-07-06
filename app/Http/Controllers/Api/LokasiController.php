<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MasterDataLokasi;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    public function search(Request $request)
    {
        $search = $request->get('search');
        $page = $request->get('page', 1);
        $perPage = 10;

        $query = MasterDataLokasi::query();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('lokasi_nama', 'like', '%' . $search . '%')
                  ->orWhere('lokasi_kota', 'like', '%' . $search . '%')
                  ->orWhere('lokasi_provinsi', 'like', '%' . $search . '%');
            });
        }

        $results = $query->orderBy('lokasi_nama', 'asc')
                        ->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'data' => $results->items(),
            'next_page_url' => $results->nextPageUrl(),
            'prev_page_url' => $results->previousPageUrl(),
            'current_page' => $results->currentPage(),
            'last_page' => $results->lastPage(),
            'total' => $results->total()
        ]);
    }
} 