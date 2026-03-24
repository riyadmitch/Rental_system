<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Rental System</title>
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
        .alert-success { background: #e8f5e9; border: 1px solid #a5d6a7; color: #2e7d32; padding: 12px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
        .alert-error { background: #fce4ec; border: 1px solid #ef9a9a; color: #c62828; padding: 12px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
        .back-link { text-align: center; margin-top: 20px; font-size: 14px; color: #888; }
        .back-link a { color: #ff6b35; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <div class="card">
        <div class="logo">&#127968; Rental System</div>
        <div class="subtitle">Enter your email and we'll send you a password reset link</div>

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

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your registered email" required autofocus value="{{ old('email') }}">
            <button type="submit" class="btn">&#128231; Send Reset Link</button>
        </form>

        <div class="back-link">
            <a href="{{ route('login') }}">&#8592; Back to Login</a>
        </div>
    </div>
</body>
</html>