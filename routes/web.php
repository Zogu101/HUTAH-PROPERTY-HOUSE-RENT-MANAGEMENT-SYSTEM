<?php

use App\Http\Controllers\Admin\AdminAnnouncementController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminDisputeController;
use App\Http\Controllers\Admin\AdminPropertyController;
use App\Http\Controllers\Admin\AdminSettingsController;
use App\Http\Controllers\Admin\AdminTransactionController;
use App\Http\Controllers\Admin\AdminUserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\PropertyListingController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\LeaseController;
use App\Http\Controllers\Tenant\PaymentController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\Landlord\ExpenseController;
use App\Http\Controllers\Auth\PasswordResetOtpController;
use App\Http\Controllers\Auth\OtpVerificationController;
use App\Http\Controllers\Landlord\LandlordDashboardController;
use App\Http\Controllers\Landlord\PropertyController;
use App\Http\Controllers\Tenant\TenantDashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LeaseRenewalController;
use App\Http\Controllers\LeaseTerminationController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\VacancyCalendarController;
use App\Http\Controllers\Admin\AdminAmenityController;
use App\Http\Controllers\DisputeController;
use App\Http\Controllers\Landlord\FinancialReportController;
use App\Http\Controllers\Landlord\PayoutController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $featuredProperties = \App\Models\Property::where('status', 'available')
        ->with('photos')
        ->latest()
        ->take(6)
        ->get();
    return view('welcome', compact('featuredProperties'));
})->name('home');

// Public availability calendar events
Route::get('/properties/{property}/availability', [
    VacancyCalendarController::class, 'publicEvents'
])->name('properties.availability');

// Public pages
Route::get('/about', fn() => view('pages.about'))->name('about');
Route::get('/faq', fn() => view('pages.faq'))->name('faq');
Route::get('/contact', fn() => view('pages.contact'))->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware('guest');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');

Route::get('/register', [RegisteredUserController::class, 'create'])
    ->middleware('guest')
    ->name('register');

Route::post('/register', [RegisteredUserController::class, 'store'])
    ->middleware('guest');

/*
|--------------------------------------------------------------------------
| OTP Email Verification Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/email/verify/otp', [OtpVerificationController::class, 'show'])
        ->name('verification.otp.notice');

    Route::get('/email/verify', [OtpVerificationController::class, 'show'])
        ->name('verification.notice');

    Route::post('/email/verify/otp', [OtpVerificationController::class, 'verify'])
        ->name('verification.otp.verify');

    Route::post('/email/verify/otp/resend', [OtpVerificationController::class, 'resend'])
        ->middleware('throttle:3,60')
        ->name('verification.otp.resend');
});

/*
|--------------------------------------------------------------------------
| Password Reset Routes (OTP-based)
|--------------------------------------------------------------------------
*/

Route::get('/forgot-password', [PasswordResetOtpController::class, 'showRequestForm'])
    ->middleware('guest')
    ->name('password.request');

Route::post('/forgot-password', [PasswordResetOtpController::class, 'sendOtp'])
    ->middleware('guest')
    ->name('password.email');

Route::get('/forgot-password/otp', [PasswordResetOtpController::class, 'showOtpForm'])
    ->middleware('guest')
    ->name('password.otp.form');

Route::post('/forgot-password/otp', [PasswordResetOtpController::class, 'verifyOtp'])
    ->middleware('guest')
    ->name('password.otp.verify');

Route::post('/forgot-password/otp/resend', [PasswordResetOtpController::class, 'resendOtp'])
    ->middleware(['guest', 'throttle:3,60'])
    ->name('password.otp.resend');

Route::get('/forgot-password/reset', [PasswordResetOtpController::class, 'showResetForm'])
    ->middleware('guest')
    ->name('password.reset.form');

Route::post('/forgot-password/reset', [PasswordResetOtpController::class, 'resetPassword'])
    ->middleware('guest')
    ->name('password.store');

/*
|--------------------------------------------------------------------------
| Public Property Listings
|--------------------------------------------------------------------------
*/

Route::get('/properties', [PropertyListingController::class, 'index'])
    ->name('properties.index');

Route::get('/properties/{property}', [PropertyListingController::class, 'show'])
    ->name('properties.show');

// Apply for a property (auth + verified + tenant only)
Route::get('/properties/{property}/apply', [ApplicationController::class, 'create'])
    ->middleware(['auth', 'verified', 'role:tenant'])
    ->name('applications.create');

