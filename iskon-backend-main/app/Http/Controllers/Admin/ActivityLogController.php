<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;
use App\Models\Admin\Admin;;

class ActivityLogController extends Controller
{
    public function index(Request $request)
{
    $logs = Activity::with('causer')

        // Admin filter
        ->when($request->admin_id, function ($q) use ($request) {
            $q->where('causer_id', $request->admin_id);
        })

        // Action filter
        ->when($request->action, function ($q) use ($request) {
            $q->where('description', $request->action);
        })

        // Module filter
        ->when($request->module, function ($q) use ($request) {
            $q->where('subject_type', 'LIKE', '%'.$request->module.'%');
        })

        // Date from
        ->when($request->from_date, function ($q) use ($request) {
            $q->whereDate('created_at', '>=', $request->from_date);
        })

        // Date to
        ->when($request->to_date, function ($q) use ($request) {
            $q->whereDate('created_at', '<=', $request->to_date);
        })

        ->latest()
        ->paginate(10)
        ->withQueryString();

    // Admin dropdown ke liye
    $admins = Admin::select('id','name')->get();

    return view('admin.activity_logs.index', compact('logs','admins'));
}

    public function show($id)
    {
        $log = Activity::with('causer')->findOrFail($id);
        // dd($log);
        return view('admin.activity_logs.show', compact('log'));
    }
}
