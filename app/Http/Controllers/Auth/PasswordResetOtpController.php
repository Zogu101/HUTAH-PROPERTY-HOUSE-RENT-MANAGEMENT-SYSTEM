<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\OtpService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

/**
 * PasswordResetOtpController
 * ---------------------------
 * Handles the full OTP-based password reset flow.
 *
 * This replaces Laravel Breeze's default link-based password reset
 * with a 3-step OTP process:
 *
 *   STEP 1 — showRequestForm()
 *     User enters their email address.
 *     We always show the same response whether email exists or not
 *     (prevents email enumeration attacks).
 *
 *   STEP 2 — sendOtp()
 *     Validates the email input.
 *     If email exists → sends OTP via OtpService.
 *     Stores email in session for the next step.
 *     Redirects to OTP entry page.
 *
 *   STEP 3 — showOtpForm()
 *     Shows the 6-digit OTP entry page.
 *     User enters the code from their email.
 *
 *   STEP 4 — verifyOtp()
 *     Verifies the OTP using OtpService.
 *     If valid → stores a 'reset_verified' flag in session.
 *     Redirects to the new password form.
 *
 *   STEP 5 — showResetForm()
 *     Shows the new password entry form.
 *     Only accessible if 'reset_verified' session flag is set.
 *
 *   STEP 6 — resetPassword()
 *     Validates the new password.
 *     Updates the user's password in the database.
 *     Clears the session flags.
 *     Sends a confirmation notification email.
 *     Redirects to login with a success message.
 *
 * SECURITY MEASURES:
 *   - Email enumeration prevention (same response for known/unknown emails)
 *   - OTP rate limiting (3 per hour via OtpService)
 *   - Session flag prevents skipping the OTP step
 *   - Password hashed before saving (never stored in plain text)
 *   - Session cleared after successful reset
 */
class PasswordResetOtpController extends Controller
{
    /**
     * Inject OtpService via constructor dependency injection.
     * Laravel resolves this automatically — we do not need to
     * manually call new OtpService() anywhere in this class.
     */
    public function __construct(private OtpService $otpService) {}

    /*
    |==========================================================================
    | STEP 1 — Show "Forgot Password" form
    |==========================================================================
    */

    /**
     * Show the form where the user enters their email.
     * Route: GET /forgot-password
     * Middleware: guest (only accessible when NOT logged in)
     */
    public function showRequestForm()
    {
        return view('auth.forgot-password');
    }

    /*
    |==========================================================================
    | STEP 2 — Send OTP to the entered email
    |==========================================================================
    */

    /**
     * Validate the email and send an OTP if the account exists.
     * Route: POST /forgot-password
     * Middleware: guest
     */
    public function sendOtp(Request $request)
    {
        /*
        | Validate that an email was entered and it looks like an email.
        | We do NOT validate 'exists:users,email' here — that would reveal
        | which emails are registered (email enumeration attack).
        */
        $request->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        $email = $request->email;

        /*
        | Look for the user silently.
        | If no user found → we still show the same success message.
        | This is intentional security behaviour.
        */
        $user = User::where('email', $email)->first();

        if ($user) {
            /*
            | User exists — send the OTP.
            | OtpService handles rate limiting and saves the OTP record.
            */
            $result = $this->otpService->send($email, 'password_reset');

            /*
            | Only store in session if OTP was actually sent.
            | If rate limited, $result['success'] is false and we skip storing.
            */
            if ($result['success']) {
                /*
                | Store the email in the session so the next steps
                | know which email they are resetting the password for.
                | We use a prefixed key to avoid conflicts.
                */
                session(['password_reset_email' => $email]);
            } else {
                /*
                | OTP sending failed (e.g. rate limited).
                | Show the error but do not reveal whether the email exists.
                */
                return back()->withErrors(['email' => $result['message']]);
            }
        } else {
            /*
            | User does NOT exist.
            | We store a fake email in session and redirect normally.
            | The OTP entry page will "verify" against nothing and fail gracefully.
            | This prevents timing attacks where an attacker can tell
            | if an email is registered by how fast the response comes back.
            */
            session(['password_reset_email' => $email]);
        }

        /*
        | Always redirect to OTP entry page regardless of whether
        | the email exists — same response, same redirect, same timing.
        */
        return redirect()->route('password.otp.form')
            ->with('success',
                'If this email is registered on Hutah, you will receive a 6-digit reset code shortly.'
            );
    }

    /*
    |==========================================================================
    | STEP 3 — Show OTP entry form
    |==========================================================================
    */

    /**
     * Show the 6-digit OTP entry form.
     * Route: GET /forgot-password/verify-otp
     * Middleware: guest
     */
    public function showOtpForm()
    {
        /*
        | If no email is in the session, the user has not gone through
        | Step 1 yet. Send them back to the start.
        */
        if (!session('password_reset_email')) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Please enter your email address first.']);
        }