Route::post('/properties/{property}/apply', [ApplicationController::class, 'store'])
    ->middleware(['auth', 'verified', 'role:tenant'])
    ->name('applications.store');

/*
|--------------------------------------------------------------------------
| Paystack Payment Callbacks (no auth, no CSRF on webhook)
|--------------------------------------------------------------------------
*/

Route::post('/payments/webhook', [PaymentController::class, 'webhook'])
    ->name('payments.webhook');

Route::get('/payments/callback', [PaymentController::class, 'callback'])
    ->name('payments.callback');

/*
|--------------------------------------------------------------------------
| Shared Authenticated Routes (all roles)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])
        ->name('notifications.mark-all-read');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])
        ->name('notifications.mark-read');
    Route::get('/notifications/count', [NotificationController::class, 'count'])
        ->name('notifications.count');

    // Referrals
    Route::get('/referrals', fn() => view('shared.referrals'))
        ->name('referrals.index');

    // Lease termination acknowledgement (either party)
    Route::post('/termination-requests/{terminationRequest}/acknowledge',
        [LeaseTerminationController::class, 'acknowledge'])
        ->name('termination.acknowledge');
});

/*
|--------------------------------------------------------------------------
| Landlord Routes
|--------------------------------------------------------------------------
*/

Route::prefix('landlord')
    ->middleware(['auth', 'verified', 'role:landlord'])
    ->name('landlord.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [LandlordDashboardController::class, 'index'])
            ->name('dashboard');

        // ── Profile (landlord.profile, landlord.profile.update, etc.) ────
        Route::get('/profile', [ProfileController::class, 'show'])
            ->name('profile');
        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');
        Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])
            ->name('profile.photo');
        Route::put('/profile/password', [ProfileController::class, 'changePassword'])
            ->name('profile.password');
        Route::put('/profile/bank', [ProfileController::class, 'updateBank'])
            ->name('profile.bank');

        // ── Properties ───────────────────────────────────────────────────
        Route::get('/properties/{property}/preview', [
            PropertyListingController::class, 'landlordPreview'
        ])->name('properties.preview');

        Route::resource('properties', PropertyController::class);

        Route::patch('properties/{property}/status', [PropertyController::class, 'updateStatus'])
            ->name('properties.status');

        Route::delete('properties/{property}/photos/{photo}', [PropertyController::class, 'destroyPhoto'])
            ->name('properties.photos.destroy');

        Route::patch('properties/{property}/photos/{photo}/cover', [PropertyController::class, 'setCover'])
            ->name('properties.photos.cover');

        // ── Applications ─────────────────────────────────────────────────
        Route::get('/applications', [ApplicationController::class, 'landlordIndex'])
            ->name('applications.index');
        Route::get('/applications/{application}', [ApplicationController::class, 'landlordShow'])
            ->name('applications.show');
        Route::post('/applications/{application}/approve', [ApplicationController::class, 'approve'])
            ->name('applications.approve');
        Route::post('/applications/{application}/shortlist', [ApplicationController::class, 'shortlist'])
            ->name('applications.shortlist');
        Route::post('/applications/{application}/reject', [ApplicationController::class, 'reject'])
            ->name('applications.reject');

        // ── Leases ───────────────────────────────────────────────────────
        Route::get('/leases', [LeaseController::class, 'landlordIndex'])
            ->name('leases.index');
        Route::get('/leases/{lease}', [LeaseController::class, 'landlordShow'])
            ->name('leases.show');
        Route::get('/leases/{lease}/pdf', [LeaseController::class, 'downloadPdf'])
            ->name('leases.pdf');
        Route::get('/leases/{lease}/renew', [LeaseRenewalController::class, 'create'])
            ->name('leases.renew');
        Route::post('/leases/{lease}/renew', [LeaseRenewalController::class, 'store'])
            ->name('leases.renew.store');
        Route::post('/leases/{lease}/terminate', [LeaseTerminationController::class, 'request'])
            ->name('leases.terminate');

        // ── Invoices ─────────────────────────────────────────────────────
        Route::get('/invoices', [InvoiceController::class, 'landlordIndex'])
            ->name('invoices.index');
        Route::get('/invoices/create', [InvoiceController::class, 'create'])
            ->name('invoices.create');
        Route::post('/invoices', [InvoiceController::class, 'store'])
            ->name('invoices.store');

        // ── Maintenance ──────────────────────────────────────────────────
        Route::get('/maintenance', [MaintenanceController::class, 'landlordIndex'])
            ->name('maintenance.index');
        Route::get('/maintenance/{maintenanceRequest}', [MaintenanceController::class, 'landlordShow'])
            ->name('maintenance.show');
        Route::post('/maintenance/{maintenanceRequest}/status', [MaintenanceController::class, 'updateStatus'])
            ->name('maintenance.status');

        // ── Messages ─────────────────────────────────────────────────────
        Route::get('/messages', [MessageController::class, 'landlordInbox'])
            ->name('messages.index');
        Route::get('/messages/{lease}', [MessageController::class, 'conversation'])
            ->name('messages.conversation');
        Route::post('/messages/{lease}', [MessageController::class, 'send'])
            ->name('messages.send');

        // ── Expenses ─────────────────────────────────────────────────────
        Route::get('/expenses', [ExpenseController::class, 'index'])
            ->name('expenses.index');
        Route::get('/expenses/create', [ExpenseController::class, 'create'])
            ->name('expenses.create');
        Route::post('/expenses', [ExpenseController::class, 'store'])
            ->name('expenses.store');
        Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])
            ->name('expenses.destroy');

        // ── Vacancy Calendar ─────────────────────────────────────────────
        Route::get('/properties/{property}/calendar', [
            VacancyCalendarController::class, 'landlordCalendarPage'
        ])->name('properties.calendar');
        Route::get('/properties/{property}/calendar/events', [
            VacancyCalendarController::class, 'events'
        ])->name('properties.calendar.events');

        // ── Disputes ─────────────────────────────────────────────────────
        Route::get('/disputes', [DisputeController::class, 'landlordIndex'])
            ->name('disputes.index');
        Route::post('/disputes', [DisputeController::class, 'landlordStore'])
            ->name('disputes.store');

        // ── Financial Reports ────────────────────────────────────────────
        Route::get('/reports', [FinancialReportController::class, 'index'])
            ->name('reports.index');
        Route::get('/reports/{property}', [FinancialReportController::class, 'show'])
            ->name('reports.show');

        // ── Payout & Bank Details ────────────────────────────────────────
        Route::get('/payout', [PayoutController::class, 'index'])
            ->name('payout.index');
    });

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
*/

