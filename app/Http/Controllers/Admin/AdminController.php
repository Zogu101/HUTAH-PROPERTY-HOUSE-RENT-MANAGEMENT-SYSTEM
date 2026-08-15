<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Property;
use App\Models\Lease;
use App\Models\RentPayment;
use App\Models\RentalApplication;
use App\Models\MaintenanceRequest;
use App\Models\Dispute;
use Carbon\Carbon;

/**
 * AdminController
 * ----------------
 * Loads platform-wide statistics for the Super Admin dashboard.
 *
 * This is the command center — the admin sees everything:
 * total users, total revenue, properties, active leases,
 * recent activity, and chart data for the last 6 months.
 */
class AdminController extends Controller
{
    public function dashboard()
    {
        /*
        |----------------------------------------------------------------------
        | PLATFORM-WIDE STAT CARDS
        |----------------------------------------------------------------------
        */

        // Total registered users by role
        $totalLandlords = User::where('role', 'landlord')->count();
        $totalTenants   = User::where('role', 'tenant')->count();

        // Active users (not banned, is_active = true)
        $activeLandlords = User::where('role', 'landlord')
            ->where('is_active', true)
            ->where('is_banned', false)
            ->count();

        $activeTenants = User::where('role', 'tenant')
            ->where('is_active', true)
            ->where('is_banned', false)
            ->count();

        // Property counts
        $totalProperties     = Property::count();
        $availableProperties = Property::where('status', 'available')->count();
        $occupiedProperties  = Property::where('status', 'occupied')->count();

        // Active leases
        $activeLeases = Lease::where('status', 'active')->count();

        // Platform revenue (all-time sum of amount_paid)
        $totalRevenue = RentPayment::where('status', 'paid')->sum('amount_paid');

        // This month's revenue
        $monthlyRevenue = RentPayment::where('status', 'paid')
            ->whereMonth('paid_at', now()->month)
            ->whereYear('paid_at', now()->year)
            ->sum('amount_paid');

        // Pending applications
        $pendingApplications = RentalApplication::where('status', 'pending')->count();

        // Open disputes
        $openDisputes = Dispute::where('status', 'open')->count();

        // Open maintenance requests (platform-wide)
        $openMaintenance = MaintenanceRequest::whereNotIn('status', ['resolved', 'closed'])->count();

        $stats = [
            'total_landlords'      => $totalLandlords,
            'total_tenants'        => $totalTenants,
            'active_landlords'     => $activeLandlords,
            'active_tenants'       => $activeTenants,
            'total_properties'     => $totalProperties,
            'available_properties' => $availableProperties,
            'occupied_properties'  => $occupiedProperties,
            'active_leases'        => $activeLeases,
            'total_revenue'        => $totalRevenue,
            'monthly_revenue'      => $monthlyRevenue,
            'pending_applications' => $pendingApplications,
            'open_disputes'        => $openDisputes,
            'open_maintenance'     => $openMaintenance,
        ];

        /*
        |----------------------------------------------------------------------
        | REVENUE CHART — Last 6 months
        |----------------------------------------------------------------------
        */
        $chartMonths  = [];
        $chartRevenue = [];
        $chartLeases  = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $chartMonths[] = $month->format('M Y');

            $chartRevenue[] = (int) RentPayment::where('status', 'paid')
                ->whereMonth('paid_at', $month->month)
                ->whereYear('paid_at', $month->year)
                ->sum('amount_paid');

            $chartLeases[] = Lease::whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->count();
        }

        $chartData = [
            'months'  => $chartMonths,
            'revenue' => $chartRevenue,
            'leases'  => $chartLeases,
        ];

        /*
        |----------------------------------------------------------------------
        | RECENT SIGNUPS — Last 10 users
        |----------------------------------------------------------------------
        */
        $recentUsers = User::whereIn('role', ['landlord', 'tenant'])
            ->latest()
            ->take(10)
            ->get();

        /*
        |----------------------------------------------------------------------
        | RECENT TRANSACTIONS — Last 10 paid payments
        |----------------------------------------------------------------------
        */
        $recentTransactions = RentPayment::where('status', 'paid')
            ->with(['tenant', 'lease.property'])
            ->latest('paid_at')
            ->take(8)
            ->get();

        /*
        |----------------------------------------------------------------------
        | OPEN DISPUTES — For quick action
        |----------------------------------------------------------------------
        */
        $recentDisputes = Dispute::where('status', 'open')
            ->with(['raisedBy', 'against'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'chartData',
            'recentUsers',
            'recentTransactions',
            'recentDisputes'
        ));
    }
}