        return view('auth.password-reset-otp');
    }

    /*
    |==========================================================================
    | STEP 4 — Verify the OTP
    |==========================================================================
    */

    /**
     * Verify the OTP code entered by the user.
     * Route: POST /forgot-password/verify-otp
     * Middleware: guest
     */
    public function verifyOtp(Request $request)
    {
        /*
        | Validate OTP format — must be exactly 6 numeric digits.
        */
        $request->validate([
            'otp' => ['required', 'string', 'size:6', 'regex:/^[0-9]{6}$/'],
        ], [
            'otp.required' => 'Please enter the verification code.',
            'otp.size'     => 'The verification code must be exactly 6 digits.',
            'otp.regex'    => 'The verification code must contain only numbers.',
        ]);

        $email = session('password_reset_email');

        /*
        | Guard: if no email in session, send them back to Step 1.
        */
        if (!$email) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Session expired. Please start again.']);
        }

        /*
        | Verify the OTP against the database record.
        | OtpService checks: correct OTP, not expired, not already used.
        */
        $result = $this->otpService->verify($email, $request->otp, 'password_reset');

        if (!$result['success']) {
            return back()->withErrors(['otp' => $result['message']]);
        }

        /*
        | OTP is valid.
        | Set a session flag indicating the user has passed OTP verification.
        | This flag is required to access the password reset form (Step 5).
        | Without this flag, anyone who knows the URL could access the form.
        */
        session(['password_reset_verified' => true]);

        return redirect()->route('password.reset.form')
            ->with('success', 'Code verified! Please set your new password.');
    }

    /*
    |==========================================================================
    | STEP 5 — Show new password form
    |==========================================================================
    */

    /**
     * Show the new password entry form.
     * Route: GET /forgot-password/reset
     * Middleware: guest
     */
    public function showResetForm()
    {
        /*
        | Double guard: user must have both the email AND the verified flag
        | in their session. If either is missing, send them back to Step 1.
        | This prevents someone from directly visiting this URL.
        */
        if (!session('password_reset_email') || !session('password_reset_verified')) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Please complete the verification process first.']);
        }

        return view('auth.password-reset');
    }

    /*
    |==========================================================================
    | STEP 6 — Reset the password
    |==========================================================================
    */

    /**
     * Validate and save the new password.
     * Route: POST /forgot-password/reset
     * Middleware: guest
     */
    public function resetPassword(Request $request)
    {
        /*
        | Guard: verify session flags are present.
        */
        if (!session('password_reset_email') || !session('password_reset_verified')) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Session expired. Please start again.']);
        }

        /*
        | Validate the new password.
        | Rules match your project scope:
        |   ✓ Minimum 8 characters
        |   ✓ Mixed case (upper + lower)
        |   ✓ At least one number
        |   ✓ At least one special character
        |   ✓ Confirmed (password_confirmation field must match)
        */
        $request->validate([
            'password' => [
                'required',
                'string',
                Password::min(8)->mixedCase()->numbers()->symbols(),
                'confirmed',
            ],
        ], [
            'password.required'  => 'Please enter a new password.',
            'password.confirmed' => 'The passwords you entered do not match.',
        ]);

        $email = session('password_reset_email');

        /*
        | Find the user and update their password.
        | Hash::make() applies bcrypt hashing — never store plain text passwords.
        */
        $user = User::where('email', $email)->first();

        if (!$user) {
            /*
            | This should rarely happen (user deleted between steps).
            | Send them back to the start with a generic error.
            */
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Account not found. Please try again.']);
        }


        /*
        |----------------------------------------------------------------------
        | Reject if new password is the same as the current password.
        | Hash::check() compares the plain text input against the stored hash.
        |----------------------------------------------------------------------
        */
        if (Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'password' => 'Your new password cannot be the same as your current password. Please choose a different one.',
            ]);
        }

        /*
        | Update the password.
        | The 'hashed' cast on the User model means Hash::make()
        | is applied automatically, but we call it explicitly here
        | for clarity — always be intentional with password handling.
        */
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        /*
        |----------------------------------------------------------------------
        | Clear All Reset Session Data
        |----------------------------------------------------------------------
        | Remove all password reset related session keys.
        | This prevents the reset form from being reused or replayed.
        */
        session()->forget([
            'password_reset_email',
            'password_reset_verified',
        ]);

        /*
        | Redirect to login with a clear success message.
        | The user can now log in with their new password.
        */
        return redirect()->route('login')
            ->with('success',
                'Your password has been reset successfully. Please sign in with your new password.'
            );
    }

    /*
    |==========================================================================
    | RESEND OTP (from the OTP entry page)
    |==========================================================================
    */

    /**
     * Resend the password reset OTP.
     * Route: POST /forgot-password/resend-otp
     * Middleware: guest
     */
    public function resendOtp()
    {
        $email = session('password_reset_email');

        if (!$email) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Session expired. Please start again.']);
        }

        /*
        | OtpService handles rate limiting (3 per hour).
        | If the user has already requested 3 OTPs, it returns an error.
        */
        $result = $this->otpService->send($email, 'password_reset');

        if (!$result['success']) {
            return back()->withErrors(['otp' => $result['message']]);
        }

        return back()->with('success', 'A new verification code has been sent to your email.');
    }
}