Route::prefix('tenant')
    ->middleware(['auth', 'verified', 'role:tenant'])
    ->name('tenant.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [TenantDashboardController::class, 'index'])
            ->name('dashboard');

        // ── Profile (tenant.profile, tenant.profile.update, etc.) ────────
        Route::get('/profile', [ProfileController::class, 'show'])
            ->name('profile');
        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');
        Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])
            ->name('profile.photo');
        Route::put('/profile/password', [ProfileController::class, 'changePassword'])
            ->name('profile.password');

        // ── Applications ─────────────────────────────────────────────────
        Route::get('/applications', [ApplicationController::class, 'myApplications'])
            ->name('applications.index');
        Route::get('/applications/{application}', [ApplicationController::class, 'tenantShow'])
            ->name('applications.show');

        // ── Lease ────────────────────────────────────────────────────────
        Route::get('/lease', [LeaseController::class, 'tenantShow'])
            ->name('lease.show');
        Route::get('/lease/{lease}/pdf', [LeaseController::class, 'downloadPdf'])
            ->name('lease.pdf');
        Route::post('/lease/{lease}/terminate', [LeaseTerminationController::class, 'request'])
            ->name('lease.terminate');

        // ── Payments ─────────────────────────────────────────────────────
        Route::get('/payments', [PaymentController::class, 'history'])
            ->name('payments.history');
        Route::post('/payments/{payment}/pay', [PaymentController::class, 'pay'])
            ->name('payments.pay');
        Route::get('/payments/{payment}/receipt', [PaymentController::class, 'downloadReceipt'])
            ->name('payments.receipt');

        // ── Invoices ─────────────────────────────────────────────────────
        Route::get('/invoices', [InvoiceController::class, 'tenantIndex'])
            ->name('invoices.index');
        Route::post('/invoices/{invoice}/pay', [PaymentController::class, 'payInvoice'])
            ->name('invoices.pay');

        // ── Maintenance ──────────────────────────────────────────────────
        Route::get('/maintenance', [MaintenanceController::class, 'tenantIndex'])
            ->name('maintenance.index');
        Route::get('/maintenance/create', [MaintenanceController::class, 'create'])
            ->name('maintenance.create');
        Route::post('/maintenance', [MaintenanceController::class, 'store'])
            ->name('maintenance.store');
        Route::get('/maintenance/{maintenanceRequest}', [MaintenanceController::class, 'tenantShow'])
            ->name('maintenance.show');
        Route::post('/maintenance/{maintenanceRequest}/close', [MaintenanceController::class, 'close'])
            ->name('maintenance.close');
        Route::post('/maintenance/{maintenanceRequest}/dispute', [MaintenanceController::class, 'dispute'])
            ->name('maintenance.dispute');

        // ── Messages ─────────────────────────────────────────────────────
        Route::get('/messages', [MessageController::class, 'tenantInbox'])
            ->name('messages.inbox');
        Route::post('/messages/{lease}', [MessageController::class, 'send'])
            ->name('messages.send');

        // ── Disputes ─────────────────────────────────────────────────────
        Route::get('/disputes/create', [DisputeController::class, 'tenantCreate'])
            ->name('disputes.create');
        Route::post('/disputes', [DisputeController::class, 'tenantStore'])
            ->name('disputes.store');
    });

