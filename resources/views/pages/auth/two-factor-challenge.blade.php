<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Two-Factor Authentication - Rental System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: "Segoe UI", sans-serif; background: #f5f5f5; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card { background: white; border-radius: 16px; padding: 40px; width: 100%; max-width: 420px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); border-top: 4px solid #ff6b35; }
        .logo { font-size: 28px; font-weight: 800; color: #ff6b35; text-align: center; margin-bottom: 8px; }
        .icon { font-size: 50px; text-align: center; margin: 15px 0; }
        .subtitle { text-align: center; color: #888; font-size: 14px; margin-bottom: 25px; }
        label { color: #555; font-size: 14px; display: block; margin-bottom: 6px; font-weight: 500; }
        input { background: #f9f9f9; border: 1px solid #ddd; color: #333; border-radius: 8px; padding: 12px; width: 100%; font-size: 14px; margin-bottom: 20px; text-align: center; letter-spacing: 8px; font-size: 20px; font-weight: 700; }
        input:focus { outline: none; border-color: #ff6b35; }
        .btn { background: #ff6b35; color: white; padding: 12px; border-radius: 50px; width: 100%; font-size: 15px; font-weight: 600; border: none; cursor: pointer; }
        .btn:hover { background: #e55a25; }
        .btn-outline { background: white; color: #ff6b35; padding: 10px; border-radius: 50px; width: 100%; font-size: 14px; font-weight: 600; border: 2px solid #ff6b35; cursor: pointer; margin-top: 10px; }
        .btn-outline:hover { background: #fff5f0; }
        .alert-error { background: #fce4ec; border: 1px solid #ef9a9a; color: #c62828; padding: 12px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
        .back-link { text-align: center; margin-top: 20px; font-size: 14px; color: #888; }
        .back-link a { color: #ff6b35; text-decoration: none; font-weight: 600; }
        .info-box { background: #fff5f0; border: 1px solid #ffccbc; border-radius: 8px; padding: 15px; margin-bottom: 20px; font-size: 13px; color: #555; line-height: 1.8; }
        .recovery-section { display: none; }
        .recovery-section.active { display: block; }
        .code-section.hidden { display: none; }
    </style>
</head>
<body>
    <div class="card">
        <div class="logo">&#127968; Rental System</div>

        {{-- Code Section --}}
        <div id="code-section">
            <div class="icon">&#128241;</div>
            <div class="subtitle">Open your Google Authenticator app and enter the 6-digit code</div>

            @if($errors->has('code'))
                <div class="alert-error">&#10060; Invalid authentication code. Please try again.</div>
            @endif

            <div class="info-box">
                <strong>&#128274; Two-Factor Authentication</strong><br>
                Your account is protected with 2FA. Open <strong>Google Authenticator</strong> on your phone and enter the current 6-digit code.
            </div>

            <form method="POST" action="{{ route('two-factor.login.store') }}">
                @csrf
                <label>Authentication Code</label>
                <input type="text" name="code" placeholder="000000" maxlength="6" autofocus autocomplete="one-time-code">
                <button type="submit" class="btn">&#9989; Verify & Login</button>
            </form>

            <button class="btn-outline" onclick="showRecovery()">&#128273; Use Recovery Code Instead</button>
        </div>

        {{-- Recovery Section --}}
        <div id="recovery-section" class="recovery-section">
            <div class="icon">&#128273;</div>
            <div class="subtitle">Enter one of your emergency recovery codes</div>

            @if($errors->has('recovery_code'))
                <div class="alert-error">&#10060; Invalid recovery code. Please try again.</div>
            @endif

            <div class="info-box">
                <strong>&#9888; Recovery Code</strong><br>
                Use a recovery code if you lost access to your Google Authenticator app. Each recovery code can only be used once.
            </div>

            <form method="POST" action="{{ route('two-factor.login.store') }}">
                @csrf
                <label>Recovery Code</label>
                <input type="text" name="recovery_code" placeholder="Enter recovery code" style="letter-spacing:2px; font-size:14px;" autocomplete="one-time-code">
                <button type="submit" class="btn">&#9989; Verify & Login</button>
            </form>

            <button class="btn-outline" onclick="showCode()">&#128241; Use Authenticator Code Instead</button>
        </div>

        <div class="back-link">
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" style="background:none; border:none; color:#ff6b35; cursor:pointer; font-size:13px; font-weight:600;">&#8592; Back to Login</button>
            </form>
        </div>
    </div>

    <script>
        function showRecovery() {
            document.getElementById('code-section').style.display = 'none';
            document.getElementById('recovery-section').style.display = 'block';
        }
        function showCode() {
            document.getElementById('recovery-section').style.display = 'none';
            document.getElementById('code-section').style.display = 'block';
        }

        // Show recovery section if recovery code error
        @if($errors->has('recovery_code'))
            showRecovery();
        @endif
    </script>
</body>
</html>