<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureTwoFactorEnabled
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            return $next($request);
        }

        // Only enforce OTP for super admin and owners
        if (!$user->isSuperAdmin() && !$user->isOwner()) {
            return $next($request);
        }

        // Skip OTP routes to avoid redirect loop
        if ($request->routeIs('otp.*') ||
            $request->routeIs('logout') ||
            $request->routeIs('subscription.*') ||
            $request->routeIs('two-factor.*')) {
            return $next($request);
        }

        // Check if OTP verified in session
        if (!session('otp_verified')) {
            return redirect()->route('otp.send');
        }

        return $next($request);
    }
}