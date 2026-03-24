<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Two-Factor Authentication - Rental System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: "Segoe UI", sans-serif; background: #f5f5f5; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .card { background: white; border-radius: 16px; padding: 40px; width: 100%; max-width: 520px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); border-top: 4px solid #ff6b35; }
        .logo { font-size: 26px; font-weight: 800; color: #ff6b35; text-align: center; margin-bottom: 5px; }
        .subtitle { text-align: center; color: #888; font-size: 14px; margin-bottom: 25px; }
        h2 { color: #333; font-size: 18px; margin-bottom: 15px; }
        .step { background: #fff5f0; border-left: 4px solid #ff6b35; border-radius: 8px; padding: 15px; margin-bottom: 15px; }
        .step-number { background: #ff6b35; color: white; border-radius: 50%; width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 700; margin-right: 8px; }
        .step p { color: #555; font-size: 14px; line-height: 1.6; }
        .qr-container { text-align: center; margin: 20px 0; padding: 20px; background: #f9f9f9; border-radius: 12px; border: 2px dashed #ff6b35; }
        .qr-container img { max-width: 200px; }
        label { color: #555; font-size: 14px; display: block; margin-bottom: 6px; font-weight: 500; }
        input { background: #f9f9f9; border: 1px solid #ddd; color: #333; border-radius: 8px; padding: 12px; width: 100%; font-size: 20px; margin-bottom: 15px; text-align: center; letter-spacing: 8px; font-weight: 700; }
        input:focus { outline: none; border-color: #ff6b35; }
        .btn { background: #ff6b35; color: white; padding: 12px; border-radius: 50px; width: 100%; font-size: 15px; font-weight: 600; border: none; cursor: pointer; }
        .btn:hover { background: #e55a25; }
        .btn-enable { background: #2e7d32; color: white; padding: 12px; border-radius: 50px; width: 100%; font-size: 15px; font-weight: 600; border: none; cursor: pointer; margin-bottom: 20px; }
        .btn-enable:hover { background: #1b5e20; }
        .alert-success { background: #e8f5e9; border: 1px solid #a5d6a7; color: #2e7d32; padding: 12px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
        .alert-error { background: #fce4ec; border: 1px solid #ef9a9a; color: #c62828; padding: 12px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
        .warning-box { background: #fff8e1; border: 1px solid #ffe082; border-radius: 8px; padding: 15px; margin-bottom: 20px; }
        .recovery-codes { background: #f5f5f5; border-radius: 8px; padding: 15px; margin: 15px 0; font-family: monospace; font-size: 13px; line-height: 2; }
        .recovery-codes span { display: inline-block; margin: 3px 8px; color: #333; }
        .divider { border: none; border-top: 1px solid #eee; margin: 25px 0; }
    </style>
</head>
<body>
    <div class="card">
        <div class="logo">&#127968; Rental System</div>
        <div class="subtitle">Secure your account with Two-Factor Authentication</div>

        @if(session('success'))
            <div class="alert-success">&#9989; {{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $error)
                    <p>&#10060; {{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if(is_null($user->two_factor_secret))
        {{-- Step 1: Enable 2FA --}}
        <div class="warning-box">
            <p style="color:#e65100; font-weight:700; font-size:15px;">&#128274; 2FA Required</p>
            <p style="color:#555; font-size:13px; margin-top:5px;">Your account requires Two-Factor Authentication for security. Please set it up to continue.</p>
        </div>

        <h2>&#128242; Step 1: Download Google Authenticator</h2>
        <div class="step">
            <p><span class="step-number">1</span> Download <strong>Google Authenticator</strong> from App Store or Play Store</p>
        </div>
        <div class="step">
            <p><span class="step-number">2</span> Click <strong>"Enable 2FA"</strong> below to generate your QR code</p>
        </div>
        <div class="step">
            <p><span class="step-number">3</span> Scan the QR code with Google Authenticator</p>
        </div>
        <div class="step">
            <p><span class="step-number">4</span> Enter the <strong>6-digit code</strong> from the app to confirm</p>
        </div>

        <form method="POST" action="{{ route('two-factor.enable') }}" style="margin-top:20px;">
            @csrf
            <button type="submit" class="btn-enable">&#128241; Enable Two-Factor Authentication</button>
        </form>

        @else
        {{-- Step 2: Scan QR Code --}}
        <h2>&#128247; Step 2: Scan QR Code</h2>
        <p style="color:#555; font-size:14px; margin-bottom:15px;">Open Google Authenticator and scan this QR code:</p>

        <div class="qr-container">
            {!! $user->twoFactorQrCodeSvg() !!}
            <p style="color:#888; font-size:12px; margin-top:10px;">Can't scan? Enter this code manually:</p>
            <p style="font-family:monospace; font-size:14px; color:#ff6b35; font-weight:700; letter-spacing:3px; margin-top:5px;">
                {{ decrypt($user->two_factor_secret) }}
            </p>
        </div>

        @if($user->two_factor_recovery_codes)
        <div class="warning-box" style="margin-top:20px;">
            <p style="color:#e65100; font-weight:700;">&#128274; Save Your Recovery Codes</p>
            <p style="color:#555; font-size:13px; margin-top:5px;">Save these recovery codes in a safe place. You can use them to access your account if you lose your phone.</p>
            <div class="recovery-codes">
                @foreach(json_decode(decrypt($user->two_factor_recovery_codes), true) as $code)
                    <span>{{ $code }}</span><br>
                @endforeach
            </div>
        </div>
        @endif

        <hr class="divider">

        <h2>&#128272; Step 3: Confirm Setup</h2>
        <p style="color:#555; font-size:14px; margin-bottom:15px;">Enter the 6-digit code from Google Authenticator to complete setup:</p>

        <form method="POST" action="{{ route('two-factor.confirm') }}">
            @csrf
            <label>Authentication Code</label>
            <input type="text" name="code" placeholder="000000" maxlength="6" autofocus autocomplete="one-time-code">
            <button type="submit" class="btn">&#9989; Confirm & Activate 2FA</button>
        </form>
        @endif

        <div style="text-align:center; margin-top:20px;">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="background:none; border:none; color:#888; cursor:pointer; font-size:13px;">&#8592; Logout</button>
            </form>
        </div>
    </div>
</body>
</html>