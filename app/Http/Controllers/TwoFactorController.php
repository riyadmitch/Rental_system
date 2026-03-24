<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Actions\DisableTwoFactorAuthentication;
use Laravel\Fortify\Actions\ConfirmTwoFactorAuthentication;

class TwoFactorController extends Controller
{
    public function setup()
    {
        $user = Auth::user();

        // Only for super admin and owners
        if (!$user->isSuperAdmin() && !$user->isOwner()) {
            return redirect()->route('dashboard');
        }

        return view('auth.two-factor-setup', compact('user'));
    }

    public function enable(Request $request, EnableTwoFactorAuthentication $enable)
    {
        $enable(Auth::user());
        return redirect()->route('two-factor.setup')->with('success', '2FA enabled! Please scan the QR code with Google Authenticator and confirm below.');
    }

    public function confirm(Request $request, ConfirmTwoFactorAuthentication $confirm)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        try {
            $confirm(Auth::user(), $request->code);
            return redirect()->route('dashboard')->with('success', '✅ Two-Factor Authentication is now active on your account!');
        } catch (\Exception $e) {
            return back()->withErrors(['code' => 'Invalid code. Please try again.']);
        }
    }

    public function disable(Request $request, DisableTwoFactorAuthentication $disable)
    {
        $request->validate([
            'password' => 'required|current_password',
        ]);

        $disable(Auth::user());
        return redirect()->route('profile.index')->with('success', '2FA has been disabled.');
    }
}