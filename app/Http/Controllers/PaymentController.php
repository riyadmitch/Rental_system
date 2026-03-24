<?php
namespace App\Http\Controllers;
use App\Models\Payment;
use App\Models\Tenant;
use App\Models\Property;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $search = $request->get('search');
        $filterProperty = $request->get('property_id');

        if ($user->isOwner() || $user->isCaretaker()) {
            $query = Payment::whereHas('house.property', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })->with('tenant.user', 'house.property');

            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('transaction_code', 'like', "%$search%")
                      ->orWhere('cash_request_id', 'like', "%$search%")
                      ->orWhere('receipt_number', 'like', "%$search%")
                      ->orWhereHas('tenant.user', function($q) use ($search) {
                          $q->where('name', 'like', "%$search%");
                      })
                      ->orWhereHas('house', function($q) use ($search) {
                          $q->where('house_number', 'like', "%$search%");
                      })
                      ->orWhereHas('house.property', function($q) use ($search) {
                          $q->where('name', 'like', "%$search%");
                      });
                });
            }

            if ($filterProperty) {
                $query->whereHas('house', function($q) use ($filterProperty) {
                    $q->where('property_id', $filterProperty);
                });
            }

            $payments = $query->latest()->get();

            $properties = Property::where('user_id', $user->id)->get();
            $tally = [];
            foreach ($properties as $property) {
                $tally[$property->id] = [
                    'name' => $property->name,
                    'total' => Payment::whereHas('house', function($q) use ($property) {
                        $q->where('property_id', $property->id);
                    })->where('status', 'verified')
                      ->whereMonth('rent_month', now()->month)
                      ->whereYear('rent_month', now()->year)
                      ->sum('amount'),
                    'count' => Payment::whereHas('house', function($q) use ($property) {
                        $q->where('property_id', $property->id);
                    })->where('status', 'verified')
                      ->whereMonth('rent_month', now()->month)
                      ->whereYear('rent_month', now()->year)
                      ->count(),
                ];
            }

        } else {
            $tenant = Tenant::where('user_id', $user->id)->first();
            $payments = Payment::where('tenant_id', $tenant?->id)
                ->with('house.property')->latest()->get();
            $properties = collect();
            $tally = [];
        }

        return view('payments.index', compact('payments', 'properties', 'tally', 'search', 'filterProperty'));
    }

    public function create()
    {
        $tenant = Tenant::where('user_id', Auth::id())->with('house.property')->first();
        return view('payments.create', compact('tenant'));
    }

    public function cashRequest(Request $request)
    {
        $request->validate([
            'payment_type' => 'required|in:rent,deposit,both',
            'amount' => 'required|numeric',
            'rent_month' => 'required',
        ]);

        $tenant = Tenant::where('user_id', Auth::id())
            ->with('house.property')
            ->first();

        $cashRequestId = Payment::generateCashRequestId();

        Payment::create([
            'tenant_id' => $tenant->id,
            'house_id' => $tenant->house_id,
            'amount' => $request->amount,
            'phone_number' => $tenant->phone_number,
            'transaction_code' => $cashRequestId,
            'payment_date' => now(),
            'rent_month' => $request->rent_month . '-01',
            'status' => 'pending',
            'payment_type' => $request->payment_type,
            'payment_method' => 'cash',
            'cash_request_id' => $cashRequestId,
        ]);

        return redirect()->route('payments.create')
            ->with('success', 'Payment Request ID generated! Show this to your caretaker or owner.')
            ->with('cash_request_id', $cashRequestId)
            ->with('cash_amount', $request->amount)
            ->with('cash_type', $request->payment_type);
    }

    public function confirmCash(Request $request, Payment $payment)
    {
        $request->validate([
            'collected_by' => 'required',
            'payment_note' => 'nullable',
        ]);

        $receiptNumber = Payment::generateReceiptNumber();

        $payment->update([
            'status' => 'verified',
            'receipt_number' => $receiptNumber,
            'collected_by' => $request->collected_by,
            'payment_note' => $request->payment_note,
        ]);

        // Update deposit status if deposit was paid
        if (in_array($payment->payment_type, ['deposit', 'both'])) {
            $payment->tenant->update([
                'deposit_status' => 'paid',
                'deposit_amount' => $payment->tenant->house->deposit_amount,
                'deposit_paid_at' => now(),
            ]);
        }

        $tenant = $payment->tenant;
        $tenantUser = $tenant->user;
        $house = $payment->house;
        $property = $house->property;
        $rentMonth = \Carbon\Carbon::parse($payment->rent_month)->format('F Y');

        // Notify tenant in app
        Notification::create([
            'user_id' => $tenantUser->id,
            'title' => '✅ Cash Payment Confirmed!',
            'message' => 'Your cash payment of Ksh ' . number_format($payment->amount) . ' for ' . $rentMonth . ' confirmed by ' . $request->collected_by . '. Receipt: ' . $receiptNumber,
            'type' => 'payment',
        ]);

        // Email receipt to tenant
        try {
            Mail::raw(
                "Hello {$tenantUser->name},\n\nYour cash payment has been confirmed!\n\n" .
                "=============================\n" .
                "PAYMENT RECEIPT\n" .
                "=============================\n" .
                "Receipt Number: {$receiptNumber}\n" .
                "Property: {$property->name}\n" .
                "House: {$house->house_number}\n" .
                "Amount: Ksh " . number_format($payment->amount) . "\n" .
                "Payment Type: " . ucfirst($payment->payment_type) . "\n" .
                "Payment Method: Cash\n" .
                "Collected By: {$request->collected_by}\n" .
                "Rent Month: {$rentMonth}\n" .
                "Date: " . now()->format('d M Y H:i') . "\n" .
                "=============================\n\n" .
                "Please keep this receipt as proof of payment.\n\nRental System",
                function($m) use ($tenantUser, $receiptNumber) {
                    $m->to($tenantUser->email)->subject('✅ Cash Payment Receipt ' . $receiptNumber . ' - Rental System');
                }
            );
        } catch (\Exception $e) {
            Log::error('Failed to send cash receipt email: ' . $e->getMessage());
        }

        // Notify correct owner
        $owner = User::find($property->user_id);
        if ($owner) {
            Notification::create([
                'user_id' => $owner->id,
                'title' => '💰 Cash Payment Confirmed',
                'message' => $tenantUser->name . ' cash payment of Ksh ' . number_format($payment->amount) . ' for House ' . $house->house_number . ' confirmed by ' . $request->collected_by . '. Receipt: ' . $receiptNumber,
                'type' => 'payment',
            ]);

            try {
                Mail::raw(
                    "Hello {$owner->name},\n\nA cash payment has been confirmed!\n\n" .
                    "Tenant: {$tenantUser->name}\n" .
                    "House: {$house->house_number}\n" .
                    "Amount: Ksh " . number_format($payment->amount) . "\n" .
                    "Collected By: {$request->collected_by}\n" .
                    "Receipt: {$receiptNumber}\n" .
                    "Date: " . now()->format('d M Y H:i') . "\n\n" .
                    "Rental System",
                    function($m) use ($owner, $tenantUser) {
                        $m->to($owner->email)->subject('💰 Cash Payment Confirmed - ' . $tenantUser->name);
                    }
                );
            } catch (\Exception $e) {
                Log::error('Failed to send owner cash email: ' . $e->getMessage());
            }
        }

        // Notify correct caretaker
        $caretaker = User::where('role', 'caretaker')
            ->where('property_name', $property->name)
            ->first();
        if ($caretaker) {
            Notification::create([
                'user_id' => $caretaker->id,
                'title' => '💰 Cash Payment Confirmed',
                'message' => $tenantUser->name . ' cash payment of Ksh ' . number_format($payment->amount) . ' for House ' . $house->house_number . ' confirmed. Receipt: ' . $receiptNumber,
                'type' => 'payment',
            ]);
        }

        return redirect()->route('payments.index')->with('success', 'Cash payment confirmed! Receipt ' . $receiptNumber . ' sent to tenant.');
    }

    public function verify(Payment $payment)
    {
        $payment->update(['status' => 'verified']);

        Notification::create([
            'user_id' => $payment->tenant->user_id,
            'title' => 'Payment Verified',
            'message' => 'Your payment of Ksh ' . number_format($payment->amount, 2) . ' has been verified successfully!',
            'type' => 'payment',
        ]);

        return redirect()->route('payments.index')->with('success', 'Payment verified!');
    }

    public function reject(Payment $payment)
    {
        $payment->update(['status' => 'rejected']);

        Notification::create([
            'user_id' => $payment->tenant->user_id,
            'title' => 'Payment Rejected',
            'message' => 'Your payment of Ksh ' . number_format($payment->amount, 2) . ' has been rejected. Please contact the caretaker.',
            'type' => 'payment',
        ]);

        return redirect()->route('payments.index')->with('success', 'Payment rejected!');
    }
}