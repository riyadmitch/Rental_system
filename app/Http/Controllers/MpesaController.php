<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Tenant;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MpesaController extends Controller
{
    private function getAccessToken()
    {
        $consumerKey = env('MPESA_CONSUMER_KEY');
        $consumerSecret = env('MPESA_CONSUMER_SECRET');
        $credentials = base64_encode($consumerKey . ':' . $consumerSecret);

        $response = Http::withHeaders([
            'Authorization' => 'Basic ' . $credentials,
        ])->get('https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials');

        return $response->json()['access_token'] ?? null;
    }

    private function isSafaricomNumber($phone)
    {
        $phone = preg_replace('/^\+254/', '0', $phone);
        $phone = preg_replace('/^254/', '0', $phone);

        $airtelPrefixes = [
            '0100','0101','0102','0103','0104','0105','0106','0107','0108','0109',
            '0116','0117','0118','0119'
        ];
        foreach ($airtelPrefixes as $prefix) {
            if (str_starts_with($phone, $prefix)) return false;
        }

        $telkomPrefixes = ['0770','0771','0772','0773','0774','0775','0776','0777','0778','0779'];
        foreach ($telkomPrefixes as $prefix) {
            if (str_starts_with($phone, $prefix)) return false;
        }

        if (!str_starts_with($phone, '07')) return false;

        return true;
    }

    public function stkPush(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'amount' => 'required|numeric',
            'rent_month' => 'required',
        ]);

        if (!$this->isSafaricomNumber($request->phone)) {
            return back()->withErrors([
                'error' => '❌ ' . $request->phone . ' is not a Safaricom number. STK Push only works with Safaricom M-Pesa. Please use a Safaricom number.'
            ]);
        }

        $token = $this->getAccessToken();
        if (!$token) {
            return back()->withErrors(['error' => 'Failed to connect to M-Pesa. Please try again.']);
        }

        $shortcode = env('MPESA_SHORTCODE');
        $passkey = env('MPESA_PASSKEY');
        $timestamp = now()->format('YmdHis');
        $password = base64_encode($shortcode . $passkey . $timestamp);

        $phone = $request->phone;
        $phone = preg_replace('/^0/', '254', $phone);
        $phone = preg_replace('/^\+/', '', $phone);

        $tenant = Tenant::where('user_id', Auth::id())->with('house.property')->first();
        $amount = $request->amount;
        $callbackUrl = env('MPESA_CALLBACK_URL');

        $response = Http::withToken($token)
            ->post('https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest', [
                'BusinessShortCode' => $shortcode,
                'Password' => $password,
                'Timestamp' => $timestamp,
                'TransactionType' => 'CustomerPayBillOnline',
                'Amount' => $amount,
                'PartyA' => $phone,
                'PartyB' => $shortcode,
                'PhoneNumber' => $phone,
                'CallBackURL' => $callbackUrl,
                'AccountReference' => 'House ' . $tenant->house->house_number,
                'TransactionDesc' => 'Rent for ' . $request->rent_month,
            ]);

        $result = $response->json();

        if (isset($result['ResponseCode']) && $result['ResponseCode'] == '0') {
            Payment::create([
                'tenant_id' => $tenant->id,
                'house_id' => $tenant->house_id,
                'amount' => $amount,
                'phone_number' => $request->phone,
                'transaction_code' => $result['CheckoutRequestID'],
                'payment_date' => now(),
                'rent_month' => $request->rent_month . '-01',
                'status' => 'pending',
            ]);

            return redirect()->route('payments.index')->with('success', '📲 STK Push sent to ' . $request->phone . '. Check your phone and enter your M-Pesa PIN to complete payment.');
        }

        return back()->withErrors(['error' => 'M-Pesa request failed: ' . ($result['errorMessage'] ?? 'Unknown error')]);
    }

    public function callback(Request $request)
    {
        $data = $request->all();
        Log::info('M-Pesa Callback: ', $data);

        $body = $data['Body']['stkCallback'] ?? null;
        if (!$body) return response()->json(['status' => 'ok']);

        $resultCode = $body['ResultCode'];
        $checkoutRequestId = $body['CheckoutRequestID'];

        $payment = Payment::where('transaction_code', $checkoutRequestId)->first();
        if (!$payment) return response()->json(['status' => 'ok']);

        if ($resultCode == 0) {
            $items = $body['CallbackMetadata']['Item'];
            $transactionCode = '';
            $phone = '';
            $amount = 0;

            foreach ($items as $item) {
                if ($item['Name'] === 'MpesaReceiptNumber') $transactionCode = $item['Value'];
                if ($item['Name'] === 'PhoneNumber') $phone = $item['Value'];
                if ($item['Name'] === 'Amount') $amount = $item['Value'];
            }

            $payment->update([
                'status' => 'verified',
                'transaction_code' => $transactionCode,
                'phone_number' => $phone,
            ]);

            $tenant = $payment->tenant;
            $house = $payment->house;
            $property = $house->property;
            $tenantUser = $tenant->user;
            $rentMonth = \Carbon\Carbon::parse($payment->rent_month)->format('F Y');

            // Notify tenant in app
            Notification::create([
                'user_id' => $tenantUser->id,
                'title' => '✅ Payment Confirmed!',
                'message' => 'Your M-Pesa payment of Ksh ' . number_format($amount) . ' for ' . $rentMonth . ' has been confirmed. Transaction code: ' . $transactionCode,
                'type' => 'payment',
            ]);

            // Email receipt to tenant
            try {
                Mail::raw(
                    "Hello {$tenantUser->name},\n\nYour rent payment has been confirmed!\n\n" .
                    "=============================\n" .
                    "PAYMENT RECEIPT\n" .
                    "=============================\n" .
                    "Property: {$property->name}\n" .
                    "House: {$house->house_number}\n" .
                    "Amount: Ksh " . number_format($amount) . "\n" .
                    "Rent Month: {$rentMonth}\n" .
                    "Transaction Code: {$transactionCode}\n" .
                    "Phone: {$phone}\n" .
                    "Date: " . now()->format('d M Y H:i') . "\n" .
                    "=============================\n\n" .
                    "Thank you for your payment!\n\nRental System",
                    function($m) use ($tenantUser) {
                        $m->to($tenantUser->email)->subject('✅ Payment Receipt - Rental System');
                    }
                );
            } catch (\Exception $e) {
                Log::error('Failed to send tenant email: ' . $e->getMessage());
            }

            // Notify correct owner
            $owner = User::find($property->user_id);
            if ($owner) {
                Notification::create([
                    'user_id' => $owner->id,
                    'title' => '💰 Payment Received!',
                    'message' => $tenantUser->name . ' paid Ksh ' . number_format($amount) . ' for House ' . $house->house_number . ' (' . $property->name . '). Code: ' . $transactionCode,
                    'type' => 'payment',
                ]);

                try {
                    Mail::raw(
                        "Hello {$owner->name},\n\nA rent payment has been received!\n\n" .
                        "=============================\n" .
                        "PAYMENT DETAILS\n" .
                        "=============================\n" .
                        "Tenant: {$tenantUser->name}\n" .
                        "Property: {$property->name}\n" .
                        "House: {$house->house_number}\n" .
                        "Amount: Ksh " . number_format($amount) . "\n" .
                        "Rent Month: {$rentMonth}\n" .
                        "Transaction Code: {$transactionCode}\n" .
                        "Phone: {$phone}\n" .
                        "Date: " . now()->format('d M Y H:i') . "\n" .
                        "=============================\n\n" .
                        "Login to view: http://localhost:8000/payments\n\nRental System",
                        function($m) use ($owner, $tenantUser) {
                            $m->to($owner->email)->subject('💰 Rent Payment Received - ' . $tenantUser->name);
                        }
                    );
                } catch (\Exception $e) {
                    Log::error('Failed to send owner email: ' . $e->getMessage());
                }
            }

            // Notify correct caretaker
            $caretaker = User::where('role', 'caretaker')
                ->where('property_name', $property->name)
                ->first();
            if ($caretaker) {
                Notification::create([
                    'user_id' => $caretaker->id,
                    'title' => '💰 Payment Received!',
                    'message' => $tenantUser->name . ' paid Ksh ' . number_format($amount) . ' for House ' . $house->house_number . '. Code: ' . $transactionCode,
                    'type' => 'payment',
                ]);

                try {
                    Mail::raw(
                        "Hello {$caretaker->name},\n\nA rent payment has been received!\n\n" .
                        "Tenant: {$tenantUser->name}\n" .
                        "House: {$house->house_number}\n" .
                        "Amount: Ksh " . number_format($amount) . "\n" .
                        "Transaction Code: {$transactionCode}\n" .
                        "Date: " . now()->format('d M Y H:i') . "\n\n" .
                        "Rental System",
                        function($m) use ($caretaker, $tenantUser) {
                            $m->to($caretaker->email)->subject('💰 Rent Payment - ' . $tenantUser->name);
                        }
                    );
                } catch (\Exception $e) {
                    Log::error('Failed to send caretaker email: ' . $e->getMessage());
                }
            }

        } else {
            $payment->update(['status' => 'rejected']);

            Notification::create([
                'user_id' => $payment->tenant->user_id,
                'title' => '❌ Payment Failed',
                'message' => 'Your M-Pesa payment failed or was cancelled. Please try again.',
                'type' => 'payment',
            ]);

            try {
                Mail::raw(
                    "Hello {$payment->tenant->user->name},\n\nYour M-Pesa payment was not completed.\n\nThis could be because:\n- You cancelled the payment\n- You entered wrong PIN\n- Insufficient M-Pesa balance\n\nPlease try again by logging in.\n\nRental System",
                    function($m) use ($payment) {
                        $m->to($payment->tenant->user->email)->subject('❌ Payment Failed - Rental System');
                    }
                );
            } catch (\Exception $e) {
                Log::error('Failed to send failed payment email: ' . $e->getMessage());
            }
        }

        return response()->json(['status' => 'ok']);
    }

    public function checkStatus(Request $request)
    {
        $request->validate([
            'transaction_code' => 'required',
            'phone' => 'required',
            'amount' => 'required',
            'rent_month' => 'required',
        ]);

        $token = $this->getAccessToken();
        if (!$token) {
            return back()->withErrors(['error' => 'Failed to connect to M-Pesa.']);
        }

        $shortcode = env('MPESA_SHORTCODE');
        $passkey = env('MPESA_PASSKEY');
        $timestamp = now()->format('YmdHis');
        $password = base64_encode($shortcode . $passkey . $timestamp);

        $response = Http::withToken($token)
            ->post('https://sandbox.safaricom.co.ke/mpesa/transactionstatus/v1/query', [
                'Initiator' => 'testapi',
                'SecurityCredential' => $password,
                'CommandID' => 'TransactionStatusQuery',
                'TransactionID' => $request->transaction_code,
                'PartyA' => $shortcode,
                'IdentifierType' => '4',
                'ResultURL' => env('MPESA_CALLBACK_URL'),
                'QueueTimeOutURL' => env('MPESA_CALLBACK_URL'),
                'Remarks' => 'Check status',
                'Occasion' => 'Rent',
            ]);

        $result = $response->json();

        if (isset($result['ResponseCode']) && $result['ResponseCode'] == '0') {
            $tenant = Tenant::where('user_id', Auth::id())->first();

            Payment::create([
                'tenant_id' => $tenant->id,
                'house_id' => $tenant->house_id,
                'amount' => $request->amount,
                'phone_number' => $request->phone,
                'transaction_code' => strtoupper($request->transaction_code),
                'payment_date' => now(),
                'rent_month' => $request->rent_month . '-01',
                'status' => 'pending',
            ]);

            return redirect()->route('payments.index')->with('success', 'Transaction verified by Safaricom! Payment is pending final confirmation.');
        }

        return back()->withErrors(['error' => 'Could not verify transaction. Please check the code and try again.']);
    }
}