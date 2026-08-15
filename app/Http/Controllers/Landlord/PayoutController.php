<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\RentPayment;
use App\Models\Lease;
use Illuminate\Support\Facades\Auth;

/**
 * PayoutController
 * -----------------
 * Shows landlord their bank payout details and collected rent summary.
 *
 * ROUTES:
 *   GET /landlord/payout → index()
 */
class PayoutController extends Controller
{
    public function index()
    {
        $landlordId = Auth::id();

        // Total collected all time
        $totalCollected = RentPayment::where('landlord_id', $landlordId)
            ->where('status', 'paid')
            ->sum('amount_paid');

        // This month
        $thisMonthCollected = RentPayment::where('landlord_id', $landlordId)
            ->where('status', 'paid')
            ->whereMonth('paid_at', now()->month)
            ->whereYear('paid_at', now()->year)
            ->sum('amount_paid');

        // Overdue amount
        $overdueAmount = RentPayment::where('landlord_id', $landlordId)
            ->where('status', 'overdue')
            ->sum('amount_due');

        // Active tenants count
        $activeTenantsCount = Lease::where('landlord_id', $landlordId)
            ->where('status', 'active')
            ->count();

        // Recent payments (last 20)
        $recentPayments = RentPayment::where('landlord_id', $landlordId)
            ->where('status', 'paid')
            ->with(['tenant', 'lease.property'])
            ->orderByDesc('paid_at')
            ->take(20)
            ->get();

        return view('landlord.payout', compact(
            'totalCollected',
            'thisMonthCollected',
            'overdueAmount',
            'activeTenantsCount',
            'recentPayments'
        ));
    }
}