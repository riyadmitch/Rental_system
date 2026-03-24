<x-app-layout>
    <div class="page-title">&#9881; Super Admin Dashboard</div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    {{-- Stats --}}
    <div class="grid-4">
        <div class="summary-card">
            <h3>Total Owners</h3>
            <div class="amount">{{ $totalOwners }}</div>
        </div>
        <div class="summary-card">
            <h3>Active</h3>
            <div class="amount" style="color:#2e7d32;">{{ $activeOwners }}</div>
        </div>
        <div class="summary-card">
            <h3>Expired</h3>
            <div class="amount" style="color:#f57f17;">{{ $expiredOwners }}</div>
        </div>
        <div class="summary-card">
            <h3>Suspended</h3>
            <div class="amount" style="color:#c62828;">{{ $suspendedOwners }}</div>
        </div>
    </div>

    {{-- Register New Owner --}}
    <div class="card">
        <h3 style="color:#ff6b35; margin-bottom:20px;">&#43; Register New Owner</h3>

        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.register') }}" method="POST">
            @csrf
            <div class="grid-2">
                <div class="mb-4">
                    <label>Full Name</label>
                    <input type="text" name="name" placeholder="e.g. John Doe" value="{{ old('name') }}">
                </div>
                <div class="mb-4">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="e.g. john@email.com" value="{{ old('email') }}">
                </div>
                <div class="mb-4">
                    <label>Phone Number</label>
                    <input type="text" name="phone_number" placeholder="e.g. 0712345678" value="{{ old('phone_number') }}">
                </div>
                <div class="mb-4">
                    <label>National ID</label>
                    <input type="text" name="national_id" placeholder="e.g. 12345678" value="{{ old('national_id') }}">
                </div>
            </div>
            <button type="submit" class="btn-primary">&#128231; Register Owner & Send Credentials</button>
        </form>
    </div>

    {{-- Pending Subscription Verifications --}}
    @if($pendingSubscriptions->count() > 0)
    <div class="card">
        <h3 style="color:#f57f17; margin-bottom:20px;">&#9203; Pending Subscription Payments ({{ $pendingSubscriptions->count() }})</h3>
        <table>
            <thead>
                <tr>
                    <th>Owner</th>
                    <th>Email</th>
                    <th>Plan</th>
                    <th>Transaction Code</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendingSubscriptions as $owner)
                <tr>
                    <td><strong>{{ $owner->name }}</strong></td>
                    <td>{{ $owner->email }}</td>
                    <td>
                        <span style="background:#fff5f0; color:#ff6b35; padding:4px 12px; border-radius:50px; font-size:12px; font-weight:700;">
                            {{ ucfirst($owner->subscription_plan) }} - Ksh {{ $owner->subscription_plan === 'yearly' ? '120,000' : '20,000' }}
                        </span>
                    </td>
                    <td><strong style="color:#ff6b35;">{{ $owner->subscription_transaction_code }}</strong></td>
                    <td>
                        <form action="{{ route('admin.subscription.verify', $owner->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn-success" onclick="return confirm('Verify subscription for {{ $owner->name }}?')">&#10003; Verify</button>
                        </form>
                        <form action="{{ route('admin.subscription.reject', $owner->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn-danger" onclick="return confirm('Reject payment from {{ $owner->name }}?')">&#10007; Reject</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    {{-- All Owners --}}
    <div class="card">
        <h3 style="color:#ff6b35; margin-bottom:20px;">&#128101; All Owners</h3>
        @if($owners->isEmpty())
            <p style="text-align:center; color:#aaa; padding:40px;">No owners registered yet.</p>
        @else
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Properties</th>
                    <th>Plan</th>
                    <th>Subscription</th>
                    <th>Expires</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($owners as $owner)
                <tr>
                    <td><strong>{{ $owner->name }}</strong></td>
                    <td>{{ $owner->email }}</td>
                    <td>{{ $owner->phone_number ?? 'N/A' }}</td>
                    <td style="text-align:center;">{{ $owner->properties_count }}</td>
                    <td>{{ $owner->subscription_plan ? ucfirst($owner->subscription_plan) : 'N/A' }}</td>
                    <td>
                        @if($owner->subscription_status == 'active')
                            <span class="badge-paid">Active</span>
                        @elseif($owner->subscription_status == 'trial')
                            <span class="badge-pending">Trial</span>
                        @elseif($owner->subscription_status == 'expired')
                            <span class="badge-pending">Expired</span>
                        @else
                            <span class="badge-rejected">Suspended</span>
                        @endif
                    </td>
                    <td>{{ $owner->subscription_expires_at ? \Carbon\Carbon::parse($owner->subscription_expires_at)->format('d M Y') : 'N/A' }}</td>
                    <td>{{ $owner->created_at->format('d M Y') }}</td>
                    <td>
                        @if($owner->subscription_status != 'active')
                            <form action="{{ route('admin.activate', $owner->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn-success">Activate</button>
                            </form>
                        @endif
                        @if($owner->subscription_status != 'suspended')
                            <form action="{{ route('admin.suspend', $owner->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn-warning" onclick="return confirm('Suspend {{ $owner->name }}?')">Suspend</button>
                            </form>
                        @endif
                        <form action="{{ route('admin.delete', $owner->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger" onclick="return confirm('Delete {{ $owner->name }}?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</x-app-layout>