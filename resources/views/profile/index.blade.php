<x-app-layout>
    <div class="page-title">My Profile</div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="grid-2">
        <div class="card">
            <h2 style="font-size:18px; font-weight:600; margin-bottom:20px; color:#ff6b35;">Personal Information</h2>

            @if($errors->any())
                <div class="alert-error">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div style="text-align:center; margin-bottom:20px;">
                <div style="width:70px; height:70px; background:#ff6b35; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-size:28px; font-weight:700; color:white;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <p style="margin-top:8px; font-size:16px; font-weight:600;">{{ $user->name }}</p>
                <p style="font-size:13px; color:#aaa;">{{ $user->email }}</p>
                <span style="background:#ff6b35; color:white; padding:2px 12px; border-radius:50px; font-size:12px;">
                    {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                </span>
            </div>

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf

                {{-- Name - locked for tenants --}}
                <div class="mb-4">
                    <label>Full Name</label>
                    @if($user->isTenant())
                        <input type="text" value="{{ $user->name }}" disabled style="background:#eee !important; cursor:not-allowed;">
                        <small style="color:#888; font-size:12px;">&#128274; Name cannot be changed. Contact your caretaker or owner.</small>
                    @else
                        <input type="text" name="name" value="{{ $user->name }}">
                    @endif
                </div>

                {{-- Email - editable for all --}}
                <div class="mb-4">
                    <label>Email Address</label>
                    <input type="email" name="email" value="{{ $user->email }}">
                </div>

                {{-- Phone - editable for all --}}
                <div class="mb-4">
                    <label>Phone Number</label>
                    <input type="text" name="phone_number" value="{{ $user->phone_number }}">
                    @if($user->isTenant())
                        <small style="color:#888; font-size:12px;">This number will be used for M-Pesa STK Push payments</small>
                    @endif
                </div>

                {{-- National ID - locked for all --}}
                <div class="mb-4">
                    <label>National ID</label>
                    <input type="text" value="{{ $user->national_id }}" disabled style="background:#eee !important; cursor:not-allowed;">
                    <small style="color:#888; font-size:12px;">&#128274; National ID cannot be changed.</small>
                </div>

                <div class="mb-4">
                    <label>Member Since</label>
                    <input type="text" value="{{ \Carbon\Carbon::parse($user->created_at)->format('d M Y') }}" disabled style="background:#eee !important;">
                </div>

                @if($user->isOwner())
                <div class="mb-4">
                    <label>Subscription Status</label>
                    <input type="text" value="{{ ucfirst($user->subscription_status ?? 'N/A') }}" disabled style="background:#eee !important;">
                </div>
                @endif

                @if($user->isCaretaker())
                <div class="mb-4">
                    <label>Assigned Property</label>
                    <input type="text" value="{{ $user->property_name ?? 'Not assigned' }}" disabled style="background:#eee !important;">
                </div>
                @endif

                @if($user->isTenant())
                    <button type="submit" class="btn-primary">&#128222; Update Contact Info</button>
                @else
                    <button type="submit" class="btn-primary">Update Profile</button>
                @endif
            </form>
        </div>

        <div>
            <div class="card">
                <h2 style="font-size:18px; font-weight:600; margin-bottom:20px; color:#ff6b35;">Change Password</h2>
                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label>Current Password</label>
                        <input type="password" name="current_password" placeholder="Enter current password">
                    </div>
                    <div class="mb-4">
                        <label>New Password</label>
                        <input type="password" name="password" placeholder="Min 6 characters">
                    </div>
                    <div class="mb-4">
                        <label>Confirm New Password</label>
                        <input type="password" name="password_confirmation" placeholder="Repeat new password">
                    </div>
                    <button type="submit" class="btn-primary">Update Password</button>
                </form>
            </div>

            @if($user->isTenant() && isset($tenantInfo))
            <div class="card" style="margin-top:20px;">
                <h2 style="font-size:18px; font-weight:600; margin-bottom:20px; color:#ff6b35;">My House</h2>
                <table>
                    <tr>
                        <td style="color:#666; padding:8px 0;">Property</td>
                        <td><strong>{{ $tenantInfo->house->property->name }}</strong></td>
                    </tr>
                    <tr>
                        <td style="color:#666; padding:8px 0;">Location</td>
                        <td>{{ $tenantInfo->house->property->location }}</td>
                    </tr>
                    <tr>
                        <td style="color:#666; padding:8px 0;">House Number</td>
                        <td><strong>{{ $tenantInfo->house->house_number }}</strong></td>
                    </tr>
                    <tr>
                        <td style="color:#666; padding:8px 0;">Monthly Rent</td>
                        <td><strong style="color:#ff6b35;">Ksh {{ number_format($tenantInfo->house->rent_amount) }}</strong></td>
                    </tr>
                    <tr>
                        <td style="color:#666; padding:8px 0;">Move In Date</td>
                        <td>{{ \Carbon\Carbon::parse($tenantInfo->move_in_date)->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <td style="color:#666; padding:8px 0;">Pochi Number</td>
                        <td style="color:#ff6b35; font-weight:700;">{{ $tenantInfo->house->property->pochi_number }}</td>
                    </tr>
                    <tr>
                        <td style="color:#666; padding:8px 0;">Status</td>
                        <td>
                            @if($tenantInfo->status == 'active')
                                <span class="badge-paid">Active</span>
                            @else
                                <span class="badge-rejected">Inactive</span>
                            @endif
                        </td>
                    </tr>
                </table>

                @if(!$tenantInfo->vacate_notice_sent)
                <div style="margin-top:20px; padding:15px; background:#fff5f0; border-radius:10px; border-left:4px solid #ff6b35;">
                    <p style="font-size:14px; color:#555; margin-bottom:10px;">Planning to vacate? Give 1 month advance notice to your caretaker/owner.</p>
                    <form action="{{ route('tenant.vacate') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label>Expected Vacate Date</label>
                            <input type="date" name="vacate_date" min="{{ \Carbon\Carbon::now()->addDays(30)->format('Y-m-d') }}">
                        </div>
                        <button type="submit" class="btn-warning" onclick="return confirm('Send vacate notice to owner and caretaker?')">Send Vacate Notice</button>
                    </form>
                </div>
                @else
                <div style="margin-top:20px; padding:15px; background:#fff8e1; border-radius:10px; border-left:4px solid #f57f17;">
                    <p style="font-size:14px; color:#f57f17; font-weight:600;">&#9888; Vacate notice sent!</p>
                    <p style="font-size:13px; color:#555;">Expected vacate date: <strong>{{ \Carbon\Carbon::parse($tenantInfo->vacate_date)->format('d M Y') }}</strong></p>
                </div>
                @endif
            </div>

            <div class="card" style="margin-top:20px;">
                <h2 style="font-size:18px; font-weight:600; margin-bottom:15px; color:#ff6b35;">Payment History</h2>
                @if(isset($payments) && $payments->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th>Amount</th>
                            <th>Transaction</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payments as $payment)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($payment->rent_month)->format('M Y') }}</td>
                            <td>Ksh {{ number_format($payment->amount) }}</td>
                            <td>{{ $payment->transaction_code }}</td>
                            <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}</td>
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
                        @endforeach
                    </tbody>
                </table>
                @else
                <p style="text-align:center; color:#888; padding:20px;">No payments yet.</p>
                @endif
            </div>
            @endif

            @if($user->isCaretaker() && $caretakerTenants->count() > 0)
            <div class="card" style="margin-top:20px;">
                <h2 style="font-size:18px; font-weight:600; margin-bottom:15px; color:#ff6b35;">My Tenants</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>House</th>
                            <th>Phone</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($caretakerTenants as $ct)
                        <tr>
                            <td>{{ $ct->user->name }}</td>
                            <td>{{ $ct->house->house_number }}</td>
                            <td>{{ $ct->phone_number }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>