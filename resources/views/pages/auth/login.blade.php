<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Rental System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f5f5; min-height: 100vh; display: flex; flex-direction: column; }
        .navbar { background: white; border-bottom: 3px solid #ff6b35; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .logo { font-size: 22px; font-weight: 800; color: #ff6b35; text-decoration: none; }
        .login-container { flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px; }
        .login-box { background: white; border-radius: 16px; padding: 40px; width: 100%; max-width: 420px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); border-top: 4px solid #ff6b35; }
        .login-box h1 { font-size: 24px; font-weight: 800; color: #ff6b35; margin-bottom: 5px; }
        .login-box p { font-size: 14px; color: #888; margin-bottom: 25px; }
        label { display: block; font-size: 14px; color: #555; font-weight: 500; margin-bottom: 6px; }
        input[type="email"], input[type="password"], input[type="text"] { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; color: #333; background: #f9f9f9; margin-bottom: 16px; }
        input:focus { outline: none; border-color: #ff6b35; }
        .btn-primary { width: 100%; background: #ff6b35; color: white; padding: 12px; border-radius: 50px; border: none; font-size: 16px; font-weight: 600; cursor: pointer; }
        .btn-primary:hover { background: #e55a25; }
        .alert-error { background: #fce4ec; border: 1px solid #ef9a9a; color: #c62828; padding: 12px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
        .alert-success { background: #e8f5e9; border: 1px solid #a5d6a7; color: #2e7d32; padding: 12px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
        .remember-row { display: flex; align-items: center; gap: 8px; margin-bottom: 16px; }
        .remember-row label { margin: 0; color: #555; }
        .footer-link { text-align: center; margin-top: 20px; font-size: 13px; color: #888; }
        .footer-link a { color: #ff6b35; text-decoration: none; font-weight: 600; }
        .password-wrapper { position: relative; margin-bottom: 16px; }
        .password-wrapper input { margin-bottom: 0; padding-right: 45px; }
        .toggle-password { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #888; font-size: 18px; user-select: none; }
        .toggle-password:hover { color: #ff6b35; }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="/" class="logo">&#127968; Rental System</a>
    </nav>

    <div class="login-container">
        <div class="login-box">
            <h1>Welcome Back!</h1>
            <p>Login to manage your rental properties</p>

            @if(session('status'))
                <div class="alert-success">{{ session('status') }}</div>
            @endif

            @if($errors->any())
                <div class="alert-error">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div>
                    <label>Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" required autofocus>
                </div>

                <div>
                    <label>Password</label>
                    <div class="password-wrapper">
                        <input type="password" name="password" id="password" placeholder="Enter your password" required>
                        <span class="toggle-password" onclick="togglePassword('password', this)">&#128065;</span>
                    </div>
                </div>

                <div class="remember-row">
                    <input type="checkbox" name="remember" id="remember" style="width:auto; margin:0;">
                    <label for="remember">Remember me</label>
                </div>

                <button type="submit" class="btn-primary">&#128274; Login</button>
            </form>

            <div class="footer-link" style="margin-top:15px;">
                <a href="{{ route('password.request') }}">&#128273; Forgot your password?</a>
            </div>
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