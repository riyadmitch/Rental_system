<x-app-layout>
    <div class="page-title">Caretaker Dashboard</div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="grid-3">
        <div class="summary-card">
            <h3>Total Tenants</h3>
            <div class="amount">{{ $totalTenants }}</div>
        </div>
        <div class="summary-card">
            <h3>Paid This Month</h3>
            <div class="amount" style="color: #2e7d32;">{{ $paidThisMonth }}</div>
        </div>
        <div class="summary-card">
            <h3>Unpaid This Month</h3>
            <div class="amount" style="color: #c62828;">{{ $unpaidThisMonth }}</div>
        </div>
    </div>

    <div class="grid-2">
        <div class="card">
            <h3 style="margin-bottom: 15px;">Recent Payments</h3>
            <table>
                <thead>
                    <tr>
                        <th>Tenant</th>
                        <th>House</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentPayments as $payment)
                    <tr>
                        <td>{{ $payment->tenant->user->name }}</td>
                        <td>{{ $payment->house->house_number }}</td>
                        <td>Ksh {{ number_format($payment->amount, 2) }}</td>
                        <td>
                            @if($payment->status == 'verified')
                                <span class="badge-paid">Verified</span>
                            @elseif($payment->status == 'pending')
                                <span class="badge-pending">Pending</span>
                            @else
                                <span class="badge-rejected">Rejected</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align:center; color:#aaa;">No payments yet</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card">
            <h3 style="margin-bottom: 15px;">Recent Notifications</h3>
            @forelse($notifications as $notification)
                <div style="padding: 12px; border-bottom: 1px solid #f0f0f0;">
                    <p style="font-size: 14px; font-weight: 600;">{{ $notification->title }}</p>
                    <p style="font-size: 13px; color: #666;">{{ $notification->message }}</p>
                    <p style="font-size: 12px; color: #aaa;">{{ $notification->created_at->diffForHumans() }}</p>
                </div>
            @empty
                <p style="color: #aaa; text-align: center; padding: 20px;">No new notifications</p>
            @endforelse
            <a href="{{ route('notifications.index') }}" style="color: #ff6b35; font-size: 13px; display: block; margin-top: 10px;">View all notifications →</a>
        </div>
    </div>

    <div class="card">
        <h3 style="margin-bottom: 15px;">Quick Actions</h3>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="{{ route('tenants.create') }}" class="btn-primary">+ Register Tenant</a>
            <a href="{{ route('tenants.index') }}" class="btn-secondary">View Tenants</a>
            <a href="{{ route('payments.index') }}" class="btn-secondary">View Payments</a>
            <a href="{{ route('profile.index') }}" class="btn-secondary">My Profile</a>
        </div>
    </div>
</x-app-layout>