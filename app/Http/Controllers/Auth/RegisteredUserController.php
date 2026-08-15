<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Services\OtpService;
use App\Services\ReferralService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/**
 * RegisteredUserController
 * -------------------------
 * Handles new user registration for Landlords and Tenants.
 * Super Admin is created via seeder — NOT through this controller.
 *
 * FLOW:
 *   1. Show registration form (create method)
 *   2. Validate input via RegisterRequest
 *   3. Create user account with hashed password
 *   4. Generate unique referral code via ReferralService
 *   5. Track referral if a referral code was used (via ReferralService)
 *   6. Log the user in
 *   7. Send OTP to the user's email for verification
 *   8. Redirect to OTP verification page
 */
class RegisteredUserController extends Controller
{
    /**
     * Show the registration form.
     * Route: GET /register
     *
     * CHANGE: We now pass a $lockRole variable to the view.
     * When a guest arrives from a property page (via ?context=apply),
     * the role field is locked to 'tenant' so they cannot accidentally
     * register as a landlord and then be unable to apply.
     *
     * The 'context' and 'property' query params are set by the
     * "Register to Apply" link in properties/show.blade.php.
     */
    public function create(): View
    {
        /*
        | If the URL has ?context=apply, the guest came from a property page.
        | We lock the role selector to 'tenant' in the view.
        |
        | Examples:
        |   /register                        → shows both role options (normal)
        |   /register?context=apply          → locks role to tenant
        */
        $lockRole = request()->query('context') === 'apply';

        return view('auth.register', compact('lockRole'));
    }

    /**
     * Handle the registration form submission.
     * Route: POST /register
     *
     * The RegisterRequest class handles ALL validation automatically.
     * If validation fails, Laravel redirects back with errors — we never
     * reach the code below.
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        /*
        |----------------------------------------------------------------------
        | Step 1 — Create the User
        |----------------------------------------------------------------------
        | Hash::make() is called on the password explicitly for clarity.
        |
        | CHANGE FROM ORIGINAL:
        |   Removed 'referral_code' and 'referred_by' from User::create().
        |   These are now handled entirely by ReferralService below.
        |   This avoids the conflict where two systems were both trying to
        |   set the referral code — the inline generateUniqueReferralCode()
        |   AND ReferralService::generateCode() running one after the other,
        |   with ReferralService overwriting the inline value anyway.
        |
        |   Using only ReferralService keeps all referral logic in one place.
        */
        $user = User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'phone'     => $request->phone,
            'password'  => Hash::make($request->password),
            'role'      => $request->role,
            'is_active' => true,
            'is_banned' => false,
        ]);

        /*
        |----------------------------------------------------------------------
        | Step 2 — Handle Referral via ReferralService
        |----------------------------------------------------------------------
        | ReferralService does two things:
        |   a) generateCode() — creates a unique referral code for the new user
        |   b) processReferral() — if they signed up with someone's code,
        |      links them and creates the Referral record with status 'pending'
        |
        | CHANGE FROM ORIGINAL:
        |   The original code had THREE separate referral blocks:
        |     1. Inline referral_code in User::create()
        |     2. $referralService->generateCode() overwriting block 1
        |     3. Manual Referral::create() duplicating what processReferral() does
        |
        |   Now we have ONE clean block using only ReferralService.
        |   The manual Referral::create() block has been removed because
        |   processReferral() already handles creating that record.
        */
        $referralService = app(ReferralService::class);

        // Generate and assign a unique referral code for this new user
        $user->update(['referral_code' => $referralService->generateCode()]);

        // If they registered with someone else's referral code, process the link
        if ($request->filled('referral_code')) {
            $referralService->processReferral($user, $request->referral_code);
        }

        /*
        |----------------------------------------------------------------------
        | Step 3 — Log the User In
        |----------------------------------------------------------------------
        | We log them in immediately, but they cannot access protected routes
        | until their email is verified — the 'verified' middleware blocks them
        | and redirects them to the OTP verification page.
        */
        Auth::login($user);

        /*
        |----------------------------------------------------------------------
        | Step 4 — Send OTP for Email Verification
        |----------------------------------------------------------------------
        | We use OtpService instead of Laravel's default verification link.
        | The OTP is sent to the user's email immediately after registration.
        |
        | OtpService::send() now has a try/catch internally — if the email
        | fails, it returns ['success' => false] with a friendly message
        | instead of throwing a 500 error.
        */
        $otpService = new OtpService();
        $result = $otpService->send($user->email, 'email_verification');

        if (!$result['success']) {
            /*
            | Mail failed — user is already logged in and the account exists.
            | Send them to the OTP page anyway with an error message so they
            | can use the Resend button to try again.
            */
            return redirect()->route('verification.otp.notice')
                ->with('error', $result['message']);
        }

        return redirect()->route('verification.otp.notice')
            ->with('success', 'Account created! Please check your email for your 6-digit verification code.');
    }
}