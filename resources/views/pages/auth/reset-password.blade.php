<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Rental System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: "Segoe UI", sans-serif; background: #f5f5f5; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card { background: white; border-radius: 16px; padding: 40px; width: 100%; max-width: 420px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); border-top: 4px solid #ff6b35; }
        .logo { font-size: 28px; font-weight: 800; color: #ff6b35; text-align: center; margin-bottom: 8px; }
        .subtitle { text-align: center; color: #888; font-size: 14px; margin-bottom: 30px; }
        label { color: #555; font-size: 14px; display: block; margin-bottom: 6px; font-weight: 500; }
        input { background: #f9f9f9; border: 1px solid #ddd; color: #333; border-radius: 8px; padding: 12px; width: 100%; font-size: 14px; margin-bottom: 20px; }
        input:focus { outline: none; border-color: #ff6b35; }
        .btn { background: #ff6b35; color: white; padding: 12px; border-radius: 50px; width: 100%; font-size: 15px; font-weight: 600; border: none; cursor: pointer; }
        .btn:hover { background: #e55a25; }
        .alert-error { background: #fce4ec; border: 1px solid #ef9a9a; color: #c62828; padding: 12px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
        .alert-success { background: #e8f5e9; border: 1px solid #a5d6a7; color: #2e7d32; padding: 12px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
        .back-link { text-align: center; margin-top: 20px; font-size: 14px; color: #888; }
        .back-link a { color: #ff6b35; text-decoration: none; font-weight: 600; }
        .password-wrapper { position: relative; margin-bottom: 20px; }
        .password-wrapper input { margin-bottom: 0; padding-right: 45px; }
        .toggle-password { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #888; font-size: 18px; }
        .toggle-password:hover { color: #ff6b35; }
    </style>
</head>
<body>
    <div class="card">
        <div class="logo">&#127968; Rental System</div>
        <div class="subtitle">Enter your new password below</div>

        @if(session('status'))
            <div class="alert-success">&#10003; {{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ request()->route('token') }}">

            <label>Email Address</label>
            <input type="email" name="email" value="{{ request('email') }}" required autocomplete="email">

            <label>New Password</label>
            <div class="password-wrapper">
                <input type="password" name="password" id="password" placeholder="Min 8 characters" required>
                <span class="toggle-password" onclick="togglePassword('password', this)">&#128065;</span>
            </div>

            <label>Confirm New Password</label>
            <div class="password-wrapper">
                <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Repeat new password" required>
                <span class="toggle-password" onclick="togglePassword('password_confirmation', this)">&#128065;</span>
            </div>

            <button type="submit" class="btn">&#128274; Reset Password</button>
        </form>

        <div class="back-link">
            <a href="{{ route('login') }}">&#8592; Back to Login</a>
        </div>
    </div>

    <script>
        function togglePassword(inputId, icon) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = '&#128064;';
            } else {
                input.type = 'password';
                icon.innerHTML = '&#128065;';
            }
        }
    </script>
</body>
</html>