/*
|--------------------------------------------------------------------------
| Super Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->middleware(['auth', 'role:super_admin'])
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        // ── Profile (admin.profile, admin.profile.update, etc.) ──────────
        Route::get('/profile', [ProfileController::class, 'show'])
            ->name('profile');
        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');
        Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])
            ->name('profile.photo');
        Route::put('/profile/password', [ProfileController::class, 'changePassword'])
            ->name('profile.password');

        // ── Users ────────────────────────────────────────────────────────
        Route::get('/landlords', [AdminUserController::class, 'landlords'])
            ->name('landlords.index');
        Route::get('/landlords/{user}', [AdminUserController::class, 'show'])
            ->name('landlords.show');
        Route::get('/tenants', [AdminUserController::class, 'tenants'])
            ->name('tenants.index');
        Route::get('/tenants/{user}', [AdminUserController::class, 'show'])
            ->name('tenants.show');
        Route::post('/users/{user}/suspend', [AdminUserController::class, 'suspend'])
            ->name('users.suspend');
        Route::post('/users/{user}/ban', [AdminUserController::class, 'ban'])
            ->name('users.ban');
        Route::post('/users/{user}/reactivate', [AdminUserController::class, 'reactivate'])
            ->name('users.reactivate');

        // ── Properties ───────────────────────────────────────────────────
        Route::get('/properties', [AdminPropertyController::class, 'index'])
            ->name('properties.index');

        // ── Transactions ─────────────────────────────────────────────────
        Route::get('/transactions', [AdminTransactionController::class, 'index'])
            ->name('transactions.index');

        // ── Disputes ─────────────────────────────────────────────────────
        Route::get('/disputes', [AdminDisputeController::class, 'index'])
            ->name('disputes.index');
        Route::get('/disputes/{dispute}', [AdminDisputeController::class, 'show'])
            ->name('disputes.show');
        Route::post('/disputes/{dispute}/review', [AdminDisputeController::class, 'markReview'])
            ->name('disputes.review');
        Route::post('/disputes/{dispute}/resolve', [AdminDisputeController::class, 'resolve'])
            ->name('disputes.resolve');
        Route::post('/disputes/{dispute}/close', [AdminDisputeController::class, 'close'])
            ->name('disputes.close');

        // ── Announcements ────────────────────────────────────────────────
        Route::get('/announcements', [AdminAnnouncementController::class, 'index'])
            ->name('announcements.index');
        Route::get('/announcements/create', [AdminAnnouncementController::class, 'create'])
            ->name('announcements.create');
        Route::post('/announcements', [AdminAnnouncementController::class, 'store'])
            ->name('announcements.store');

        // ── Settings ─────────────────────────────────────────────────────
        Route::get('/settings', [AdminSettingsController::class, 'index'])
            ->name('settings.index');
        Route::put('/settings', [AdminSettingsController::class, 'update'])
            ->name('settings.update');

        // ── Amenities ────────────────────────────────────────────────────
        Route::get('/amenities', [AdminAmenityController::class, 'index'])
            ->name('amenities.index');
        Route::post('/amenities', [AdminAmenityController::class, 'store'])
            ->name('amenities.store');
        Route::put('/amenities/{amenity}', [AdminAmenityController::class, 'update'])
            ->name('amenities.update');
        Route::patch('/amenities/{amenity}', [AdminAmenityController::class, 'toggle'])
            ->name('amenities.toggle');
        Route::delete('/amenities/{amenity}', [AdminAmenityController::class, 'destroy'])
            ->name('amenities.destroy');
    });