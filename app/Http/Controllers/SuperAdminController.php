<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Notification;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class SuperAdminController extends Controller
{
    public function index()
    {
        $owners = User::where('role', 'owner')->withCount('properties')->get();

        $pendingSubscriptions = User::where('role', 'owner')
            ->where('subscription_status', 'trial')
            ->whereNotNull('subscription_transaction_code')
            ->get();

        $totalOwners = $owners->count();
        $activeOwners = $owners->where('subscription_status', 'active')->count();
        $suspendedOwners = $owners->where('subscription_status', 'suspended')->count();
        $expiredOwners = $owners->where('subscription_status', 'expired')->count();

        return view('super_admin.dashboard', compact(
            'owners',
            'pendingSubscriptions',
            'totalOwners',
            'activeOwners',
            'suspendedOwners',
            'expiredOwners'
        ));
    }

    public function registerOwner(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'phone_number' => 'required',
            'national_id' => 'required',
        ]);

        $password = 'owner' . rand(1000, 9999);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'national_id' => $request->national_id,
            'password' => Hash::make($password),
            'role' => 'owner',
            'subscription_status' => 'trial',
            'is_active' => true,
        ]);

        try {
            Mail::raw(
                "Hello {$user->name},\n\nWelcome to Rental System! Your account has been created.\n\nYour Login Credentials:\nEmail: {$user->email}\nPassword: {$password}\n\nLogin at: " . config('app.url') . "/login\n\nNOTE: After logging in you will be directed to choose a subscription plan to access the system.\n\nSubscription Plans:\n- Monthly: Ksh 20,000/month\n- Yearly: Ksh 110,000/year (Save Ksh 130,000!)\n\nPlease change your password after first login.\n\nRental System",
                function($m) use ($user) {
                    $m->to($user->email)->subject('Welcome to Rental System - Your Login Credentials');
                }
            );
            $emailStatus = 'Credentials sent to ' . $user->email;
        } catch (\Exception $e) {
            $emailStatus = 'Owner registered but email failed. Password: ' . $password;
        }

        Notification::create([
            'user_id' => $user->id,
            'title' => 'Welcome to Rental System!',
            'message' => 'Your account has been created. Please subscribe to access the system.',
            'type' => 'general',
        ]);

        AuditLog::log('Owner Registered', 'Registered new owner: ' . $request->name . ' (' . $request->email . ')');

        return redirect()->back()->with('success', 'Owner registered successfully! ' . $emailStatus);
    }

    public function verifySubscription(User $user)
    {
        $plan = $user->subscription_plan ?? 'monthly';
        $expires = $plan === 'yearly' ? Carbon::now()->addYear() : Carbon::now()->addMonth();

        $user->update([
            'subscription_status' => 'active',
            'is_active' => true,
            'subscription_expires_at' => $expires,
            'subscription_transaction_code' => null,
        ]);

        Notification::create([
            'user_id' => $user->id,
            'title' => '✅ Subscription Activated!',
            'message' => 'Your ' . $plan . ' subscription has been activated! Valid until ' . $expires->format('d M Y') . '. Welcome to Rental System!',
            'type' => 'subscription',
        ]);

        try {
            Mail::raw(
                "Hello {$user->name},\n\nGreat news! Your subscription has been activated.\n\nPlan: " . ucfirst($plan) . "\nValid Until: " . $expires->format('d M Y') . "\n\nYou now have full access to the Rental System. Start managing your properties!\n\nLogin at: " . config('app.url') . "/login\n\nRental System",
                function($m) use ($user) {
                    $m->to($user->email)->subject('✅ Subscription Activated - Welcome to Rental System!');
                }
            );
        } catch (\Exception $e) {
            // silent fail
        }

        AuditLog::log('Subscription Verified', 'Verified ' . $plan . ' subscription for owner: ' . $user->name . ' (' . $user->email . ')');

        return redirect()->back()->with('success', 'Subscription verified for ' . $user->name . '! Email sent.');
    }

    public function rejectSubscription(User $user)
    {
        $user->update([
            'subscription_transaction_code' => null,
        ]);

        Notification::create([
            'user_id' => $user->id,
            'title' => '❌ Payment Rejected',
            'message' => 'Your subscription payment was rejected. Please resubmit with a valid M-Pesa transaction code.',
            'type' => 'subscription',
        ]);

        try {
            Mail::raw(
                "Hello {$user->name},\n\nYour subscription payment was rejected.\n\nReason: Invalid or unverified transaction code.\n\nPlease login and resubmit with the correct M-Pesa transaction code.\n\nLogin at: " . config('app.url') . "/login\n\nRental System",
                function($m) use ($user) {
                    $m->to($user->email)->subject('❌ Subscription Payment Rejected - Rental System');
                }
            );
        } catch (\Exception $e) {
            // silent fail
        }

        AuditLog::log('Subscription Rejected', 'Rejected subscription payment for owner: ' . $user->name . ' (' . $user->email . ')');

        return redirect()->back()->with('success', 'Subscription payment rejected for ' . $user->name . '.');
    }

    public function activateOwner(User $user)
    {
        $plan = $user->subscription_plan ?? 'monthly';
        $expires = $plan === 'yearly' ? Carbon::now()->addYear() : Carbon::now()->addMonth();

        $user->update([
            'subscription_status' => 'active',
            'is_active' => true,
            'subscription_expires_at' => $expires,
            'subscription_transaction_code' => null,
        ]);

        Notification::create([
            'user_id' => $user->id,
            'title' => 'Subscription Activated',
            'message' => 'Your subscription has been activated. Valid until ' . $expires->format('d M Y'),
            'type' => 'subscription',
        ]);

        AuditLog::log('Owner Activated', 'Activated owner account: ' . $user->name . ' (' . $user->email . ')');

        return redirect()->back()->with('success', $user->name . ' has been activated!');
    }

    public function suspendOwner(User $user)
    {
        $user->update([
            'subscription_status' => 'suspended',
            'is_active' => false,
        ]);

        Notification::create([
            'user_id' => $user->id,
            'title' => 'Account Suspended',
            'message' => 'Your subscription has been suspended. Please contact admin to reactivate.',
            'type' => 'subscription',
        ]);

        try {
            Mail::raw(
                "Hello {$user->name},\n\nYour Rental System account has been suspended.\n\nPlease contact the admin to reactivate your subscription.\n\nRental System",
                function($m) use ($user) {
                    $m->to($user->email)->subject('Account Suspended - Rental System');
                }
            );
        } catch (\Exception $e) {
            // silent fail
        }

        AuditLog::log('Owner Suspended', 'Suspended owner account: ' . $user->name . ' (' . $user->email . ')');

        return redirect()->back()->with('success', $user->name . ' has been suspended!');
    }

    public function deleteOwner(User $user)
    {
        $name = $user->name;
        $email = $user->email;
        $user->delete();

        AuditLog::log('Owner Deleted', 'Deleted owner account: ' . $name . ' (' . $email . ')');

        return redirect()->back()->with('success', 'Owner deleted successfully!');
    }
}