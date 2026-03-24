<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class SubscriptionController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('subscription.index', compact('user'));
    }

    public function submit(Request $request)
    {
        $request->validate([
            'plan' => 'required|in:monthly,yearly',
            'transaction_code' => 'required|string',
        ]);

        $user = Auth::user();
        $amount = $request->plan === 'yearly' ? 'Ksh 110,000' : 'Ksh 20,000';

        $user->update([
            'subscription_plan' => $request->plan,
            'subscription_transaction_code' => strtoupper($request->transaction_code),
        ]);

        // Notify and email super admin
        $admin = User::where('role', 'super_admin')->first();
        if ($admin) {
            Notification::create([
                'user_id' => $admin->id,
                'title' => 'New Subscription Payment!',
                'message' => $user->name . ' submitted a ' . $request->plan . ' plan payment of ' . $amount . '. Transaction code: ' . strtoupper($request->transaction_code) . '. Please verify.',
                'type' => 'subscription',
            ]);

            Mail::raw(
                "Hello Admin,\n\nNew subscription payment received!\n\nOwner: {$user->name}\nEmail: {$user->email}\nPhone: {$user->phone_number}\nPlan: " . ucfirst($request->plan) . "\nAmount: {$amount}\nTransaction Code: " . strtoupper($request->transaction_code) . "\n\nPlease login to verify:\nhttp://localhost:8000/admin/dashboard\n\nRental System",
                function($m) use ($admin, $user) {
                    $m->to($admin->email)->subject('💰 New Subscription Payment - ' . $user->name);
                }
            );
        }

        return redirect()->route('subscription.index')->with('success', 'Payment submitted successfully! The admin will verify your payment shortly. You will be notified once activated.');
    }
}