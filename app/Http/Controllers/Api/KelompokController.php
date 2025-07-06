<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MasterKelompok;
use Illuminate\Http\Request;

class KelompokController extends Controller
{
    public function search(Request $request)
    {
        $search = $request->get('search');
        $page = $request->get('page', 1);
        $perPage = 10;

        $query = MasterKelompok::query();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama_kelompok', 'like', '%' . $search . '%')
                  ->orWhere('kode_kelompok', 'like', '%' . $search . '%');
            });
        }

        $results = $query->orderBy('nama_kelompok', 'asc')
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