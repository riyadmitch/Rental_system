<x-app-layout>
    <div class="page-title">My Dashboard</div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if($tenant)

    {{-- Vacate Notice Banner --}}
    @if($tenant->vacate_date)
    <div style="background: #fff5f0; border: 2px solid #ff6b35; border-radius: 10px; padding: 16px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <div>
            <p style="color: #c62828; font-weight: 700; font-size: 15px;">&#9888; Vacate Notice Active</p>
            <p style="color: #555; font-size: 14px; margin-top: 4px;">You are expected to vacate by <strong>{{ \Carbon\Carbon::parse($tenant->vacate_date)->format('d M Y') }}</strong>.</p>
        </div>
        <div style="background: #ff6b35; color: white; border-radius: 10px; padding: 10px 20px; text-align: center;">
            <p style="font-size: 24px; font-weight: 700; line-height: 1;">{{ now()->diffInDays(\Carbon\Carbon::parse($tenant->vacate_date), false) }}</p>
            <p style="font-size: 12px;">days remaining</p>
        </div>
    </div>
    @endif

    {{-- Late Payment Warning --}}
    @if($latePayment)
    <div style="background: #fff3cd; border: 2px solid #f57f17; border-radius: 10px; padding: 16px; margin-bottom: 20px;">
        <p style="color: #f57f17; font-weight: 700; font-size: 15px;">&#9888; Late Payment Warning</p>
        <p style="color: #555; font-size: 14px; margin-top: 4px;">Your rent of <strong>Ksh {{ number_format($tenant->house->rent_amount) }}</strong> for <strong>{{ now()->format('F Y') }}</strong> has not been paid. Please pay immediately.</p>
        <a href="{{ route('payments.create') }}" class="btn-primary" style="display: inline-block; margin-top: 10px;">Pay Now</a>
    </div>
    @endif

    <div class="grid-2">
        <div class="card">
            <h3 style="margin-bottom: 15px;">My House Details</h3>
            <table>
                <tr>
                    <td style="color: #666;">House Number</td>
                    <td><strong>{{ $tenant->house->house_number }}</strong></td>
                </tr>
                <tr>
                    <td style="color: #666;">Property</td>
                    <td><strong>{{ $tenant->house->property->name }}</strong></td>
                </tr>
                <tr>
                    <td style="color: #666;">Location</td>
                    <td>{{ $tenant->house->property->location }}</td>
                </tr>
                <tr>
                    <td style="color: #666;">Monthly Rent</td>
                    <td><strong>Ksh {{ number_format($tenant->house->rent_amount, 2) }}</strong></td>
                </tr>
                <tr>
                    <td style="color: #666;">Move In Date</td>
                    <td>{{ \Carbon\Carbon::parse($tenant->move_in_date)->format('d M Y') }}</td>
                </tr>
                <tr>
                    <td style="color: #666;">Pochi Number</td>
                    <td style="color: #ff6b35; font-weight: 700;">{{ $tenant->house->property->pochi_number }}</td>
                </tr>
                @if($caretaker)
                <tr>
                    <td style="color: #666;">Caretaker</td>
                    <td><strong>{{ $caretaker->name }}</strong></td>
                </tr>
                <tr>
                    <td style="color: #666;">Caretaker Phone</td>
                    <td style="color: #ff6b35; font-weight: 600;">{{ $caretaker->phone_number ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td style="color: #666;">Caretaker Email</td>
                    <td>{{ $caretaker->email }}</td>
                </tr>
                @else
                <tr>
                    <td style="color: #666;">Caretaker</td>
                    <td style="color: #aaa;">Not assigned</td>
                </tr>
                @endif
            </table>

            {{-- Vacate Notice Form --}}
            <div style="margin-top: 20px; border-top: 1px solid #f0f0f0; padding-top: 15px;">
                @php
                    $correctionsLeft = 3 - ($tenant->vacate_corrections ?? 0);
                    $canSubmit = !$tenant->vacate_notice_sent || $correctionsLeft > 0;
                @endphp

                @if(!$canSubmit)
                    <div style="background: #fff5f0; border-radius: 8px; padding: 12px; text-align: center;">
                        <p style="color: #c62828; font-size: 13px; font-weight: 600;">You have used all 3 correction attempts.</p>
                        <p style="color: #888; font-size: 12px; margin-top: 4px;">Contact the owner to change your vacate date.</p>
                    </div>
                @else
                    @if($tenant->vacate_notice_sent)
                        <div style="background: #f0fff4; border-radius: 8px; padding: 10px; margin-bottom: 10px;">
                            <p style="color: #2e7d32; font-size: 13px;">Current vacate date: <strong>{{ \Carbon\Carbon::parse($tenant->vacate_date)->format('d M Y') }}</strong></p>
                            <p style="color: #888; font-size: 12px; margin-top: 4px;">Corrections remaining: <strong style="color: #ff6b35;">{{ $correctionsLeft }}/3</strong></p>
                        </div>
                    @endif

                    <button onclick="toggleVacateForm()" class="btn-danger" style="width: 100%;">
                        {{ $tenant->vacate_notice_sent ? 'Update Vacate Date' : 'Submit Vacate Notice' }}
                    </button>

                    <div id="vacate-form" style="display:none; margin-top: 15px; background: #fff5f0; border-radius: 10px; padding: 15px;">
                        <p style="font-size: 13px; color: #888; margin-bottom: 10px;">
                            Notice must be at least <strong>30 days</strong> in advance.<br>
                            Earliest date: <strong>{{ now()->addDays(30)->format('d M Y') }}</strong>
                            @if($tenant->vacate_notice_sent)
                                <br>Corrections remaining: <strong style="color: #ff6b35;">{{ $correctionsLeft }}/3</strong>
                            @endif
                        </p>
                        <form action="{{ route('tenants.submitVacate') }}" method="POST" id="vacate-notice-form">
                            @csrf
                            <label style="font-size: 13px; font-weight: 600;">Select Vacate Date</label>
                            <input type="date" name="vacate_date" id="vacate-date-input"
                                min="{{ now()->addDays(30)->format('Y-m-d') }}"
                                value="{{ $tenant->vacate_date ? \Carbon\Carbon::parse($tenant->vacate_date)->format('Y-m-d') : '' }}"
                                required style="margin-bottom: 10px;">
                            <button type="button" class="btn-danger" style="width: 100%;" onclick="confirmVacate()">
                                {{ $tenant->vacate_notice_sent ? 'Confirm Update' : 'Confirm Vacate Notice' }}
                            </button>
                        </form>
                    </div>
                @endif
            </div>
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
            <a href="{{ route('notifications.index') }}" style="color: #ff6b35; font-size: 13px; display: block; margin-top: 10px;">View all notifications</a>
        </div>
    </div>

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; flex-wrap: wrap; gap: 10px;">
            <h3>My Recent Payments</h3>
            <div style="display: flex; align-items: center; gap: 10px;">
                @if($paidThisMonth)
                    <span class="badge-paid" style="padding: 6px 14px;">✓ Paid {{ now()->format('M Y') }}</span>
                @else
                    <span class="badge-rejected" style="padding: 6px 14px;">✗ Unpaid {{ now()->format('M Y') }}</span>
                @endif
                <a href="{{ route('payments.create') }}" class="btn-primary">Pay Rent</a>
            </div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Month</th>
                    <th>Amount</th>
                    <th>Transaction Code</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                <tr>
                    <td>{{ $payment->rent_month }}</td>
                    <td>Ksh {{ number_format($payment->amount, 2) }}</td>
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
                @empty
                <tr>
                    <td colspan="5" style="text-align:center; color:#aaa;">No payments yet</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @else
        <div class="card">
            <p style="color: #aaa; text-align: center;">Your account is being set up. Please contact the caretaker.</p>
        </div>
    @endif

    <script>
        function toggleVacateForm() {
            const form = document.getElementById('vacate-form');
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }

        function confirmVacate() {
            const date = document.getElementById('vacate-date-input').value;
            if (!date) {
                alert('Please select a vacate date.');
                return;
            }
            const formatted = new Date(date).toLocaleDateString('en-GB', {
                day: '2-digit', month: 'short', year: 'numeric'
            });
            if (confirm('Are you sure you want to submit a vacate notice for ' + formatted + '?\n\nThis will notify the owner and caretaker.')) {
                document.getElementById('vacate-notice-form').submit();
            }
        }
    </script>
</x-app-layout>