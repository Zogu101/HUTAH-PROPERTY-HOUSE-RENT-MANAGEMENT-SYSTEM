<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * RoleMiddleware
 *
 * This middleware protects routes by checking the logged-in user's role.
 * It runs on every request to a protected route BEFORE the controller is reached.
 *
 * How it works:
 *   1. If the user is not logged in → redirect to /login
 *   2. If the user is logged in but has the wrong role → redirect to their
 *      own dashboard with a friendly message (NOT a raw 403 error page)
 *   3. If the role matches → let the request through to the controller
 *
 * CHANGE FROM ORIGINAL:
 *   Before — wrong role triggered abort(403) which showed a raw error page.
 *            This was a bad experience when a landlord logged in from a
 *            property page and got sent to /apply by redirect()->intended().
 *
 *   After  — wrong role redirects to the user's own dashboard with a clear
 *            message explaining why they can't access that page.
 *
 * Usage on routes:
 *   ->middleware('role:landlord')
 *   ->middleware('role:tenant')
 *   ->middleware('role:super_admin')
 */
class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Request  $request   — The incoming HTTP request
     * @param  Closure  $next      — The next middleware/controller in the pipeline
     * @param  string   $role      — The required role passed from the route definition
     */
    public function handle(Request $request, Closure $next, string $role): mixed
    {
        // Step 1: Make sure someone is actually logged in.
        // If not, redirect them to the login page.
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Step 2: Get the currently authenticated user from the session.
        $user = Auth::user();

        // Step 3: Account health check — suspended or banned users get blocked.
        // We check this BEFORE the role check so banned users of any role
        // are always caught and logged out, regardless of what route they hit.
        if (!$user->is_active || $user->is_banned) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => 'Your account has been suspended. Please contact support.']);
        }

        // Step 4: Check if the user's role matches the required role for this route.
        if ($user->role !== $role) {
            /*
            | CHANGE FROM ORIGINAL:
            |   Before — abort(403) showed a raw "Forbidden" error page.
            |
            |   After  — we redirect the user to THEIR OWN dashboard with a
            |            friendly flash message explaining what happened.
            |
            | This handles the key scenario:
            |   A landlord logs in from a property page → redirect()->intended()
            |   sends them to /properties/{id}/apply → role:tenant fires →
            |   instead of a 403 page, they land on their own dashboard
            |   with a message: "Only tenants can apply for properties."
            |
            | We also clear url.intended here so the stale property URL
            | doesn't persist in the session for future requests.
            */
            $request->session()->forget('url.intended');

            $dashboardRoute = match($user->role) {
                'super_admin' => 'admin.dashboard',
                'landlord'    => 'landlord.dashboard',
                'tenant'      => 'tenant.dashboard',
                default       => 'landlord.dashboard',
            };

            return redirect()->route($dashboardRoute)
                ->with('warning', 'That page is not available for your account type.');
        }

        // Step 5: Everything checks out — let the request continue.
        return $next($request);
    }
}