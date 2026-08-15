<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * AuthenticatedSessionController
 * --------------------------------
 * Handles login and logout for all user roles.
 *
 * FLOW:
 *   1. Show login form (create method)
 *   2. Validate credentials via LoginRequest (Breeze's built-in request)
 *      → Handles rate limiting (5 attempts / 10 minutes) automatically
 *   3. Check account status (suspended / banned)
 *   4. Redirect to the correct dashboard based on role
 *
 * SECURITY NOTES:
 *   - Rate limiting is handled by Laravel's built-in LoginRequest
 *   - We always show a generic error — never reveal if email or password failed
 *   - Suspended/banned users are force-logged-out immediately
 */
class AuthenticatedSessionController extends Controller
{
    /**
     * Show the login form.
     * Route: GET /login
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle the login form submission.
     * Route: POST /login
     *
     * LoginRequest (Breeze built-in) handles:
     *   ✓ Email + password validation
     *   ✓ Rate limiting — 5 failed attempts locks for 15 minutes
     *   ✓ Remember Me functionality (30 day session)
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        /*
        |----------------------------------------------------------------------
        | Step 1 — Authenticate the user
        |----------------------------------------------------------------------
        | $request->authenticate() is Breeze's built-in method.
        | It checks credentials and throws a ValidationException if wrong,
        | which automatically redirects back with the generic error message:
        | "These credentials do not match our records."
        |
        | We never reveal WHETHER it was the email or password that failed.
        | This prevents attackers from knowing which emails are registered.
        */
        $request->authenticate();

        /*
        |----------------------------------------------------------------------
        | Step 2 — Regenerate the session
        |----------------------------------------------------------------------
        | Always regenerate the session ID after login to prevent
        | session fixation attacks — a security best practice.
        */
        $request->session()->regenerate();

        /*
        |----------------------------------------------------------------------
        | Step 3 — Check account health AFTER authentication
        |----------------------------------------------------------------------
        | We check AFTER authentication so we do not reveal whether an
        | account exists. If we checked before auth, an attacker could
        | learn "this email exists but is banned" — information leak.
        */
        $user = Auth::user();

        if ($user->is_banned) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Your account has been permanently banned. Please contact support.',
                ]);
        }

        if (!$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Your account has been suspended. Please contact support for assistance.',
                ]);
        }

        /*
        |----------------------------------------------------------------------
        | Step 4 — Determine the correct dashboard route for this user
        |----------------------------------------------------------------------
        */
        $dashboardRoute = match($user->role) {
            'super_admin' => route('admin.dashboard'),
            'landlord'    => route('landlord.dashboard'),
            'tenant'      => route('tenant.dashboard'),
            default       => route('landlord.dashboard'),
        };

        /*
        |----------------------------------------------------------------------
        | Step 5 — Role-aware intended redirect
        |----------------------------------------------------------------------
        | CHANGE FROM ORIGINAL:
        |   Before — redirect()->intended($dashboardRoute) was called directly.
        |            This would send a landlord or admin to url.intended even
        |            if that URL was a tenant-only page (like /apply), causing
        |            them to hit the RoleMiddleware and see a 403 error page.
        |
        |   After  — We check if url.intended exists AND whether the logged-in
        |            user is actually a tenant before honouring it.
        |
        |            - If the user IS a tenant → honour url.intended as normal
        |              so they return to the property page they came from.
        |
        |            - If the user is NOT a tenant (landlord / admin) → clear
        |              url.intended and send them straight to their own dashboard
        |              with no error. They just land where they belong.
        |
        | This cleanly handles the scenario where a landlord clicks
        | "Sign in" from the property detail page, logs in, and should
        | land on their landlord dashboard — not hit a 403 on /apply.
        */
        $intended = $request->session()->get('url.intended');

        if ($intended && $user->isTenant()) {
            /*
            | Tenant with an intended URL — let redirect()->intended() handle
            | it naturally. It will send them to the property apply page.
            */
            return redirect()->intended($dashboardRoute);
        }

        /*
        | Non-tenant (landlord / admin) OR no intended URL — clear any stale
        | intended URL and go straight to their own dashboard.
        */
        $request->session()->forget('url.intended');

        return redirect($dashboardRoute);
    }

    /**
     * Handle logout.
     * Route: POST /logout
     *
     * We invalidate the session and regenerate the CSRF token
     * to prevent session reuse after logout.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        // Invalidate the entire session — clears all session data
        $request->session()->invalidate();

        /*
        | Regenerate the CSRF token to prevent CSRF attacks after logout.
        | Without this, a stale form could still submit with the old token.
        */
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'You have been logged out successfully.');
    }
}