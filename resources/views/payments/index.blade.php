<x-app-layout>
    <div class="page-title">&#128179; Payments</div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if(!auth()->user()->isTenant() && count($tally) > 0)
    <div class="grid-3" style="margin-bottom:20px;">
        @foreach($tally as $propertyTally)
        <div class="summary-card">
            <h3>{{ $propertyTally['name'] }}</h3>
            <div class="amount" style="color:#2e7d32;">Ksh {{ number_format($propertyTally['total']) }}</div>
            <p style="font-size:13px; color:#888; margin-top:5px;">{{ $propertyTally['count'] }} payments this month</p>
        </div>
        @endforeach
    </div>
    @endif

    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:10px;">
            <h3>All Payments</h3>
            <div style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">

                @if(!auth()->user()->isTenant())
                <form method="GET" action="{{ route('payments.index') }}" style="display:flex; gap:10px; align-items:center;">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Search tenant, house, code..." style="width:250px; padding:8px 12px !important;">
                    <select name="property_id" style="width:180px; padding:8px !important;">
                        <option value="">All Properties</option>
                        @foreach($properties as $property)
                            <option value="{{ $property->id }}" {{ $filterProperty == $property->id ? 'selected' : '' }}>
                                {{ $property->name }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn-primary" style="padding:8px 20px;">Search</button>
                    @if($search || $filterProperty)
                        <a href="{{ route('payments.index') }}" class="btn-secondary" style="padding:8px 20px;">Clear</a>
                    @endif
                </form>
                @endif

                @if(auth()->user()->isTenant())
                    <a href="{{ route('payments.create') }}" class="btn-primary">&#128179; Pay Rent</a>
                @endif
            </div>
        </div>

        {{-- Notice for owner/caretaker --}}
        @if(!auth()->user()->isTenant())
        <div style="background:#e8f5e9; border:1px solid #a5d6a7; border-radius:8px; padding:12px; margin-bottom:20px; display:flex; align-items:center; gap:10px;">
            <span style="font-size:20px;">&#9989;</span>
            <p style="color:#2e7d32; font-size:14px;">M-Pesa payments are automatically verified by Safaricom. For <strong>Cash payments</strong> click "Confirm Cash" to verify and send receipt to tenant.</p>
        </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>Tenant</th>
                    <th>Property</th>
                    <th>House</th>
                    <th>Amount</th>
                    <th>Type</th>
                    <th>Method</th>
                    <th>Code / Receipt</th>
                    <th>Rent Month</th>
                    <th>Date</th>
                    <th>Status</th>
                    @if(!auth()->user()->isTenant())
                        <th>Action</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                <tr>
                    <td>{{ $payment->tenant->user->name }}</td>
                    <td>{{ $payment->house->property->name ?? 'N/A' }}</td>
                    <td>{{ $payment->house->house_number }}</td>
                    <td>Ksh {{ number_format($payment->amount, 2) }}</td>
                    <td>
                        @if($payment->payment_type === 'both')
                            <span style="background:#e3f2fd; color:#1565c0; padding:2px 8px; border-radius:50px; font-size:12px;">Rent+Deposit</span>
                        @elseif($payment->payment_type === 'deposit')
                            <span style="background:#f3e5f5; color:#6a1b9a; padding:2px 8px; border-radius:50px; font-size:12px;">Deposit</span>
                        @else
                            <span style="background:#fff3e0; color:#e65100; padding:2px 8px; border-radius:50px; font-size:12px;">Rent</span>
                        @endif
                    </td>
                    <td>
                        @if($payment->payment_method === 'cash')
                            <span style="background:#e8f5e9; color:#2e7d32; padding:2px 8px; border-radius:50px; font-size:12px;">&#128181; Cash</span>
                        @else
                            <span style="background:#fff8e1; color:#f57f17; padding:2px 8px; border-radius:50px; font-size:12px;">&#128242; M-Pesa</span>
                        @endif
                    </td>
                    <td style="font-size:12px;">
                        @if($payment->receipt_number)
                            <span style="color:#2e7d32;">{{ $payment->receipt_number }}</span>
                        @elseif($payment->cash_request_id)
                            <span style="color:#ff6b35;">{{ $payment->cash_request_id }}</span>
                        @else
                            {{ $payment->transaction_code }}
                        @endif
                    </td>
                    <td>{{ \Carbon\Carbon::parse($payment->rent_month)->format('M Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}</td>
                    <td>
                        @if($payment->status == 'verified')
                            <span class="badge-paid">&#9989; Verified</span>
                        @elseif($payment->status == 'pending')
                            <span class="badge-pending">&#9203; Pending</span>
                        @else
                            <span class="badge-rejected">&#10060; Failed</span>
                        @endif
                    </td>
                    @if(!auth()->user()->isTenant())
                    <td>
                        @if($payment->status === 'pending' && $payment->payment_method === 'cash')
                            <button onclick="showCashConfirm({{ $payment->id }}, '{{ $payment->tenant->user->name }}', '{{ number_format($payment->amount) }}', '{{ $payment->cash_request_id }}')" class="btn-success" style="font-size:12px; padding:5px 10px;">
                                &#128181; Confirm Cash
                            </button>
                        @else
                            <span style="color:#aaa; font-size:12px;">—</span>
                        @endif
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="11" style="text-align:center; color:#888; padding:40px;">No payments found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Cash Confirm Modal --}}
    @if(!auth()->user()->isTenant())
    <div id="cashModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1000; align-items:center; justify-content:center;">
        <div style="background:white; border-radius:16px; padding:30px; width:100%; max-width:450px; margin:20px;">
            <h3 style="color:#ff6b35; margin-bottom:20px;">&#128181; Confirm Cash Payment</h3>

            <div id="modal-info" style="background:#f5f5f5; border-radius:8px; padding:15px; margin-bottom:20px;">
                <p style="font-size:14px; color:#555;">Tenant: <strong id="modal-tenant"></strong></p>
                <p style="font-size:14px; color:#555; margin-top:5px;">Amount: <strong id="modal-amount" style="color:#ff6b35;"></strong></p>
                <p style="font-size:14px; color:#555; margin-top:5px;">Request ID: <strong id="modal-request-id"></strong></p>
            </div>

            <form id="cashConfirmForm" method="POST">
                @csrf
                <div class="mb-4">
                    <label>Received By (Your Name)</label>
                    <input type="text" name="collected_by" value="{{ auth()->user()->name }}" placeholder="Enter your name">
                    <small style="color:#888; font-size:12px;">This will appear on the tenant's receipt</small>
                </div>
                <div class="mb-4">
                    <label>Note (Optional)</label>
                    <input type="text" name="payment_note" placeholder="e.g. Paid in full, partial payment, etc.">
                </div>
                <div style="display:flex; gap:10px;">
                    <button type="submit" class="btn-primary" style="flex:1;">&#9989; Confirm & Send Receipt</button>
                    <button type="button" onclick="hideCashModal()" class="btn-secondary" style="flex:1;">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showCashConfirm(paymentId, tenantName, amount, requestId) {
            document.getElementById('modal-tenant').textContent = tenantName;
            document.getElementById('modal-amount').textContent = 'Ksh ' + amount;
            document.getElementById('modal-request-id').textContent = requestId;
            document.getElementById('cashConfirmForm').action = '/payments/cash-confirm/' + paymentId;
            document.getElementById('cashModal').style.display = 'flex';
        }

        function hideCashModal() {
            document.getElementById('cashModal').style.display = 'none';
        }
    </script>
    @endif

</x-app-layout>