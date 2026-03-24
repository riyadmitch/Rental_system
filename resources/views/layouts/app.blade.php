<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: "Segoe UI", sans-serif; background: #f5f5f5; min-height: 100vh; color: #333; }
        .navbar { background: white; border-bottom: 3px solid #ff6b35; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .navbar .logo { font-size: 22px; font-weight: 800; color: #ff6b35; text-decoration: none; }
        .navbar .nav-links { display: flex; gap: 20px; align-items: center; }
        .navbar .nav-links a { color: #555; text-decoration: none; font-size: 15px; font-weight: 500; }
        .navbar .nav-links a:hover { color: #ff6b35; }
        .navbar .nav-links form button { background: #ff6b35; color: white; border: none; padding: 8px 20px; border-radius: 50px; cursor: pointer; font-size: 14px; font-weight: 600; }
        .notification-bell { position: relative; color: #555; text-decoration: none; font-size: 20px; }
        .notification-badge { position: absolute; top: -8px; right: -8px; background: #ff6b35; color: white; border-radius: 50%; width: 18px; height: 18px; font-size: 11px; display: flex; align-items: center; justify-content: center; }
        .main-content { padding: 40px; max-width: 1200px; margin: 0 auto; }
        .card { background: white; border-radius: 12px; padding: 24px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); border-left: 4px solid #ff6b35; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .grid-4 { display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .summary-card { background: white; border-radius: 12px; padding: 24px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.08); border-top: 4px solid #ff6b35; }
        .summary-card h3 { color: #888; font-size: 13px; margin-bottom: 8px; text-transform: uppercase; }
        .summary-card .amount { font-size: 32px; font-weight: 800; color: #ff6b35; }
        table { width: 100%; border-collapse: collapse; }
        table th { background: #fff5f0; padding: 12px; text-align: left; color: #ff6b35; font-size: 13px; text-transform: uppercase; border-bottom: 2px solid #ff6b35; }
        table td { padding: 12px; border-bottom: 1px solid #f0f0f0; color: #444; font-size: 14px; }
        table tr:hover { background: #fff5f0; }
        input, select, textarea { background: #f9f9f9 !important; border: 1px solid #ddd !important; color: #333 !important; border-radius: 8px !important; padding: 10px !important; width: 100%; font-size: 14px; }
        input:focus, select:focus, textarea:focus { outline: none !important; border-color: #ff6b35 !important; }
        select option { background: white; color: #333; }
        label { color: #555; font-size: 14px; display: block; margin-bottom: 6px; font-weight: 500; }
        .mb-4 { margin-bottom: 16px; }
        .btn-primary { background: #ff6b35; color: white; padding: 10px 24px; border-radius: 50px; text-decoration: none; font-size: 14px; font-weight: 600; border: none; cursor: pointer; display: inline-block; }
        .btn-primary:hover { background: #e55a25; }
        .btn-secondary { background: white; color: #ff6b35; padding: 10px 24px; border-radius: 50px; text-decoration: none; font-size: 14px; border: 2px solid #ff6b35; display: inline-block; margin-left: 10px; }
        .btn-secondary:hover { background: #ff6b35; color: white; }
        .btn-success { background: #e8f5e9; color: #2e7d32; padding: 6px 16px; border-radius: 50px; border: 1px solid #a5d6a7; cursor: pointer; font-size: 13px; }
        .btn-danger { background: #fce4ec; color: #c62828; padding: 6px 16px; border-radius: 50px; border: 1px solid #ef9a9a; cursor: pointer; font-size: 13px; }
        .btn-warning { background: #fff8e1; color: #f57f17; padding: 6px 16px; border-radius: 50px; text-decoration: none; font-size: 13px; border: 1px solid #ffe082; cursor: pointer; }
        .alert-success { background: #e8f5e9; border: 1px solid #a5d6a7; color: #2e7d32; padding: 12px; border-radius: 8px; margin-bottom: 16px; }
        .alert-error { background: #fce4ec; border: 1px solid #ef9a9a; color: #c62828; padding: 12px; border-radius: 8px; margin-bottom: 16px; }
        .badge-paid { background: #e8f5e9; color: #2e7d32; padding: 4px 12px; border-radius: 50px; font-size: 12px; font-weight: 600; }
        .badge-pending { background: #fff8e1; color: #f57f17; padding: 4px 12px; border-radius: 50px; font-size: 12px; font-weight: 600; }
        .badge-rejected { background: #fce4ec; color: #c62828; padding: 4px 12px; border-radius: 50px; font-size: 12px; font-weight: 600; }
        .page-title { font-size: 24px; font-weight: 700; margin-bottom: 20px; color: #ff6b35; }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="{{ route('dashboard') }}" class="logo">&#127968; Rental System</a>
        <div class="nav-links">
            <a href="{{ route('dashboard') }}">Dashboard</a>

            @if(auth()->user()->isSuperAdmin())
                <a href="{{ route('admin.dashboard') }}">&#9881; Admin Panel</a>
                <a href="{{ route('admin.audit-logs') }}">&#128203; Audit Logs</a>
            @elseif(auth()->user()->isOwner())
                <a href="{{ route('properties.index') }}">Properties</a>
                <a href="{{ route('houses.index') }}">Houses</a>
                <a href="{{ route('tenants.index') }}">Tenants</a>
                <a href="{{ route('payments.index') }}">Payments</a>
                <a href="{{ route('caretakers.index') }}">Caretakers</a>
            @elseif(auth()->user()->isCaretaker())
                <a href="{{ route('tenants.index') }}">Tenants</a>
                <a href="{{ route('payments.index') }}">Payments</a>
            @else
                <a href="{{ route('payments.index') }}">My Payments</a>
                <a href="{{ route('payments.create') }}">Pay Rent</a>
            @endif

            <a href="{{ route('notifications.index') }}" class="notification-bell">
                &#128276;
                @php
                    $unreadCount = \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count();
                @endphp
                @if($unreadCount > 0)
                    <span class="notification-badge">{{ $unreadCount }}</span>
                @endif
            </a>

            <a href="{{ route('profile.index') }}">&#128100; Profile</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </nav>
    <div class="main-content">
        {{ $slot }}
    </div>
</body>
</html>