<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\HouseController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\CaretakerController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\MpesaController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\AuditLogController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
});

Route::get('/home', function () {
    return redirect()->route('dashboard');
})->name('home');

// M-Pesa callback (no auth needed - Safaricom calls this)
Route::post('/mpesa/callback', [MpesaController::class, 'callback'])->name('mpesa.callback');

// OTP and 2FA routes (auth but no OTP check)
Route::middleware(['auth'])->group(function () {
    Route::get('/otp/send', [OtpController::class, 'sendOtp'])->name('otp.send');
    Route::get('/otp/verify', [OtpController::class, 'showVerifyForm'])->name('otp.verify');
    Route::post('/otp/verify', [OtpController::class, 'verify'])->name('otp.verify.submit');
    Route::get('/otp/resend', [OtpController::class, 'resend'])->name('otp.resend');
    Route::get('/two-factor/setup', [TwoFactorController::class, 'setup'])->name('two-factor.setup');
    Route::post('/two-factor/enable', [TwoFactorController::class, 'enable'])->name('two-factor.enable');
    Route::post('/two-factor/confirm', [TwoFactorController::class, 'confirm'])->name('two-factor.confirm');
    Route::post('/two-factor/disable', [TwoFactorController::class, 'disable'])->name('two-factor.disable');
});

Route::middleware(['auth', 'ensure.2fa', 'check.subscription'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Subscription (excluded from subscription check)
    Route::get('/subscription', [SubscriptionController::class, 'index'])->name('subscription.index')->withoutMiddleware('check.subscription');
    Route::post('/subscription', [SubscriptionController::class, 'submit'])->name('subscription.submit')->withoutMiddleware('check.subscription');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');

    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/vacate', [ProfileController::class, 'sendVacateNotice'])->name('tenant.vacate');

    // Super Admin routes
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [SuperAdminController::class, 'index'])->name('admin.dashboard');
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('admin.audit-logs');
        Route::post('/owners/{user}/activate', [SuperAdminController::class, 'activateOwner'])->name('admin.activate');
        Route::post('/owners/{user}/suspend', [SuperAdminController::class, 'suspendOwner'])->name('admin.suspend');
        Route::delete('/owners/{user}', [SuperAdminController::class, 'deleteOwner'])->name('admin.delete');
        Route::post('/owners', [SuperAdminController::class, 'registerOwner'])->name('admin.register');
        Route::post('/subscriptions/{user}/verify', [SuperAdminController::class, 'verifySubscription'])->name('admin.subscription.verify');
        Route::post('/subscriptions/{user}/reject', [SuperAdminController::class, 'rejectSubscription'])->name('admin.subscription.reject');
    });

    // Payments
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/create', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('/payments/cash-request', [PaymentController::class, 'cashRequest'])->name('payments.cashRequest');
    Route::post('/payments/cash-confirm/{payment}', [PaymentController::class, 'confirmCash'])->name('payments.confirmCash');
    Route::post('/payments/{payment}/verify', [PaymentController::class, 'verify'])->name('payments.verify');
    Route::post('/payments/{payment}/reject', [PaymentController::class, 'reject'])->name('payments.reject');

    // M-Pesa
    Route::post('/mpesa/stk-push', [MpesaController::class, 'stkPush'])->name('mpesa.stk');
    Route::post('/mpesa/check-status', [MpesaController::class, 'checkStatus'])->name('mpesa.status');

    // Properties
    Route::get('/properties/name-houses', [PropertyController::class, 'nameHouses'])->name('properties.nameHouses');
    Route::post('/properties/store-houses', [PropertyController::class, 'storeHouses'])->name('properties.storeHouses');
    Route::resource('properties', PropertyController::class);

    // Houses
    Route::resource('houses', HouseController::class);

    // Tenants
    Route::post('/tenants/submit-vacate-notice', [TenantController::class, 'tenantVacateNotice'])->name('tenants.submitVacate');
    Route::post('/tenants/{tenant}/vacate-notice', [TenantController::class, 'sendVacateNotice'])->name('tenants.vacate');
    Route::post('/tenants/{tenant}/rent-reminder', [TenantController::class, 'sendRentReminder'])->name('tenants.reminder');
    Route::post('/tenants/send-all-reminders', [TenantController::class, 'sendAllReminders'])->name('tenants.remindAll');
    Route::resource('tenants', TenantController::class);

    // Caretakers
    Route::post('/caretakers/{user}/suspend', [CaretakerController::class, 'suspend'])->name('caretakers.suspend');
    Route::post('/caretakers/{user}/activate', [CaretakerController::class, 'activate'])->name('caretakers.activate');
    Route::resource('caretakers', CaretakerController::class);
});