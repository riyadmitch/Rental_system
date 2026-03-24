<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta http-equiv='Content-Type' content='text/html; charset=utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Rental System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f5f5; min-height: 100vh; color: #333; }
        .navbar { background: white; border-bottom: 3px solid #ff6b35; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .logo { font-size: 22px; font-weight: 800; color: #ff6b35; text-decoration: none; }
        .btn-login { background: white; color: #ff6b35; padding: 10px 24px; border-radius: 50px; text-decoration: none; font-size: 14px; font-weight: 600; border: 2px solid #ff6b35; }
        .hero { display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 80px 40px; }
        .hero .icon { font-size: 80px; margin-bottom: 20px; }
        .hero h1 { font-size: 52px; font-weight: 800; color: #ff6b35; margin-bottom: 15px; }
        .hero p { font-size: 18px; color: #777; margin-bottom: 40px; }
        .btn-primary { background: #ff6b35; color: white; padding: 14px 36px; border-radius: 50px; text-decoration: none; font-size: 16px; font-weight: 600; }
        .features { display: flex; gap: 20px; justify-content: center; margin-top: 60px; flex-wrap: wrap; }
        .feature-card { background: white; border-radius: 12px; padding: 30px 20px; width: 200px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.08); border-top: 4px solid #ff6b35; }
        .feature-card .icon-box { font-size: 40px; margin-bottom: 15px; }
        .feature-card h3 { font-size: 15px; color: #333; font-weight: 600; }
        .feature-card p { font-size: 13px; color: #888; margin-top: 5px; }
        .footer { text-align: center; padding: 30px; color: #aaa; font-size: 13px; margin-top: 60px; border-top: 1px solid #eee; }
    </style>
</head>
<body>
    <nav class='navbar'>
        <a href='/' class='logo'>&#127968; Rental System</a>
        <a href='/login' class='btn-login'>Login</a>
    </nav>
    <div class='hero'>
        <div class='icon'>&#127968;</div>
        <h1>Rental System</h1>
        <p>Manage your properties. Track payments. Stay notified.</p>
        <a href='/login' class='btn-primary'>Get Started &rarr;</a>
        <div class='features'>
            <div class='feature-card'><div class='icon-box'>&#127978;</div><h3>Manage Properties</h3><p>Add and manage multiple properties</p></div>
            <div class='feature-card'><div class='icon-box'>&#128179;</div><h3>Track Payments</h3><p>Verify M-Pesa payments instantly</p></div>
            <div class='feature-card'><div class='icon-box'>&#128276;</div><h3>Notifications</h3><p>Stay notified of all activities</p></div>
            <div class='feature-card'><div class='icon-box'>&#128101;</div><h3>Manage Tenants</h3><p>Register and manage tenants easily</p></div>
            <div class='feature-card'><div class='icon-box'>&#128274;</div><h3>Secure</h3><p>Your data is safe and private</p></div>
        </div>
    </div>
    <footer class='footer'>&copy; 2026 Rental System. All rights reserved.</footer>
</body>
</html>
