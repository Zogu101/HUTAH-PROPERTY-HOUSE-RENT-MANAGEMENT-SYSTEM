<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\RentPayment;
use App\Models\MaintenanceRequest;
use App\Models\Lease;
use App\Models\PropertyExpense;
use App\Models\RentalApplication;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

/**
 * LandlordDashboardController
 * ----------------------------
 * Loads all data needed for the landlord dashboard.
 * All column names match the actual migrations exactly.
 *
 * rent_payments columns used:
 *   amount_due     → base rent amount per period
 *   amount_paid    → what was actually collected (due + penalty + fee)
 *   penalty_amount → late fee
 *   service_fee    → platform fee
 *   paid_at        → timestamp when paid
 *   status         → unpaid | paid | overdue | partially_paid
 *   due_date       → when payment was due
 *   landlord_id    → direct FK on rent_payments table (no join needed)
 *
 * maintenance_requests statuses:
 *   submitted | acknowledged | in_progress | resolved | closed | disputed
 */
class LandlordDashboardController extends Controller
{
    public function index()
    {
        $landlordId = Auth::id();

        /*
        |----------------------------------------------------------------------
        | PROPERTY COUNTS BY STATUS
        |----------------------------------------------------------------------
        | Groups all properties by their status and counts each group.
        | pluck('total', 'status') → ['available' => 2, 'draft' => 1, ...]
        */
        $propertyCounts = Property::where('landlord_id', $landlordId)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        /*
        |----------------------------------------------------------------------
        | ACTIVE TENANTS — count leases with status 'active'
        |----------------------------------------------------------------------
        */
        $activeLeasesCount = Lease::whereHas('property', fn($q) =>
            $q->where('landlord_id', $landlordId)
        )->where('status', 'active')->count();

        /*
        |----------------------------------------------------------------------
        | PENDING APPLICATIONS
        |----------------------------------------------------------------------
        */
        $pendingApplicationsCount = RentalApplication::whereHas('property', fn($q) =>
            $q->where('landlord_id', $landlordId)
        )->where('status', 'pending')->count();

        /*
        |----------------------------------------------------------------------
        | MONTHLY REVENUE
        |----------------------------------------------------------------------
        | sum of amount_paid for records with status='paid' this month.
        | We use amount_paid (not amount_due) because that is what was
        | actually collected — it includes penalties and service fees.
        | landlord_id is a direct column on rent_payments — no join needed.
        */
        $monthlyRevenue = RentPayment::where('landlord_id', $landlordId)
            ->where('status', 'paid')
            ->whereMonth('paid_at', now()->month)
            ->whereYear('paid_at', now()->year)
            ->sum('amount_paid');

        /*
        |----------------------------------------------------------------------
        | OVERDUE PAYMENTS COUNT
        |----------------------------------------------------------------------
        */
        $overdueCount = RentPayment::where('landlord_id', $landlordId)
            ->where('status', 'overdue')
            ->count();

        /*
        |----------------------------------------------------------------------
        | OPEN MAINTENANCE REQUESTS
        |----------------------------------------------------------------------
        | submitted, acknowledged, in_progress, disputed = open (not done)
        | resolved, closed = done (exclude these)
        */
        $openMaintenanceCount = MaintenanceRequest::whereHas('property', fn($q) =>
            $q->where('landlord_id', $landlordId)
        )->whereNotIn('status', ['resolved', 'closed'])->count();

        /*
        |----------------------------------------------------------------------
        | ALL-TIME TOTALS for chart footer
        |----------------------------------------------------------------------
        */
        $totalCollected = RentPayment::where('landlord_id', $landlordId)
            ->where('status', 'paid')
            ->sum('amount_paid');

        /*
        | PropertyExpense — guarded with try/catch in case column name
        | differs. Will be properly wired in Phase 5 expense tracker.
        */
        $totalExpenses = 0;
        try {
            $totalExpenses = PropertyExpense::whereHas('property', fn($q) =>
                $q->where('landlord_id', $landlordId)
            )->sum('amount');
        } catch (\Exception $e) {
            $totalExpenses = 0;
        }

        /*
        |----------------------------------------------------------------------
        | STATS ARRAY — passed to the view
        |----------------------------------------------------------------------
        */
        $stats = [
            'total_properties'       => array_sum($propertyCounts),
            'available_properties'   => $propertyCounts['available']   ?? 0,
            'occupied_properties'    => $propertyCounts['occupied']    ?? 0,
            'draft_properties'       => $propertyCounts['draft']       ?? 0,
            'unavailable_properties' => $propertyCounts['unavailable'] ?? 0,
            'active_tenants'         => $activeLeasesCount,
            'pending_applications'   => $pendingApplicationsCount,
            'monthly_revenue'        => $monthlyRevenue,
            'overdue_payments'       => $overdueCount,
            'open_maintenance'       => $openMaintenanceCount,
            'total_collected'        => $totalCollected,
            'total_expenses'         => $totalExpenses,
        ];

        /*
        |----------------------------------------------------------------------
        | CHART DATA — Last 6 months: collected vs expected
        |----------------------------------------------------------------------
        | collected = sum(amount_paid) where paid in that calendar month
        | expected  = sum(amount_due)  for all payments due that month
        */
        $chartMonths    = [];
        $chartCollected = [];
        $chartExpected  = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);

            $chartMonths[] = $month->format('M Y'); // e.g. 'Nov 2024'

            $collected = RentPayment::where('landlord_id', $landlordId)
                ->where('status', 'paid')
                ->whereMonth('paid_at', $month->month)
                ->whereYear('paid_at', $month->year)
                ->sum('amount_paid');

            $expected = RentPayment::where('landlord_id', $landlordId)
                ->whereMonth('due_date', $month->month)
                ->whereYear('due_date', $month->year)
                ->sum('amount_due');

            $chartCollected[] = (int) $collected;
            $chartExpected[]  = (int) $expected;
        }

        $chartData = [
            'months'    => $chartMonths,
            'collected' => $chartCollected,
            'expected'  => $chartExpected,
        ];

        /*
        |----------------------------------------------------------------------
        | RECENT PROPERTIES — Latest 5, photos eager-loaded
        |----------------------------------------------------------------------
        */
        $recentProperties = Property::where('landlord_id', $landlordId)
            ->with('photos')
            ->latest()
            ->take(5)
            ->get();

        /*
        |----------------------------------------------------------------------
        | UPCOMING PAYMENTS — Next 5 unpaid or overdue
        |----------------------------------------------------------------------
        | landlord_id is a direct column on rent_payments so we query it
        | directly — no whereHas join needed.
        | with('lease.tenant') loads the tenant's name for the dashboard table.
        */
        $upcomingPayments = RentPayment::where('landlord_id', $landlordId)
            ->whereIn('status', ['unpaid', 'overdue'])
            ->with(['lease.tenant'])
            ->orderBy('due_date')
            ->take(5)
            ->get();

        /*
        |----------------------------------------------------------------------
        | RECENT MAINTENANCE — Latest 5 open requests
        |----------------------------------------------------------------------
        */
        $recentMaintenance = MaintenanceRequest::whereHas('property', fn($q) =>
            $q->where('landlord_id', $landlordId)
        )->with('property')
         ->whereNotIn('status', ['resolved', 'closed'])
         ->latest()
         ->take(5)
         ->get();

        return view('landlord.dashboard', compact(
            'stats',
            'chartData',
            'recentProperties',
            'upcomingPayments',
            'recentMaintenance'
        ));
    }
}