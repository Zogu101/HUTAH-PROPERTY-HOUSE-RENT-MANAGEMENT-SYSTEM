<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\RentPayment;
use App\Models\PropertyExpense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

/**
 * FinancialReportController
 * --------------------------
 * Generates per-property financial reports for the landlord.
 *
 * ROUTES:
 *   GET /landlord/reports              → index()  — all properties summary
 *   GET /landlord/reports/{property}   → show()   — single property detail
 */
class FinancialReportController extends Controller
{
    /**
     * Show financial summary across all properties.
     * Route: GET /landlord/reports
     */
    public function index()
    {
        $landlordId = Auth::id();

        $properties = Property::where('landlord_id', $landlordId)
            ->withCount(['leases as active_leases' => fn($q) => $q->where('status', 'active')])
            ->get()
            ->map(function ($property) use ($landlordId) {
                $property->total_collected = RentPayment::where('landlord_id', $landlordId)
                    ->whereHas('lease', fn($q) => $q->where('property_id', $property->id))
                    ->where('status', 'paid')
                    ->sum('amount_paid');

                $property->total_expenses = PropertyExpense::where('property_id', $property->id)
                    ->sum('amount');

                $property->net_profit = $property->total_collected - $property->total_expenses;

                $property->overdue_count = RentPayment::where('landlord_id', $landlordId)
                    ->whereHas('lease', fn($q) => $q->where('property_id', $property->id))
                    ->where('status', 'overdue')
                    ->count();

                return $property;
            });

        $totals = [
            'collected' => $properties->sum('total_collected'),
            'expenses'  => $properties->sum('total_expenses'),
            'profit'    => $properties->sum('net_profit'),
        ];

        return view('landlord.reports.index', compact('properties', 'totals'));
    }

    /**
     * Show detailed financial report for one property.
     * Route: GET /landlord/reports/{property}
     */
    public function show(Request $request, Property $property)
    {
        if ($property->landlord_id !== Auth::id()) {
            abort(403);
        }

        $landlordId = Auth::id();

        // Date range filter — default to current year
        $year  = $request->get('year', now()->year);
        $month = $request->get('month'); // null = all months

        // ── RENT INCOME ───────────────────────────────────────────────
        $paymentsQuery = RentPayment::where('landlord_id', $landlordId)
            ->whereHas('lease', fn($q) => $q->where('property_id', $property->id))
            ->where('status', 'paid')
            ->whereYear('paid_at', $year);

        if ($month) {
            $paymentsQuery->whereMonth('paid_at', $month);
        }

        $payments = $paymentsQuery->with('lease.tenant')
            ->orderBy('paid_at', 'desc')
            ->get();

        $totalCollected = $payments->sum('amount_paid');

        // ── EXPENSES ─────────────────────────────────────────────────
        $expensesQuery = PropertyExpense::where('property_id', $property->id)
            ->whereYear('expense_date', $year);

        if ($month) {
            $expensesQuery->whereMonth('expense_date', $month);
        }

        $expenses = $expensesQuery->orderBy('expense_date', 'desc')->get();
        $totalExpenses = $expenses->sum('amount');

        // ── MONTHLY BREAKDOWN CHART DATA ──────────────────────────────
        $monthlyData = [];
        for ($m = 1; $m <= 12; $m++) {
            $collected = RentPayment::where('landlord_id', $landlordId)
                ->whereHas('lease', fn($q) => $q->where('property_id', $property->id))
                ->where('status', 'paid')
                ->whereYear('paid_at', $year)
                ->whereMonth('paid_at', $m)
                ->sum('amount_paid');

            $spent = PropertyExpense::where('property_id', $property->id)
                ->whereYear('expense_date', $year)
                ->whereMonth('expense_date', $m)
                ->sum('amount');

            $monthlyData[] = [
                'month'     => Carbon::createFromDate($year, $m, 1)->format('M'),
                'collected' => (int) $collected,
                'expenses'  => (int) $spent,
                'profit'    => (int) ($collected - $spent),
            ];
        }

        // ── EXPENSE BREAKDOWN BY CATEGORY ────────────────────────────
        $expenseByCategory = PropertyExpense::where('property_id', $property->id)
            ->whereYear('expense_date', $year)
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        // ── OVERDUE / PENDING SUMMARY ─────────────────────────────────
        $overdueAmount = RentPayment::where('landlord_id', $landlordId)
            ->whereHas('lease', fn($q) => $q->where('property_id', $property->id))
            ->where('status', 'overdue')
            ->sum('amount_due');

        // ── YEAR LIST FOR DROPDOWN ────────────────────────────────────
        $firstPayment = RentPayment::where('landlord_id', $landlordId)
            ->whereHas('lease', fn($q) => $q->where('property_id', $property->id))
            ->orderBy('paid_at')
            ->first();

        $startYear = $firstPayment ? Carbon::parse($firstPayment->paid_at)->year : now()->year;
        $years = range($startYear, now()->year);

        return view('landlord.reports.show', compact(
            'property', 'payments', 'expenses', 'totalCollected',
            'totalExpenses', 'monthlyData', 'expenseByCategory',
            'overdueAmount', 'year', 'month', 'years'
        ));
    }
}