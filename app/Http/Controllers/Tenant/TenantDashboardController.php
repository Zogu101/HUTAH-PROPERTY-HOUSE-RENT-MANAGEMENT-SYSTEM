<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\RentalApplication;
use App\Models\Lease;
use App\Models\RentPayment;
use App\Models\MaintenanceRequest;
use Illuminate\Support\Facades\Auth;

/**
 * TenantDashboardController
 * --------------------------
 * Loads all data needed for the tenant's dashboard overview page.
 *
 * Data passed to the view:
 *   $stats             → Summary counts (applications, lease status, payments)
 *   $activeLease       → The tenant's current active lease (if any)
 *   $nextPayment       → The next unpaid rent payment (if any)
 *   $recentApplications → Last 5 applications submitted by this tenant
 *   $recentMaintenance  → Last 5 maintenance requests for their active lease
 *   $paymentHistory    → Last 5 paid rent payments
 */
class TenantDashboardController extends Controller
{
    public function index()
    {
        $tenantId = Auth::id();

        /*
        |----------------------------------------------------------------------
        | ACTIVE LEASE
        |----------------------------------------------------------------------
        | A tenant can only have ONE active lease at a time.
        | We load it with the property and landlord relationships
        | so we can show property details and landlord contact on the dashboard.
        */
        $activeLease = Lease::where('tenant_id', $tenantId)
            ->where('status', 'active')
            ->with(['property.photos', 'landlord'])
            ->first();

        /*
        |----------------------------------------------------------------------
        | NEXT RENT PAYMENT DUE
        |----------------------------------------------------------------------
        | Find the next unpaid or overdue payment for the active lease.
        | Ordered by due_date ascending so we always get the most urgent one.
        */
        $nextPayment = null;

        if ($activeLease) {
            $nextPayment = RentPayment::where('lease_id', $activeLease->id)
                ->whereIn('status', ['unpaid', 'overdue'])
                ->orderBy('due_date', 'asc')
                ->first();
        }

        /*
        |----------------------------------------------------------------------
        | STATS — Summary counts for the stat cards
        |----------------------------------------------------------------------
        */

        // Total applications submitted by this tenant
        $totalApplications = RentalApplication::where('tenant_id', $tenantId)->count();

        // Pending applications (still waiting for landlord response)
        $pendingApplications = RentalApplication::where('tenant_id', $tenantId)
            ->whereIn('status', ['pending', 'shortlisted'])
            ->count();

        // Total rent payments made (paid status)
        $totalPaid = RentPayment::where('tenant_id', $tenantId)
            ->where('status', 'paid')
            ->count();

        // Total amount paid across all payments
        $totalAmountPaid = RentPayment::where('tenant_id', $tenantId)
            ->where('status', 'paid')
            ->sum('amount_paid');

        // Open maintenance requests for active lease
        $openMaintenance = 0;
        if ($activeLease) {
            $openMaintenance = MaintenanceRequest::where('lease_id', $activeLease->id)
                ->whereNotIn('status', ['resolved', 'closed'])
                ->count();
        }

        $stats = [
            'total_applications'  => $totalApplications,
            'pending_applications' => $pendingApplications,
            'total_paid'          => $totalPaid,
            'total_amount_paid'   => $totalAmountPaid,
            'open_maintenance'    => $openMaintenance,
            'has_active_lease'    => $activeLease !== null,
        ];

        /*
        |----------------------------------------------------------------------
        | RECENT APPLICATIONS
        |----------------------------------------------------------------------
        | Last 5 applications with their property cover photo.
        | Shown in the "Recent Activity" section on the dashboard.
        */
        $recentApplications = RentalApplication::where('tenant_id', $tenantId)
            ->with(['property.photos'])
            ->latest()
            ->take(5)
            ->get();

        /*
        |----------------------------------------------------------------------
        | RECENT MAINTENANCE REQUESTS
        |----------------------------------------------------------------------
        | Only relevant if tenant has an active lease.
        */
        $recentMaintenance = collect();

        if ($activeLease) {
            $recentMaintenance = MaintenanceRequest::where('lease_id', $activeLease->id)
                ->latest()
                ->take(5)
                ->get();
        }

        /*
        |----------------------------------------------------------------------
        | PAYMENT HISTORY — Last 5 paid payments
        |----------------------------------------------------------------------
        */
        $paymentHistory = RentPayment::where('tenant_id', $tenantId)
            ->where('status', 'paid')
            ->orderBy('paid_at', 'desc')
            ->take(5)
            ->get();

        return view('tenant.dashboard', compact(
            'stats',
            'activeLease',
            'nextPayment',
            'recentApplications',
            'recentMaintenance',
            'paymentHistory'
        ));
    }
}