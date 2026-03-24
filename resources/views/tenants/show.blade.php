<x-app-layout>
    <div class="page-title">Tenant Details</div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="grid-2">
        <div class="card">
            <h3 style="margin-bottom: 15px; color: #ff6b35;">Personal Information</h3>
            <table>
                <tr>
                    <td style="color: #888; width: 40%;">Full Name</td>
                    <td>{{ $tenant->user->name }}</td>
                </tr>
                <tr>
                    <td style="color: #888;">Email</td>
                    <td>{{ $tenant->user->email }}</td>
                </tr>
                <tr>
                    <td style="color: #888;">Phone Number</td>
                    <td>{{ $tenant->phone_number }}</td>
                </tr>
                <tr>
                    <td style="color: #888;">National ID</td>
                    <td>{{ $tenant->national_id }}</td>
                </tr>
                <tr>
                    <td style="color: #888;">Move In Date</td>
                    <td>{{ $tenant->move_in_date }}</td>
                </tr>
                <tr>
                    <td style="color: #888;">Status</td>
                    <td>
                        @if($tenant->status == 'active')
                            <span class="badge-paid">Active</span>
                        @else
                            <span class="badge-rejected">Inactive</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        <div class="card">
            <h3 style="margin-bottom: 15px; color: #ff6b35;">House Information</h3>
            <table>
                <tr>
                    <td style="color: #888; width: 40%;">House Number</td>
                    <td>{{ $tenant->house->house_number }}</td>
                </tr>
                <tr>
                    <td style="color: #888;">Property</td>
                    <td>{{ $tenant->house->property->name }}</td>
                </tr>
                <tr>
                    <td style="color: #888;">Location</td>
                    <td>{{ $tenant->house->property->location }}</td>
                </tr>
                <tr>
                    <td style="color: #888;">Monthly Rent</td>
                    <td>Ksh {{ number_format($tenant->house->rent_amount, 2) }}</td>
                </tr>
                <tr>
                    <td style="color: #888;">Pochi Number</td>
                    <td style="color: #ff6b35; font-weight: 700;">{{ $tenant->house->property->pochi_number }}</td>
                </tr>
            </table>
        </div>
    </div>

    <div class="card">
        <h3 style="margin-bottom: 15px; color: #ff6b35;">Payment History</h3>
        <table>
            <thead>
                <tr>
                    <th>Month</th>
                    <th>Amount</th>
                    <th>Transaction Code</th>
                    <th>Payment Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tenant->payments as $payment)
                <tr>
                    <td>{{ $payment->rent_month }}</td>
                    <td>Ksh {{ number_format($payment->amount, 2) }}</td>
                    <td>{{ $payment->transaction_code }}</td>
                    <td>{{ $payment->payment_date }}</td>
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
                    <td colspan="5" style="text-align:center; color:#888;">No payments yet</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <a href="{{ route('tenants.index') }}" class="btn-secondary">← Back to Tenants</a>
</x-app-layout>