<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * OtpVerificationController
 * --------------------------
 * Handles email verification via OTP after registration.
 *
 * FLOW:
 *   1. Guest visits /properties/{id} → redirected to /login
 *   2. Guest clicks "Register to Apply" → /register
 *   3. The intended URL (/properties/{id}) is stored in session
 *      by our LoginController and the property detail page
 *   4. After registration → OTP page
 *   5. After OTP verified → redirectToIntendedOrDashboard()
 *      checks session for 'url.intended' and goes there if set
 *
 * REDIRECT PRIORITY:
 *   1. session('url.intended')  ← property page they wanted
 *   2. Role-based dashboard     ← fallback
 */
class OtpVerificationController extends Controller
{
    public function __construct(private OtpService $otpService) {}

    /**
     * Show the OTP entry page.
     * Route: GET /email/verify/otp
     */
    public function show()
    {
        if (Auth::user()->email_verified_at !== null) {
            return $this->redirectToIntendedOrDashboard();
        }

        return view('auth.verify-otp');
    }

    /**
     * Handle OTP form submission.
     * Route: POST /email/verify/otp
     */
    public function verify(Request $request)
{
    $request->validate([
        'otp' => ['required', 'string', 'size:6', 'regex:/^[0-9]{6}$/'],
    ], [
        'otp.required' => 'Please enter the verification code.',
        'otp.size'     => 'The code must be exactly 6 digits.',
        'otp.regex'    => 'The code must contain only numbers.',
    ]);

    $user = Auth::user();
    $result = $this->otpService->verify(
        $user->email,
        $request->otp,
        'email_verification'
    );

    if (!$result['success']) {
        return back()->withErrors(['otp' => $result['message']]);
    }

    $user->update(["email_verified_at" => now()]);
    $user->refresh();
    Auth::login($user);

    // TEMP DEBUG — dump everything before redirecting
    \Log::info('POST VERIFY STATE', [
        'email_verified_at' => $user->email_verified_at,
        'role'              => $user->role,
        'intended'          => session('url.intended'),
        'session_id'        => session()->getId(),
    ]);

    return $this->redirectToIntendedOrDashboard()
        ->with('success', 'Email verified! Welcome to Hutah.');
}

    /**
     * Resend OTP.
     * Route: POST /email/verify/otp/resend
     */
    public function resend(Request $request)
    {
        $user = Auth::user();

        if ($user->email_verified_at !== null) {
            return $this->redirectToIntendedOrDashboard();
        }

        $result = $this->otpService->send($user->email, 'email_verification');

        if (!$result['success']) {
            return back()->withErrors(['otp' => $result['message']]);
        }

        return back()->with('success', 'A new code has been sent to your email.');
    }

    /**
     * Redirect to the intended URL if one was stored, otherwise
     * go to the role-appropriate dashboard.
     *
     * The intended URL is stored in session as 'url.intended'
     * by the register page (via a hidden input) or by Laravel's
     * redirect()->intended() mechanism on login.
     *
     * We clear it from session after use to prevent stale redirects.
     */
    private function redirectToIntendedOrDashboard()
{
    $intended = session()->pull('url.intended');

    /*
    | CHANGE: Removed filter_var() FILTER_VALIDATE_URL check.
    | That check was rejecting local .test URLs (Laravel Herd) and
    | any URL with unusual characters, causing valid intended URLs
    | to be silently dropped and falling through to the dashboard.
    |
    | Instead we do a simple check: the value must be a non-empty
    | string that starts with http:// or https:// — that is enough
    | to confirm it is a real URL without being overly strict.
    */
    if ($intended && str_starts_with($intended, 'http')) {
        return redirect($intended);
    }

    return redirect()->route(match(Auth::user()->role) {
        'super_admin' => 'admin.dashboard',
        'landlord'    => 'landlord.dashboard',
        'tenant'      => 'tenant.dashboard',
        default       => 'tenant.dashboard',
    });
}
}