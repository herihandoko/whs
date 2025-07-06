<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MasterStatusOrderList;
use Illuminate\Http\Request;

class StatusOrderController extends Controller
{
    public function search(Request $request)
    {
        $search = $request->get('search');
        $page = $request->get('page', 1);
        $perPage = 10;

        $query = MasterStatusOrderList::query();

        if ($search) {
            $query->where('status_name', 'like', '%' . $search . '%');
        }

        $results = $query->orderBy('status_name', 'asc')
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