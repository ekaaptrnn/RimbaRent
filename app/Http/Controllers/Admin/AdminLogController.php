<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class AdminLogController extends Controller
{
    public function index(Request $request)
    {
        $actorId = $request->query('actor_id');
        $action = $request->query('action');

        $query = ActivityLog::with('actor')->latest();

        if (!empty($actorId)) {
            $query->where('actor_id', $actorId);
        }

        if (!empty($action)) {
            $query->where('action', 'like', "%{$action}%");
        }

        $logs = $query->paginate(25)->withQueryString();
        $actors = User::whereIn('role', ['STAFF', 'ADMIN'])->get();

        return view('admin.logs.index', compact('logs', 'actors', 'actorId', 'action'));
    }
}
