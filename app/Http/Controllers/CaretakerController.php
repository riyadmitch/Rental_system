<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Notification;
use App\Models\Property;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class CaretakerController extends Controller
{
    public function index()
    {
        $myPropertyNames = Property::where('user_id', Auth::id())
            ->pluck('name')
            ->toArray();

        $caretakers = User::where('role', 'caretaker')
            ->whereIn('property_name', $myPropertyNames)
            ->get();

        return view('caretakers.index', compact('caretakers'));
    }

    public function create()
    {
        $properties = Property::where('user_id', Auth::id())->get();
        return view('caretakers.create', compact('properties'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'phone_number' => 'required',
            'national_id' => 'required',
            'property_name' => 'required',
        ]);

        $property = Property::where('user_id', Auth::id())
            ->where('name', $request->property_name)
            ->first();

        if (!$property) {
            return back()->withErrors(['property_name' => 'Invalid property selected.']);
        }

        $password = 'caretaker' . rand(10000, 99999);

        $caretaker = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($password),
            'role' => 'caretaker',
            'phone_number' => $request->phone_number,
            'national_id' => $request->national_id,
            'property_name' => $request->property_name,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        try {
            Mail::raw(
                "Hello {$caretaker->name},\n\n" .
                "Welcome to Rental System!\n\n" .
                "You have been registered as a caretaker by " . Auth::user()->name . ".\n\n" .
                "=============================\n" .
                "YOUR ACCOUNT DETAILS\n" .
                "=============================\n" .
                "Name: {$caretaker->name}\n" .
                "Email: {$caretaker->email}\n" .
                "Password: {$password}\n" .
                "=============================\n\n" .
                "YOUR ASSIGNMENT\n" .
                "=============================\n" .
                "Property: {$request->property_name}\n" .
                "Location: {$property->location}\n" .
                "Owner: " . Auth::user()->name . "\n" .
                "=============================\n\n" .
                "Login at: " . config('app.url') . "/login\n\n" .
                "Please change your password after first login.\n\n" .
                "Rental System",
                function($m) use ($caretaker, $request) {
                    $m->to($caretaker->email)->subject('🏠 Welcome - You are now managing ' . $request->property_name . ' - Rental System');
                }
            );
        } catch (\Exception $e) {
            Log::error('Failed to send caretaker welcome email: ' . $e->getMessage());
        }

        Notification::create([
            'user_id' => $caretaker->id,
            'title' => '🏠 Welcome to Rental System!',
            'message' => 'You have been assigned to manage ' . $request->property_name . '. Check your email for login details.',
            'type' => 'registration',
        ]);

        Notification::create([
            'user_id' => Auth::id(),
            'title' => 'New Caretaker Added',
            'message' => 'You added ' . $request->name . ' as caretaker for ' . $request->property_name,
            'type' => 'general',
        ]);

        AuditLog::log('Caretaker Registered', 'Registered caretaker: ' . $request->name . ' for property: ' . $request->property_name);

        return redirect()->route('caretakers.index')->with('success', 'Caretaker registered! Login credentials sent to ' . $caretaker->email);
    }

    public function suspend(User $user)
    {
        $myPropertyNames = Property::where('user_id', Auth::id())
            ->pluck('name')
            ->toArray();

        if (!in_array($user->property_name, $myPropertyNames)) {
            return redirect()->route('caretakers.index')->withErrors(['error' => 'Unauthorized action.']);
        }

        $user->update(['is_active' => false]);

        Notification::create([
            'user_id' => $user->id,
            'title' => 'Account Suspended',
            'message' => 'Your caretaker account has been suspended by ' . Auth::user()->name . '. Contact the owner for more information.',
            'type' => 'general',
        ]);

        AuditLog::log('Caretaker Suspended', 'Suspended caretaker: ' . $user->name . ' (' . $user->property_name . ')');

        return redirect()->route('caretakers.index')->with('success', $user->name . ' has been suspended!');
    }

    public function activate(User $user)
    {
        $myPropertyNames = Property::where('user_id', Auth::id())
            ->pluck('name')
            ->toArray();

        if (!in_array($user->property_name, $myPropertyNames)) {
            return redirect()->route('caretakers.index')->withErrors(['error' => 'Unauthorized action.']);
        }

        $user->update(['is_active' => true]);

        Notification::create([
            'user_id' => $user->id,
            'title' => 'Account Reactivated',
            'message' => 'Your caretaker account has been reactivated by ' . Auth::user()->name . '. You can now access the system.',
            'type' => 'general',
        ]);

        AuditLog::log('Caretaker Activated', 'Reactivated caretaker: ' . $user->name . ' (' . $user->property_name . ')');

        return redirect()->route('caretakers.index')->with('success', $user->name . ' has been reactivated!');
    }

    public function destroy($caretaker)
    {
        $user = User::findOrFail($caretaker);

        $myPropertyNames = Property::where('user_id', Auth::id())
            ->pluck('name')
            ->toArray();

        if (!in_array($user->property_name, $myPropertyNames)) {
            return redirect()->route('caretakers.index')->withErrors(['error' => 'Unauthorized action.']);
        }

        $name = $user->name;
        $propertyName = $user->property_name;
        $user->delete();

        AuditLog::log('Caretaker Removed', 'Removed caretaker: ' . $name . ' (' . $propertyName . ')');

        return redirect()->route('caretakers.index')->with('success', 'Caretaker removed successfully!');
    }
}