<?php
namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\Payment;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $tenantInfo = null;
        $payments = collect();
        $caretakerTenants = collect();

        if ($user->isTenant()) {
            $tenantInfo = Tenant::where('user_id', $user->id)
                ->with('house.property')
                ->first();
            if ($tenantInfo) {
                $payments = Payment::where('tenant_id', $tenantInfo->id)
                    ->latest()
                    ->get();
            }
        }

        if ($user->isCaretaker()) {
            $caretakerTenants = Tenant::whereHas('house.property', function($q) use ($user) {
                $q->where('name', $user->property_name);
            })->with('user', 'house')->get();
        }

        return view('profile.index', compact('user', 'tenantInfo', 'payments', 'caretakerTenants'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        // Tenants can only update email and phone number
        if ($user->isTenant()) {
            $request->validate([
                'email' => 'required|email|unique:users,email,' . $user->id,
                'phone_number' => 'nullable',
            ]);

            $user->update([
                'email' => $request->email,
                'phone_number' => $request->phone_number,
            ]);

            // Also update phone in tenants table
            $tenant = Tenant::where('user_id', $user->id)->first();
            if ($tenant) {
                $tenant->update(['phone_number' => $request->phone_number]);
            }

        } else {
            // Owners and caretakers can update name, email, phone
            $request->validate([
                'name' => 'required',
                'email' => 'required|email|unique:users,email,' . $user->id,
                'phone_number' => 'nullable',
            ]);

            $updateData = [
                'name' => $request->name,
                'email' => $request->email,
                'phone_number' => $request->phone_number,
            ];

            // If owner changes email reset SMTP so they reconfigure with new email
            if ($user->isOwner() && $user->email !== $request->email && $user->smtp_configured) {
                $updateData['smtp_email'] = null;
                $updateData['smtp_password'] = null;
                $updateData['smtp_configured'] = false;
            }

            $user->update($updateData);

            // Show extra message if SMTP was reset
            if ($user->isOwner() && isset($updateData['smtp_configured'])) {
                return redirect()->route('profile.index')->with('success', 'Profile updated! Your email settings have been reset. Please reconfigure them in Settings.');
            }
        }

        return redirect()->route('profile.index')->with('success', 'Profile updated successfully!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return redirect()->route('profile.index')->with('success', 'Password updated successfully!');
    }

    public function sendVacateNotice(Request $request)
    {
        $request->validate([
            'vacate_date' => 'required|date|after:today',
        ]);

        $user = Auth::user();
        $tenant = Tenant::where('user_id', $user->id)->with('house.property')->first();

        $tenant->update([
            'vacate_date' => $request->vacate_date,
            'vacate_notice_sent' => true,
        ]);

        $vacateDate = \Carbon\Carbon::parse($request->vacate_date)->format('d M Y');
        $message = $user->name . ' from House ' . $tenant->house->house_number . ' (' . $tenant->house->property->name . ') plans to vacate on ' . $vacateDate;

        // Get correct owner of this tenant's property
        $owner = User::find($tenant->house->property->user_id);
        if ($owner) {
            Notification::create([
                'user_id' => $owner->id,
                'title' => 'Vacate Notice Received',
                'message' => $message,
                'type' => 'general',
            ]);
        }

        // Get correct caretaker of this property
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

        return redirect()->route('profile.index')->with('success', 'Vacate notice sent successfully!');
    }
}