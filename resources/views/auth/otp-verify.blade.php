<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Login - Rental System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: "Segoe UI", sans-serif; background: #f5f5f5; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card { background: white; border-radius: 16px; padding: 40px; width: 100%; max-width: 420px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); border-top: 4px solid #ff6b35; text-align: center; }
        .logo { font-size: 26px; font-weight: 800; color: #ff6b35; margin-bottom: 8px; }
        .icon { font-size: 60px; margin: 15px 0; }
        .subtitle { color: #888; font-size: 14px; margin-bottom: 25px; line-height: 1.6; }
        .email-badge { background: #fff5f0; border: 1px solid #ffccbc; border-radius: 8px; padding: 10px; margin-bottom: 20px; color: #ff6b35; font-weight: 700; font-size: 14px; }
        label { color: #555; font-size: 14px; display: block; margin-bottom: 6px; font-weight: 500; text-align: left; }
        input { background: #f9f9f9; border: 2px solid #ddd; color: #333; border-radius: 8px; padding: 15px; width: 100%; font-size: 28px; margin-bottom: 20px; text-align: center; letter-spacing: 10px; font-weight: 700; }
        input:focus { outline: none; border-color: #ff6b35; }
        .btn { background: #ff6b35; color: white; padding: 12px; border-radius: 50px; width: 100%; font-size: 15px; font-weight: 600; border: none; cursor: pointer; }
        .btn:hover { background: #e55a25; }
        .alert-error { background: #fce4ec; border: 1px solid #ef9a9a; color: #c62828; padding: 12px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; text-align: left; }
        .alert-success { background: #e8f5e9; border: 1px solid #a5d6a7; color: #2e7d32; padding: 12px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
        .resend-link { margin-top: 20px; font-size: 13px; color: #888; }
        .resend-link a { color: #ff6b35; text-decoration: none; font-weight: 600; }
        .timer { font-size: 13px; color: #888; margin-top: 10px; }
        .back-link { margin-top: 15px; font-size: 13px; }
        .back-link a { color: #888; text-decoration: none; }
        .back-link a:hover { color: #ff6b35; }
    </style>
</head>
<body>
    <div class="card">
        <div class="logo">&#127968; Rental System</div>
        <div class="icon">&#128231;</div>

        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="email-badge">
            &#128231; Code sent to {{ Auth::user()->email }}
        </div>

        <p class="subtitle">
            We sent a <strong>6-digit verification code</strong> to your email.<br>
            Enter it below to complete your login.<br>
            <small style="color:#e65100;">Code expires in 10 minutes.</small>
        </p>

        <form method="POST" action="{{ route('otp.verify') }}">
            @csrf
            <label>Verification Code</label>
            <input type="text" name="otp" placeholder="000000" maxlength="6" autofocus autocomplete="one-time-code" inputmode="numeric">
            <button type="submit" class="btn">&#9989; Verify & Login</button>
        </form>

        <div class="resend-link">
            Didn't receive the code?
            <a href="{{ route('otp.resend') }}">&#128260; Resend Code</a>
        </div>

        <div class="back-link">
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" style="background:none; border:none; color:#888; cursor:pointer; font-size:13px;">&#8592; Back to Login</button>
            </form>
        </div>
    </div>
</body>
</html>