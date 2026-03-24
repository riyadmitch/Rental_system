<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\House;
use App\Models\Tenant;
use App\Models\Payment;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Block suspended users
        if (!$user->is_active && !$user->isSuperAdmin()) {
            auth()->logout();
            return redirect('/login')->withErrors(['email' => 'Your account has been suspended. Contact the owner.']);
        }

        if ($user->isSuperAdmin()) {
            return redirect()->route('admin.dashboard');

        } elseif ($user->isOwner()) {
            $totalProperties = Property::where('user_id', $user->id)->count();
            $totalHouses = House::whereHas('property', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })->count();
            $totalTenants = Tenant::whereHas('house.property', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })->count();
            $paidThisMonth = Payment::whereHas('house.property', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })->where('status', 'verified')
              ->whereMonth('rent_month', now()->month)
              ->whereYear('rent_month', now()->year)
              ->count();
            $unpaidThisMonth = $totalTenants - $paidThisMonth;
            $recentPayments = Payment::whereHas('house.property', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })->with('tenant.user', 'house')
              ->latest()->take(5)->get();
            $notifications = Notification::where('user_id', $user->id)
              ->where('is_read', false)->latest()->take(5)->get();

            $vacateNotices = Tenant::whereHas('house.property', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })->where('vacate_notice_sent', true)
              ->with('user', 'house.property')
              ->get();

            return view('dashboard.owner', compact(
                'totalProperties', 'totalHouses', 'totalTenants',
                'paidThisMonth', 'unpaidThisMonth', 'recentPayments',
                'notifications', 'vacateNotices'
            ));

        } elseif ($user->isCaretaker()) {
            $property = $user->managedProperty();
            $totalTenants = $property ? Tenant::whereHas('house', function($q) use ($property) {
                $q->where('property_id', $property->id);
            })->count() : 0;
            $paidThisMonth = $property ? Payment::whereHas('house', function($q) use ($property) {
                $q->where('property_id', $property->id);
            })->where('status', 'verified')
              ->whereMonth('rent_month', now()->month)
              ->whereYear('rent_month', now()->year)
              ->count() : 0;
            $unpaidThisMonth = $totalTenants - $paidThisMonth;
            $recentPayments = $property ? Payment::whereHas('house', function($q) use ($property) {
                $q->where('property_id', $property->id);
            })->with('tenant.user', 'house')
              ->latest()->take(5)->get() : collect();
            $notifications = Notification::where('user_id', $user->id)
              ->where('is_read', false)->latest()->take(5)->get();

            return view('dashboard.caretaker', compact(
                'totalTenants', 'paidThisMonth', 'unpaidThisMonth',
                'recentPayments', 'notifications'
            ));

        } else {
            $tenant = Tenant::where('user_id', $user->id)->with('house.property')->first();
            $payments = Payment::where('tenant_id', $tenant?->id)->latest()->take(5)->get();
            $notifications = Notification::where('user_id', $user->id)
              ->where('is_read', false)->latest()->take(5)->get();

            $latePayment = false;
            $paidThisMonth = false;
            if ($tenant) {
                $currentMonth = now()->format('Y-m');
                $paidThisMonth = Payment::where('tenant_id', $tenant->id)
                    ->where('status', 'verified')
                    ->whereRaw("DATE_FORMAT(rent_month, '%Y-%m') = ?", [$currentMonth])
                    ->exists();
                $latePayment = !$paidThisMonth && now()->day > 5;
            }

            $caretaker = null;
            if ($tenant) {
                $caretaker = User::where('role', 'caretaker')
                    ->where('property_name', $tenant->house->property->name)
                    ->first();
            }

            return view('dashboard.tenant', compact(
                'tenant', 'payments', 'notifications',
                'latePayment', 'paidThisMonth', 'caretaker'
            ));
        }
    }
}