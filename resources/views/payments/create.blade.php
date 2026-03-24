<x-app-layout>
    <div class="page-title">&#128179; Pay Rent</div>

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

    {{-- Tenant Info Bar --}}
    <div style="background:white; border-radius:12px; padding:20px; margin-bottom:20px; box-shadow:0 2px 10px rgba(0,0,0,0.08); display:flex; gap:20px; flex-wrap:wrap;">
        <div><span style="color:#888; font-size:13px;">House</span><br><strong style="color:#ff6b35;">{{ $tenant->house->house_number }}</strong></div>
        <div><span style="color:#888; font-size:13px;">Property</span><br><strong>{{ $tenant->house->property->name }}</strong></div>
        <div><span style="color:#888; font-size:13px;">Rent Amount</span><br><strong>Ksh {{ number_format($tenant->house->rent_amount) }}</strong></div>
        <div><span style="color:#888; font-size:13px;">Deposit Amount</span><br><strong>Ksh {{ number_format($tenant->house->deposit_amount) }}</strong></div>
        <div><span style="color:#888; font-size:13px;">Current Month</span><br><strong>{{ now()->format('F Y') }}</strong></div>
    </div>

    {{-- Deposit Outstanding Notice --}}
    @if($tenant->deposit_status === 'unpaid')
    <div style="background:#fff8e1; border:2px solid #ffc107; border-radius:12px; padding:15px; margin-bottom:20px;">
        <p style="color:#e65100; font-weight:700; font-size:15px;">⚠️ Outstanding Deposit</p>
        <p style="color:#555; font-size:14px; margin-top:5px;">You have an outstanding deposit of <strong>Ksh {{ number_format($tenant->house->deposit_amount) }}</strong> that must be paid together with your first month rent.</p>
        <p style="color:#555; font-size:14px; margin-top:5px;">Total due today: <strong style="color:#ff6b35;">Ksh {{ number_format($tenant->house->deposit_amount + $tenant->house->rent_amount) }}</strong></p>
    </div>
    @endif

    {{-- Payment Method Tabs --}}
    <div style="display:flex; gap:10px; margin-bottom:20px;">
        <button onclick="showTab('mpesa')" id="tab-mpesa" style="flex:1; padding:12px; border-radius:50px; border:2px solid #ff6b35; background:#ff6b35; color:white; font-weight:700; cursor:pointer;">
            &#128242; M-Pesa STK Push
        </button>
        <button onclick="showTab('cash')" id="tab-cash" style="flex:1; padding:12px; border-radius:50px; border:2px solid #ddd; background:white; color:#555; font-weight:700; cursor:pointer;">
            &#128181; Cash Payment
        </button>
    </div>

    {{-- M-Pesa STK Push Tab --}}
    <div id="tab-mpesa-content">
        <div style="background:#fff8e1; border:2px solid #ffc107; border-radius:12px; padding:15px; margin-bottom:20px; display:flex; align-items:center; gap:12px;">
            <span style="font-size:28px;">&#128242;</span>
            <div>
                <p style="color:#e65100; font-weight:700; font-size:15px;">Safaricom M-Pesa Numbers Only</p>
                <p style="color:#555; font-size:13px; margin-top:4px;">STK Push only works with Safaricom numbers. If you use Airtel or Telkom please use Cash Payment tab and pay physically.</p>
            </div>
        </div>

        <div class="grid-2">
            <div class="card">
                <h3 style="color:#ff6b35; margin-bottom:15px;">&#128242; How STK Push Works</h3>
                <div style="background:#fff5f0; border-radius:8px; padding:20px; margin-bottom:15px;">
                    <ol style="color:#555; font-size:14px; line-height:2.5; padding-left:20px;">
                        <li>Select what you are paying below</li>
                        <li>Enter your <strong>Safaricom number</strong></li>
                        <li>Click <strong>"Send Payment Request"</strong></li>
                        <li>A <strong>prompt will appear on your phone</strong></li>
                        <li>Enter your <strong>M-Pesa PIN</strong> to confirm</li>
                        <li>Payment is <strong>automatically recorded</strong> ✅</li>
                        <li>You will receive an <strong>email receipt</strong></li>
                    </ol>
                </div>
                <div style="background:#e8f5e9; border-radius:8px; padding:15px;">
                    <p style="color:#2e7d32; font-weight:700;">&#9989; 100% Secure & Auto-Verified</p>
                    <p style="color:#555; font-size:13px; margin-top:5px;">Every payment is verified directly by Safaricom!</p>
                </div>
            </div>

            <div class="card">
                <h3 style="color:#ff6b35; margin-bottom:15px;">&#128179; Send Payment Request</h3>
                <form action="{{ route('mpesa.stk') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label>Payment Type</label>
                        <select name="payment_type" onchange="updateAmount(this.value)">
                            <option value="rent">Rent Only - Ksh {{ number_format($tenant->house->rent_amount) }}</option>
                            @if($tenant->deposit_status === 'unpaid')
                            <option value="deposit">Deposit Only - Ksh {{ number_format($tenant->house->deposit_amount) }}</option>
                            <option value="both">Rent + Deposit - Ksh {{ number_format($tenant->house->rent_amount + $tenant->house->deposit_amount) }}</option>
                            @endif
                        </select>
                    </div>
                    <div class="mb-4">
                        <label>Safaricom Phone Number</label>
                        <input type="text" name="phone" value="{{ $tenant->phone_number }}" placeholder="e.g 0712345678">
                        <small style="color:#e65100; font-size:12px;">&#9888; Must be a Safaricom M-Pesa number</small>
                    </div>
                    <div class="mb-4">
                        <label>Amount (Ksh)</label>
                        <input type="number" name="amount" id="mpesa-amount" value="{{ $tenant->house->rent_amount }}">
                    </div>
                    <div class="mb-4">
                        <label>Rent Month</label>
                        <input type="month" name="rent_month" value="{{ date('Y-m') }}">
                    </div>
                    <button type="submit" class="btn-primary">&#128242; Send Payment Request to Phone</button>
                    <a href="{{ route('payments.index') }}" class="btn-secondary" style="margin-top:10px; display:block; text-align:center;">Cancel</a>
                </form>
            </div>
        </div>
    </div>

    {{-- Cash Payment Tab --}}
    <div id="tab-cash-content" style="display:none;">

        {{-- Cash Payment Instructions --}}
        <div style="background:#e8f5e9; border:2px solid #4caf50; border-radius:12px; padding:20px; margin-bottom:20px;">
            <p style="color:#2e7d32; font-weight:700; font-size:16px;">&#128181; How Cash Payment Works</p>
            <ol style="color:#555; font-size:14px; line-height:2.5; padding-left:20px; margin-top:10px;">
                <li>Select what you want to pay below (rent, deposit or both)</li>
                <li>Click <strong>"Generate Payment Request"</strong></li>
                <li>You will get a <strong>Payment Request ID</strong> e.g <span style="color:#ff6b35; font-weight:700;">PAY-2026-03-16-AB12</span></li>
                <li>Go to your <strong>caretaker or owner</strong> with the cash</li>
                <li>Show them your <strong>Payment Request ID</strong></li>
                <li>They will confirm the payment in the system</li>
                <li>You will receive an <strong>email receipt</strong> immediately</li>
            </ol>
            <div style="background:#fff8e1; border-radius:8px; padding:12px; margin-top:15px;">
                <p style="color:#e65100; font-size:13px;">&#9888; <strong>Important:</strong> If you pay cash but do not receive an email receipt within 24 hours, please contact your owner or caretaker immediately. Do NOT pay again until you receive confirmation.</p>
            </div>
        </div>

        @if(session('cash_request_id'))
        <div style="background:white; border:2px solid #ff6b35; border-radius:12px; padding:25px; margin-bottom:20px; text-align:center;">
            <p style="color:#888; font-size:14px; margin-bottom:10px;">Your Payment Request ID</p>
            <p style="font-size:36px; font-weight:800; color:#ff6b35; letter-spacing:3px;">{{ session('cash_request_id') }}</p>
            <p style="color:#555; font-size:13px; margin-top:10px;">Show this ID to your caretaker or owner when paying cash</p>
            <p style="color:#888; font-size:12px; margin-top:5px;">Amount: <strong>Ksh {{ number_format(session('cash_amount')) }}</strong> | Type: <strong>{{ ucfirst(session('cash_type')) }}</strong></p>
        </div>
        @endif

        <div class="card">
            <h3 style="color:#ff6b35; margin-bottom:20px;">&#128181; Generate Cash Payment Request</h3>
            <form action="{{ route('payments.cashRequest') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label>Payment Type</label>
                    <select name="payment_type" onchange="updateCashAmount(this.value)">
                        <option value="rent">Rent Only - Ksh {{ number_format($tenant->house->rent_amount) }}</option>
                        @if($tenant->deposit_status === 'unpaid')
                        <option value="deposit">Deposit Only - Ksh {{ number_format($tenant->house->deposit_amount) }}</option>
                        <option value="both">Rent + Deposit - Ksh {{ number_format($tenant->house->rent_amount + $tenant->house->deposit_amount) }}</option>
                        @endif
                    </select>
                </div>
                <div class="mb-4">
                    <label>Amount (Ksh)</label>
                    <input type="number" name="amount" id="cash-amount" value="{{ $tenant->house->rent_amount }}">
                </div>
                <div class="mb-4">
                    <label>Rent Month</label>
                    <input type="month" name="rent_month" value="{{ date('Y-m') }}">
                </div>
                <button type="submit" class="btn-primary">&#128181; Generate Payment Request ID</button>
                <a href="{{ route('payments.index') }}" class="btn-secondary" style="margin-top:10px; display:block; text-align:center;">Cancel</a>
            </form>
        </div>
    </div>

    @else
        <div class="card">
            <p style="text-align:center; color:#888;">Your account is being set up. Please contact the caretaker.</p>
        </div>
    @endif

    <script>
        function showTab(tab) {
            document.getElementById('tab-mpesa-content').style.display = tab === 'mpesa' ? 'block' : 'none';
            document.getElementById('tab-cash-content').style.display = tab === 'cash' ? 'block' : 'none';
            document.getElementById('tab-mpesa').style.background = tab === 'mpesa' ? '#ff6b35' : 'white';
            document.getElementById('tab-mpesa').style.color = tab === 'mpesa' ? 'white' : '#555';
            document.getElementById('tab-mpesa').style.borderColor = tab === 'mpesa' ? '#ff6b35' : '#ddd';
            document.getElementById('tab-cash').style.background = tab === 'cash' ? '#ff6b35' : 'white';
            document.getElementById('tab-cash').style.color = tab === 'cash' ? 'white' : '#555';
            document.getElementById('tab-cash').style.borderColor = tab === 'cash' ? '#ff6b35' : '#ddd';
        }

        function updateAmount(type) {
            const rent = {{ $tenant->house->rent_amount }};
            const deposit = {{ $tenant->house->deposit_amount }};
            const amount = document.getElementById('mpesa-amount');
            if (type === 'rent') amount.value = rent;
            else if (type === 'deposit') amount.value = deposit;
            else if (type === 'both') amount.value = rent + deposit;
        }

        function updateCashAmount(type) {
            const rent = {{ $tenant->house->rent_amount }};
            const deposit = {{ $tenant->house->deposit_amount }};
            const amount = document.getElementById('cash-amount');
            if (type === 'rent') amount.value = rent;
            else if (type === 'deposit') amount.value = deposit;
            else if (type === 'both') amount.value = rent + deposit;
        }
    </script>

</x-app-layout>