<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

/**
 * Ek özellik #40: Etkinlik günlüğü (kim, neyi, ne zaman değiştirdi).
 */
class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(auth()->user()->role === 'yönetici', 403);

        $query = ActivityLog::with('user')->latest('created_at');

        if ($request->filled('action')) {
            $query->where('action', $request->query('action'));
        }

        $logs = $query->paginate(30)->withQueryString();
        $actions = ActivityLog::select('action')->distinct()->orderBy('action')->pluck('action');

        return view('admin.activity-logs.index', compact('logs', 'actions'));
    }
}
