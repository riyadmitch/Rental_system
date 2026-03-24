<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        // Only super admin can view audit logs
        if (!auth()->user()->isSuperAdmin()) {
            return redirect()->route('dashboard');
        }

        $query = AuditLog::with('user')->latest();

        // Filter by action
        if ($request->action) {
            $query->where('action', 'like', '%' . $request->action . '%');
        }

        // Filter by role
        if ($request->role) {
            $query->where('user_role', $request->role);
        }

        // Filter by date
        if ($request->date) {
            $query->whereDate('created_at', $request->date);
        }

        $logs = $query->paginate(20);
        $actions = AuditLog::distinct()->pluck('action')->sort()->values();

        return view('super_admin.audit-logs', compact('logs', 'actions'));
    }
}