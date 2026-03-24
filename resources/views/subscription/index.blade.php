<x-app-layout>
    <div class="page-title">&#128179; Subscribe to Rental System</div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    {{-- Welcome message for new owners --}}
    @if($user->subscription_status === 'trial' && !$user->subscription_transaction_code)
    <div style="background:#fff5f0; border:2px solid #ff6b35; padding:20px; border-radius:12px; margin-bottom:20px;">
        <p style="color:#ff6b35; font-weight:700; font-size:16px;">&#128075; Welcome to Rental System, {{ $user->name }}!</p>
        <p style="color:#555; margin-top:8px;">To access the system and start managing your properties, please choose a subscription plan below and complete your payment.</p>
    </div>
    @endif

    {{-- Expired message --}}
    @if($user->subscription_status === 'expired' && !$user->subscription_transaction_code)
    <div style="background:#fce4ec; border:2px solid #c62828; padding:20px; border-radius:12px; margin-bottom:20px;">
        <p style="color:#c62828; font-weight:700; font-size:16px;">&#9888; Your subscription has expired!</p>
        <p style="color:#555; margin-top:8px;">Please renew your subscription below to continue accessing the system.</p>
    </div>
    @endif

    {{-- Suspended message --}}
    @if($user->subscription_status === 'suspended')
    <div style="background:#fce4ec; border:1px solid #ef9a9a; padding:20px; border-radius:12px; margin-bottom:20px;">
        <p style="color:#c62828; font-weight:700; font-size:16px;">&#10060; Account Suspended</p>
        <p style="color:#555; margin-top:8px;">Your account has been suspended by the admin. Please contact support to reactivate.</p>
    </div>
    @endif

    {{-- Pending verification message --}}
    @if($user->subscription_transaction_code)
    <div style="background:#fff8e1; border:1px solid #ffe082; padding:20px; border-radius:12px; margin-bottom:20px;">
        <p style="color:#f57f17; font-weight:700; font-size:16px;">&#9203; Payment Pending Verification</p>
        <p style="color:#555; margin-top:8px;">Your payment has been submitted successfully. The admin will verify your payment shortly.</p>
        <p style="color:#555; margin-top:5px;">Transaction Code: <strong style="color:#ff6b35;">{{ $user->subscription_transaction_code }}</strong></p>
        <p style="color:#555; margin-top:5px;">Plan: <strong>{{ ucfirst($user->subscription_plan) }}</strong></p>
        <p style="color:#888; margin-top:10px; font-size:13px;">You will receive an email and notification once your account is activated.</p>
    </div>
    @endif

    {{-- Plans --}}
    <div class="grid-2" style="margin-bottom:30px;">
        <div style="background:white; border-radius:12px; padding:30px; box-shadow:0 2px 10px rgba(0,0,0,0.08); border-top:4px solid #ff6b35; text-align:center;">
            <h2 style="color:#ff6b35; font-size:22px;">Monthly Plan</h2>
            <div style="font-size:42px; font-weight:800; color:#333; margin:20px 0;">Ksh 20,000</div>
            <p style="color:#888;">per month</p>
            <ul style="text-align:left; margin:20px 0; color:#555; line-height:2;">
                <li>✅ Full system access</li>
                <li>✅ Unlimited properties</li>
                <li>✅ Unlimited tenants</li>
                <li>✅ Payment management</li>
                <li>✅ Email notifications</li>
            </ul>
        </div>
        <div style="background:white; border-radius:12px; padding:30px; box-shadow:0 2px 10px rgba(0,0,0,0.08); border-top:4px solid #2e7d32; text-align:center; position:relative;">
            <div style="position:absolute; top:-12px; left:50%; transform:translateX(-50%); background:#2e7d32; color:white; padding:4px 20px; border-radius:50px; font-size:13px; font-weight:700;">BEST VALUE</div>
            <h2 style="color:#2e7d32; font-size:22px;">Yearly Plan</h2>
            <div style="font-size:42px; font-weight:800; color:#333; margin:20px 0;">Ksh 110,000</div>
            <p style="color:#888;">per year</p>
            <div style="background:#e8f5e9; padding:8px; border-radius:8px; margin-bottom:10px;">
                <p style="color:#2e7d32; font-weight:700;">&#127381; Save Ksh 130,000 vs monthly!</p>
            </div>
            <ul style="text-align:left; margin:20px 0; color:#555; line-height:2;">
                <li>✅ Full system access</li>
                <li>✅ Unlimited properties</li>
                <li>✅ Unlimited tenants</li>
                <li>✅ Payment management</li>
                <li>✅ Email notifications</li>
                <li>✅ Priority support</li>
            </ul>
        </div>
    </div>

    {{-- Payment Instructions --}}
    <div class="card" style="margin-bottom:20px;">
        <h3 style="color:#ff6b35; margin-bottom:15px;">&#128179; How to Pay</h3>
        <ol style="color:#555; line-height:2.5; padding-left:20px;">
            <li>Open M-Pesa on your phone</li>
            <li>Go to <strong>Lipa na M-Pesa → Pochi la Biashara</strong></li>
            <li>Enter Pochi Number: <strong style="color:#ff6b35; font-size:18px;">0712345678</strong></li>
            <li>Enter amount: <strong>Ksh 20,000</strong> (monthly) or <strong>Ksh 110,000</strong> (yearly)</li>
            <li>Enter your M-Pesa PIN and confirm</li>
            <li>You will receive an SMS with a <strong>transaction code</strong></li>
            <li>Enter the transaction code below and submit</li>
        </ol>
    </div>

    {{-- Submit Payment Form --}}
    @if(!$user->subscription_transaction_code && $user->subscription_status !== 'suspended')
    <div class="card">
        <h3 style="color:#ff6b35; margin-bottom:20px;">&#9989; Submit Payment</h3>

        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('subscription.submit') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label>Select Plan</label>
                <select name="plan">
                    <option value="monthly">Monthly - Ksh 20,000/month</option>
                    <option value="yearly">Yearly - Ksh 110,000/year (Save Ksh 130,000!)</option>
                </select>
            </div>
            <div class="mb-4">
                <label>M-Pesa Transaction Code</label>
                <input type="text" name="transaction_code" placeholder="e.g. RGH7YU123" style="text-transform:uppercase;">
                <small style="color:#888; font-size:12px;">Enter the transaction code from your M-Pesa confirmation SMS</small>
            </div>
            <button type="submit" class="btn-primary">&#128179; Submit Payment for Verification</button>
        </form>
    </div>
    @endif

</x-app-layout>