<x-app-layout>
    <div class="page-title">📋 Audit Logs</div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    {{-- Filters --}}
    <div class="card" style="margin-bottom:20px;">
        <form method="GET" action="{{ route('admin.audit-logs') }}" style="display:flex; gap:15px; flex-wrap:wrap; align-items:flex-end;">
            <div>
                <label>Filter by Action</label>
                <select name="action" style="width:200px;">
                    <option value="">All Actions</option>
                    @foreach($actions as $action)
                        <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>{{ $action }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Filter by Role</label>
                <select name="role" style="width:150px;">
                    <option value="">All Roles</option>
                    <option value="super_admin" {{ request('role') == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                    <option value="owner" {{ request('role') == 'owner' ? 'selected' : '' }}>Owner</option>
                    <option value="caretaker" {{ request('role') == 'caretaker' ? 'selected' : '' }}>Caretaker</option>
                </select>
            </div>
            <div>
                <label>Filter by Date</label>
                <input type="date" name="date" value="{{ request('date') }}" style="width:170px;">
            </div>
            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn-primary" style="padding:8px 20px;">🔍 Filter</button>
                @if(request('action') || request('role') || request('date'))
                    <a href="{{ route('admin.audit-logs') }}" class="btn-secondary" style="padding:8px 20px;">Clear</a>
                @endif
            </div>
        </form>
    </div>

    {{-- Stats --}}
    <div class="grid-4" style="margin-bottom:20px;">
        <div class="summary-card">
            <h3>Total Logs</h3>
            <div class="amount">{{ $logs->total() }}</div>
        </div>
        <div class="summary-card">
            <h3>Today</h3>
            <div class="amount" style="color:#2e7d32;">{{ \App\Models\AuditLog::whereDate('created_at', today())->count() }}</div>
        </div>
        <div class="summary-card">
            <h3>This Week</h3>
            <div class="amount" style="color:#1565c0;">{{ \App\Models\AuditLog::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count() }}</div>
        </div>
        <div class="summary-card">
            <h3>This Month</h3>
            <div class="amount" style="color:#6a1b9a;">{{ \App\Models\AuditLog::whereMonth('created_at', now()->month)->count() }}</div>
        </div>
    </div>

    {{-- Logs Table --}}
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h3>Activity Log</h3>
            <p style="color:#888; font-size:13px;">Showing {{ $logs->firstItem() ?? 0 }} - {{ $logs->lastItem() ?? 0 }} of {{ $logs->total() }} records</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Date & Time</th>
                    <th>User</th>
                    <th>Role</th>
                    <th>Action</th>
                    <th>Description</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td style="white-space:nowrap; font-size:13px;">
                        {{ $log->created_at->format('d M Y') }}<br>
                        <span style="color:#888;">{{ $log->created_at->format('H:i:s') }}</span>
                    </td>
                    <td>
                        <strong>{{ $log->user_name }}</strong>
                    </td>
                    <td>
                        @if($log->user_role == 'super_admin')
                            <span style="background:#fce4ec; color:#c62828; padding:2px 8px; border-radius:50px; font-size:12px;">Super Admin</span>
                        @elseif($log->user_role == 'owner')
                            <span style="background:#e3f2fd; color:#1565c0; padding:2px 8px; border-radius:50px; font-size:12px;">Owner</span>
                        @elseif($log->user_role == 'caretaker')
                            <span style="background:#e8f5e9; color:#2e7d32; padding:2px 8px; border-radius:50px; font-size:12px;">Caretaker</span>
                        @else
                            <span style="background:#f5f5f5; color:#555; padding:2px 8px; border-radius:50px; font-size:12px;">{{ ucfirst($log->user_role) }}</span>
                        @endif
                    </td>
                    <td>
                        <span style="background:#fff5f0; color:#ff6b35; padding:2px 10px; border-radius:50px; font-size:12px; font-weight:600;">{{ $log->action }}</span>
                    </td>
                    <td style="font-size:13px; color:#555;">{{ $log->description }}</td>
                    <td style="font-size:12px; color:#888;">{{ $log->ip_address }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center; color:#888; padding:40px;">No audit logs found</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        @if($logs->hasPages())
        <div style="margin-top:20px; display:flex; justify-content:center;">
            {{ $logs->appends(request()->query())->links() }}
        </div>
        @endif
    </div>

    {{-- Add link to navbar for super admin --}}
</x-app-layout>