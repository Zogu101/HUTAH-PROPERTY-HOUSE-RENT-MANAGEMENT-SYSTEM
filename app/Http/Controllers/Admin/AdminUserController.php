<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * AdminUserController
 * --------------------
 * Manages user accounts for the Super Admin.
 * Handles both landlords and tenants with the same controller —
 * the $role parameter determines which list is shown.
 *
 * ACTIONS:
 *   index()      → List all landlords or tenants with filters
 *   show()       → View a single user's full profile + activity
 *   suspend()    → Set is_active = false (temporary restriction)
 *   ban()        → Set is_banned = true (permanent ban)
 *   reactivate() → Restore is_active = true + is_banned = false
 */
class AdminUserController extends Controller
{
    /*
    |==========================================================================
    | LANDLORDS LIST
    |==========================================================================
    */

    /**
     * Route: GET /admin/landlords
     */
    public function landlords(Request $request)
    {
        $query = User::where('role', 'landlord')
            ->withCount(['properties', 'landlordLeases']);

        // Search by name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(fn($q) =>
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
            );
        }

        // Filter by account status
        if ($request->filled('status')) {
            match($request->status) {
                'active'    => $query->where('is_active', true)->where('is_banned', false),
                'suspended' => $query->where('is_active', false),
                'banned'    => $query->where('is_banned', true),
                default     => null,
            };
        }

        $users = $query->latest()->paginate(15);

        return view('admin.users.landlords', compact('users'));
    }

    /*
    |==========================================================================
    | TENANTS LIST
    |==========================================================================
    */

    /**
     * Route: GET /admin/tenants
     */
    public function tenants(Request $request)
    {
        $query = User::where('role', 'tenant')
            ->withCount(['applications', 'tenantLeases']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(fn($q) =>
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
            );
        }

        if ($request->filled('status')) {
            match($request->status) {
                'active'    => $query->where('is_active', true)->where('is_banned', false),
                'suspended' => $query->where('is_active', false),
                'banned'    => $query->where('is_banned', true),
                default     => null,
            };
        }

        $users = $query->latest()->paginate(15);

        return view('admin.users.tenants', compact('users'));
    }

    /*
    |==========================================================================
    | SHOW — Single User Profile
    |==========================================================================
    */

    /**
     * Route: GET /admin/landlords/{user} or /admin/tenants/{user}
     */
    public function show(User $user)
    {
        /*
        | Load all relevant activity depending on role.
        */
        if ($user->isLandlord()) {
            $user->load([
                'properties',
                'landlordLeases.tenant',
            ]);
            $recentActivity = $user->properties()->latest()->take(5)->get();
            return view('admin.users.show', compact('user', 'recentActivity'));
        }

        // Tenant
        $user->load([
            'applications.property',
            'tenantLeases.property',
        ]);
        $recentActivity = $user->applications()->with('property')->latest()->take(5)->get();
        return view('admin.users.show', compact('user', 'recentActivity'));
    }

    /*
    |==========================================================================
    | SUSPEND — Temporary account restriction
    |==========================================================================
    */

    /**
     * Suspend a user account (temporary — is_active = false).
     * Suspended users cannot log in until reactivated.
     * Route: POST /admin/users/{user}/suspend
     */
    public function suspend(Request $request, User $user)
    {
        /*
        | Never suspend the Super Admin.
        */
        if ($user->isAdmin()) {
            return back()->with('error', 'Cannot suspend an admin account.');
        }

        $request->validate([
            'reason' => ['nullable', 'string', 'max:300'],
        ]);

        $user->update(['is_active' => false]);

        return back()->with('success',
            "{$user->name}'s account has been suspended."
        );
    }

    /*
    |==========================================================================
    | BAN — Permanent ban
    |==========================================================================
    */

    /**
     * Permanently ban a user account (is_banned = true).
     * Banned users cannot log in and see a banned message.
     * Route: POST /admin/users/{user}/ban
     */
    public function ban(Request $request, User $user)
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Cannot ban an admin account.');
        }

        $request->validate([
            'reason' => ['required', 'string', 'max:300'],
        ], [
            'reason.required' => 'Please provide a reason for the ban.',
        ]);

        $user->update([
            'is_banned'  => true,
            'is_active'  => false,
        ]);

        return back()->with('success',
            "{$user->name}'s account has been permanently banned."
        );
    }

    /*
    |==========================================================================
    | REACTIVATE — Restore account
    |==========================================================================
    */

    /**
     * Reactivate a suspended or banned account.
     * Route: POST /admin/users/{user}/reactivate
     */
    public function reactivate(User $user)
    {
        $user->update([
            'is_active' => true,
            'is_banned' => false,
        ]);

        return back()->with('success',
            "{$user->name}'s account has been reactivated."
        );
    }
}