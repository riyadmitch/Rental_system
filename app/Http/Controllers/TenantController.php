<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\House;
use App\Models\User;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = Tenant::whereHas('house.property', function($q) {
            $q->where('user_id', Auth::id());
        })->with('user', 'house.property')->get();
        return view('tenants.index', compact('tenants'));
    }

    public function create()
    {
        $houses = House::whereHas('property', function($q) {
            $q->where('user_id', Auth::id());
        })->where('status', 'vacant')->with('property')->get();

        $housesJson = $houses->map(function($h) {
            return [
                'id' => $h->id,
                'property_id' => $h->property_id,
                'property_name' => $h->property->name,
                'location' => $h->property->location,
                'pochi' => $h->property->pochi_number,
                'house_number' => $h->house_number,
                'rent' => number_format($h->rent_amount),
                'deposit' => number_format($h->deposit_amount),
            ];
        });

        $properties = $houses->groupBy('property_id')->map(function($group) {
            return [
                'id' => $group->first()->property_id,
                'name' => $group->first()->property->name,
                'location' => $group->first()->property->location,
            ];
        })->values();

        return view('tenants.create', compact('houses', 'housesJson', 'properties'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'national_id' => 'required',
            'phone_number' => 'required',
            'house_id' => 'required',
            'move_in_date' => 'required|date',
        ]);

        $password = 'tenant' . rand(10000, 99999);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($password),
            'role' => 'tenant',
            'email_verified_at' => now(),
        ]);

        $house = House::with('property')->find($request->house_id);

        $tenant = Tenant::create([
            'user_id' => $user->id,
            'house_id' => $request->house_id,
            'national_id' => $request->national_id,
            'phone_number' => $request->phone_number,
            'move_in_date' => $request->move_in_date,
            'deposit_amount' => $house->deposit_amount,
            'deposit_status' => 'unpaid',
        ]);

        House::find($request->house_id)->update(['status' => 'occupied']);

        $owner = User::find($house->property->user_id);
        $registeredBy = Auth::user();

        // Send welcome email to tenant
        try {
            Mail::raw(
                "Hello {$user->name},\n\n" .
                "Welcome to {$house->property->name}!\n\n" .
                "Your tenant account has been created successfully.\n\n" .
                "=============================\n" .
                "YOUR ACCOUNT DETAILS\n" .
                "=============================\n" .
                "Name: {$user->name}\n" .
                "Email: {$user->email}\n" .
                "Password: {$password}\n" .
                "=============================\n\n" .
                "YOUR HOUSE DETAILS\n" .
                "=============================\n" .
                "Property: {$house->property->name}\n" .
                "Location: {$house->property->location}\n" .
                "House Number: {$house->house_number}\n" .
                "Monthly Rent: Ksh " . number_format($house->rent_amount) . "\n" .
                "Deposit: Ksh " . number_format($house->deposit_amount) . "\n" .
                "Move In Date: " . \Carbon\Carbon::parse($request->move_in_date)->format('d M Y') . "\n" .
                "=============================\n\n" .
                "PAYMENT INFORMATION\n" .
                "=============================\n" .
                "Pay rent via M-Pesa Pochi la Biashara to: {$house->property->pochi_number}\n\n" .
                "NOTE: Your deposit of Ksh " . number_format($house->deposit_amount) . " must be paid together with your first month rent.\n\n" .
                "Login at: " . config('app.url') . "/login\n\n" .
                "Please change your password after first login.\n\n" .
                "Rental System",
                function($m) use ($user, $house) {
                    $m->to($user->email)->subject('🏠 Welcome to ' . $house->property->name . ' - Rental System');
                }
            );
        } catch (\Exception $e) {
            Log::error('Failed to send tenant welcome email: ' . $e->getMessage());
        }

        // Notify tenant in app
        Notification::create([
            'user_id' => $user->id,
            'title' => '🏠 Welcome to ' . $house->property->name . '!',
            'message' => 'Your account has been created. You are in House ' . $house->house_number . '. Please check your email for login details.',
            'type' => 'registration',
        ]);

        // Notify owner if registered by caretaker
        if ($registeredBy->isCaretaker() && $owner) {
            Notification::create([
                'user_id' => $owner->id,
                'title' => 'New Tenant Registered',
                'message' => $registeredBy->name . ' registered ' . $request->name . ' in House ' . $house->house_number . ' (' . $house->property->name . ')',
                'type' => 'registration',
            ]);
        }

        AuditLog::log('Tenant Registered', 'Registered tenant: ' . $request->name . ' in House ' . $house->house_number . ' (' . $house->property->name . ')');

        return redirect()->route('tenants.index')->with('success', 'Tenant registered! Login credentials sent to ' . $user->email);
    }

    public function show(Tenant $tenant)
    {
        $tenant->load('user', 'house.property', 'payments');
        return view('tenants.show', compact('tenant'));
    }

    public function destroy(Tenant $tenant)
    {
        $tenantName = $tenant->user->name;
        $houseNumber = $tenant->house->house_number;
        $propertyName = $tenant->house->property->name;

        House::find($tenant->house_id)->update(['status' => 'vacant']);
        $tenant->user->delete();
        $tenant->delete();

        AuditLog::log('Tenant Removed', 'Removed tenant: ' . $tenantName . ' from House ' . $houseNumber . ' (' . $propertyName . ')');

        return redirect()->route('tenants.index')->with('success', 'Tenant removed successfully!');
    }

    public function sendVacateNotice(Request $request, Tenant $tenant)
    {
        $request->validate([
            'vacate_date' => 'required|date|after:today',
        ]);

        $tenant->update([
            'vacate_date' => $request->vacate_date,
            'vacate_notice_sent' => true,
        ]);

        Notification::create([
            'user_id' => $tenant->user_id,
            'title' => 'Vacate Notice',
            'message' => 'You have been issued a vacate notice. Please vacate by ' . \Carbon\Carbon::parse($request->vacate_date)->format('d M Y') . '. Contact the owner for more details.',
            'type' => 'reminder',
        ]);

        AuditLog::log('Vacate Notice Sent', 'Sent vacate notice to tenant: ' . $tenant->user->name . ' in House ' . $tenant->house->house_number);

        return redirect()->route('tenants.index')->with('success', 'Vacate notice sent to ' . $tenant->user->name . '!');
    }

    public function sendRentReminder(Tenant $tenant)
    {
        $currentMonth = now()->format('Y-m');
        $paid = Payment::where('tenant_id', $tenant->id)
            ->where('status', 'verified')
            ->whereRaw("DATE_FORMAT(rent_month, '%Y-%m') = ?", [$currentMonth])
            ->exists();

        if ($paid) {
            return redirect()->route('tenants.index')->with('success', $tenant->user->name . ' has already paid this month!');
        }

        Notification::create([
            'user_id' => $tenant->user_id,
            'title' => 'Rent Reminder',
            'message' => 'Dear ' . $tenant->user->name . ', this is a reminder that your rent of Ksh ' . number_format($tenant->house->rent_amount) . ' is due for ' . now()->format('F Y') . '. Please pay via M-Pesa to ' . $tenant->house->property->pochi_number . '.',
            'type' => 'reminder',
        ]);

        AuditLog::log('Rent Reminder Sent', 'Sent rent reminder to: ' . $tenant->user->name . ' for House ' . $tenant->house->house_number);

        return redirect()->route('tenants.index')->with('success', 'Rent reminder sent to ' . $tenant->user->name . '!');
    }

    public function sendAllReminders()
    {
        $tenants = Tenant::whereHas('house.property', function($q) {
            $q->where('user_id', Auth::id());
        })->with('user', 'house.property')->get();

        $currentMonth = now()->format('Y-m');
        $count = 0;

        foreach ($tenants as $tenant) {
            $paid = Payment::where('tenant_id', $tenant->id)
                ->where('status', 'verified')
                ->whereRaw("DATE_FORMAT(rent_month, '%Y-%m') = ?", [$currentMonth])
                ->exists();

            if (!$paid) {
                Notification::create([
                    'user_id' => $tenant->user_id,
                    'title' => 'Rent Reminder',
                    'message' => 'Dear ' . $tenant->user->name . ', this is a reminder that your rent of Ksh ' . number_format($tenant->house->rent_amount) . ' is due for ' . now()->format('F Y') . '. Please pay via M-Pesa to ' . $tenant->house->property->pochi_number . '.',
                    'type' => 'reminder',
                ]);
                $count++;
            }
        }

        AuditLog::log('Bulk Rent Reminders Sent', 'Sent rent reminders to ' . $count . ' unpaid tenants');

        return redirect()->route('tenants.index')->with('success', 'Rent reminders sent to ' . $count . ' unpaid tenants!');
    }

    public function tenantVacateNotice(Request $request)
    {
        $request->validate([
            'vacate_date' => 'required|date|after:' . now()->addDays(30)->format('Y-m-d'),
        ], [
            'vacate_date.after' => 'Vacate date must be at least 30 days from today. Earliest date: ' . now()->addDays(30)->format('d M Y') . '.',
        ]);

        $user = Auth::user();
        $tenant = Tenant::where('user_id', $user->id)->with('house.property')->first();

        $tenant->update([
            'vacate_date' => $request->vacate_date,
            'vacate_notice_sent' => true,
        ]);

        $vacateDate = \Carbon\Carbon::parse($request->vacate_date)->format('d M Y');
        $message = $user->name . ' from House ' . $tenant->house->house_number . ' (' . $tenant->house->property->name . ') has submitted a vacate notice and will vacate by ' . $vacateDate . '.';

        $owner = User::find($tenant->house->property->user_id);
        if ($owner) {
            Notification::create([
                'user_id' => $owner->id,
                'title' => 'Vacate Notice Received',
                'message' => $message,
                'type' => 'general',
            ]);
        }

        $caretaker = User::where('role', 'caretaker')
            ->where('property_name', $tenant->house->property->name)
            ->first();
        if ($caretaker) {
            Notification::create([
                'user_id' => $caretaker->id,
                'title' => 'Vacate Notice Received',
                'message' => $message,
                'type' => 'general',
            ]);
        }

        Notification::create([
            'user_id' => $user->id,
            'title' => 'Vacate Notice Submitted',
            'message' => 'Your vacate notice has been received. You are expected to vacate by ' . $vacateDate . '. The owner and caretaker have been notified.',
            'type' => 'general',
        ]);

        AuditLog::log('Vacate Notice Submitted', 'Tenant ' . $user->name . ' submitted vacate notice for House ' . $tenant->house->house_number . '. Vacating by: ' . $vacateDate);

        return redirect()->route('dashboard')->with('success', 'Vacate notice submitted! You will vacate by ' . $vacateDate . '.');
    }
}