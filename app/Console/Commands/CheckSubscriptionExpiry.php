<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Notification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class CheckSubscriptionExpiry extends Command
{
    protected $signature = 'subscription:check-expiry';
    protected $description = 'Check subscription expiry and notify owners and super admin';

    public function handle()
    {
        $today = Carbon::today();

        // Check owners expiring in 7 days
        $expiringSoon = User::where('role', 'owner')
            ->where('subscription_status', 'active')
            ->whereDate('subscription_expires_at', $today->copy()->addDays(7))
            ->get();

        foreach ($expiringSoon as $owner) {
            // Notify owner
            Notification::create([
                'user_id' => $owner->id,
                'title' => 'Subscription Expiring Soon!',
                'message' => 'Your subscription expires in 7 days on ' . $owner->subscription_expires_at->format('d M Y') . '. Please renew to avoid interruption.',
                'type' => 'subscription',
            ]);

            // Email owner
            Mail::raw(
                "Hello {$owner->name},\n\nYour Rental System subscription expires in 7 days on " . $owner->subscription_expires_at->format('d M Y') . ".\n\nPlease renew your subscription to avoid losing access.\n\nPlans:\n- Monthly: Ksh 20,000\n- Yearly: Ksh 110,000 (Save Ksh 130,000!)\n\nLogin to renew: http://localhost:8000/subscription\n\nRental System",
                function($m) use ($owner) {
                    $m->to($owner->email)->subject('⚠️ Subscription Expiring in 7 Days - Rental System');
                }
            );

            $this->info('7-day warning sent to: ' . $owner->email);
        }

        // Check owners expiring in 3 days
        $expiringVerySoon = User::where('role', 'owner')
            ->where('subscription_status', 'active')
            ->whereDate('subscription_expires_at', $today->copy()->addDays(3))
            ->get();

        foreach ($expiringVerySoon as $owner) {
            Notification::create([
                'user_id' => $owner->id,
                'title' => '⚠️ Subscription Expiring in 3 Days!',
                'message' => 'Your subscription expires in 3 days on ' . $owner->subscription_expires_at->format('d M Y') . '. Renew NOW to avoid losing access!',
                'type' => 'subscription',
            ]);

            Mail::raw(
                "Hello {$owner->name},\n\nURGENT: Your Rental System subscription expires in 3 days on " . $owner->subscription_expires_at->format('d M Y') . ".\n\nRenew NOW to avoid losing access to your properties and tenants.\n\nLogin to renew: http://localhost:8000/subscription\n\nRental System",
                function($m) use ($owner) {
                    $m->to($owner->email)->subject('🚨 URGENT: Subscription Expiring in 3 Days - Rental System');
                }
            );

            $this->info('3-day warning sent to: ' . $owner->email);
        }

        // Check expired owners
        $expired = User::where('role', 'owner')
            ->where('subscription_status', 'active')
            ->whereDate('subscription_expires_at', '<', $today)
            ->get();

        $admin = User::where('role', 'super_admin')->first();

        foreach ($expired as $owner) {
            // Mark as expired
            $owner->update([
                'subscription_status' => 'expired',
                'is_active' => false,
            ]);

            // Notify owner
            Notification::create([
                'user_id' => $owner->id,
                'title' => 'Subscription Expired',
                'message' => 'Your subscription has expired. Please renew to regain access to the system.',
                'type' => 'subscription',
            ]);

            // Email owner
            Mail::raw(
                "Hello {$owner->name},\n\nYour Rental System subscription has expired.\n\nPlease renew your subscription to regain access.\n\nPlans:\n- Monthly: Ksh 20,000\n- Yearly: Ksh 110,000 (Save Ksh 130,000!)\n\nLogin to renew: http://localhost:8000/login\n\nRental System",
                function($m) use ($owner) {
                    $m->to($owner->email)->subject('❌ Subscription Expired - Rental System');
                }
            );

            // Notify super admin
            if ($admin) {
                Notification::create([
                    'user_id' => $admin->id,
                    'title' => 'Owner Subscription Expired',
                    'message' => $owner->name . ' (' . $owner->email . ') subscription has expired. Follow up for renewal.',
                    'type' => 'subscription',
                ]);

                // Email super admin
                Mail::raw(
                    "Hello Admin,\n\n{$owner->name} ({$owner->email}) subscription has expired on " . $owner->subscription_expires_at->format('d M Y') . ".\n\nPlease follow up with them for renewal.\n\nRental System",
                    function($m) use ($admin, $owner) {
                        $m->to($admin->email)->subject('Owner Subscription Expired: ' . $owner->name);
                    }
                );
            }

            $this->info('Expired: ' . $owner->email);
        }

        $this->info('Subscription check completed!');
    }
}