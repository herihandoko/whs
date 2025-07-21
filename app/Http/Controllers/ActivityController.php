<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $activities = Activity::latest()->with('causer');

        if ($request->has('name') && !empty($request->name)) {
            $activities->whereHas('causer', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->name . '%');
            });
        }

        $activities = $activities->paginate(10);
        return view('activities.index', compact('activities'));
    }

}
