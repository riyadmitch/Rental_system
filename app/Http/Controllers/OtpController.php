<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class OtpController extends Controller
{
    public function showVerifyForm()
    {
        // Only for super admin and owners
        $user = Auth::user();
        if (!$user->isSuperAdmin() && !$user->isOwner()) {
            return redirect()->route('dashboard');
        }

        // Check if OTP already verified in session
        if (session('otp_verified')) {
            return redirect()->route('dashboard');
        }

        return view('auth.otp-verify');
    }

    public function sendOtp()
    {
        $user = Auth::user();

        // Generate 6-digit OTP
        $otp = rand(100000, 999999);

        // Save OTP to database - expires in 10 minutes
        $user->update([
            'otp_code' => $otp,
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        // Send OTP email
        try {
            Mail::raw(
                "Hello {$user->name},\n\n" .
                "Your Rental System login verification code is:\n\n" .
                "=============================\n" .
                "      {$otp}\n" .
                "=============================\n\n" .
                "This code expires in 10 minutes.\n\n" .
                "If you did not request this code, please ignore this email and secure your account immediately.\n\n" .
                "Rental System",
                function($m) use ($user, $otp) {
                    $m->to($user->email)->subject('🔐 Your Login Verification Code - ' . $otp . ' - Rental System');
                }
            );
        } catch (\Exception $e) {
            Log::error('Failed to send OTP email: ' . $e->getMessage());
        }

        return redirect()->route('otp.verify');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric|digits:6',
        ]);

        $user = Auth::user();

        // Check if OTP matches and not expired
        if ($user->otp_code != $request->otp) {
            return back()->withErrors(['otp' => '❌ Invalid code. Please try again.']);
        }

        if ($user->otp_expires_at->isPast()) {
            return back()->withErrors(['otp' => '⏰ Code has expired. Please request a new one.']);
        }

        // Clear OTP and mark as verified in session
        $user->update([
            'otp_code' => null,
            'otp_expires_at' => null,
        ]);

        session(['otp_verified' => true]);

        return redirect()->route('dashboard')->with('success', '✅ Login verified successfully!');
    }

    public function resend()
    {
        return $this->sendOtp();
    }
}