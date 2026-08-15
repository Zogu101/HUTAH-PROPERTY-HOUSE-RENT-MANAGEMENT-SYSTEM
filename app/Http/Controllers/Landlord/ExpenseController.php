<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\PropertyExpense;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * ExpenseController
 * ------------------
 * Handles property expense tracking for landlords.
 * Landlords log their own costs per property so they can
 * calculate their true net profit.
 *
 * Net Profit = Total Rent Collected - Total Expenses
 *
 * ROUTES:
 *   GET  /landlord/expenses            → index()   — all expenses with summary
 *   GET  /landlord/expenses/create     → create()  — log expense form
 *   POST /landlord/expenses            → store()   — save expense
 *   DELETE /landlord/expenses/{expense} → destroy() — delete expense
 */
class ExpenseController extends Controller
{
    /*
    |==========================================================================
    | INDEX — All Expenses with Financial Summary
    |==========================================================================
    */

    /**
     * Show all expenses logged by this landlord.
     * Route: GET /landlord/expenses
     */
    public function index(Request $request)
    {
        $landlordId = Auth::id();

        $query = PropertyExpense::where('landlord_id', $landlordId)
            ->with('property');

        /*
        | Filter by property if requested.
        */
        if ($request->filled('property_id')) {
            $query->where('property_id', $request->property_id);
        }

        /*
        | Filter by category.
        */
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        /*
        | Filter by date range.
        */
        if ($request->filled('from_date')) {
            $query->whereDate('expense_date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('expense_date', '<=', $request->to_date);
        }

        $expenses = $query->orderBy('expense_date', 'desc')->paginate(15);

        /*
        | Total expenses (filtered) for the summary card.
        */
        $totalExpenses = $query->sum('amount');

        /*
        | Get all properties for the filter dropdown.
        */
        $properties = Property::where('landlord_id', $landlordId)
            ->orderBy('title')
            ->get(['id', 'title']);

        /*
        | Distinct categories used — for the filter dropdown.
        */
        $categories = PropertyExpense::where('landlord_id', $landlordId)
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('landlord.expenses.index', compact(
            'expenses',
            'totalExpenses',
            'properties',
            'categories'
        ));
    }

    /*
    |==========================================================================
    | CREATE — Log New Expense Form
    |==========================================================================
    */

    /**
     * Show the form to log a new property expense.
     * Route: GET /landlord/expenses/create
     */
    public function create()
    {
        /*
        | Load all the landlord's properties for the property dropdown.
        */
        $properties = Property::where('landlord_id', Auth::id())
            ->orderBy('title')
            ->get(['id', 'title', 'status']);

        /*
        | Suggested categories for the dropdown.
        | Landlord can also type a custom category.
        */
        $suggestedCategories = [
            'Repairs',
            'Maintenance',
            'Property Tax',
            'Agency Fee',
            'Legal Fee',
            'Insurance',
            'Utilities',
            'Furnishing',
            'Renovation',
            'Security',
            'Other',
        ];

        return view('landlord.expenses.create', compact('properties', 'suggestedCategories'));
    }

    /*
    |==========================================================================
    | STORE — Save New Expense
    |==========================================================================
    */

    /**
     * Save a new property expense.
     * Route: POST /landlord/expenses
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'property_id'  => ['required', 'exists:properties,id'],
            'title'        => ['required', 'string', 'max:150'],
            'category'     => ['required', 'string', 'max:100'],
            'amount'       => ['required', 'numeric', 'min:1'],
            'expense_date' => ['required', 'date'],
            'notes'        => ['nullable', 'string', 'max:500'],
            'receipt'      => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        /*
        | Security: landlord can only log expenses for their own properties.
        */
        $property = Property::where('id', $validated['property_id'])
            ->where('landlord_id', Auth::id())
            ->firstOrFail();

        /*
        | Handle optional receipt upload.
        */
        $receiptPath = null;
        if ($request->hasFile('receipt')) {
            $receiptPath = $request->file('receipt')->store(
                'expenses/receipts',
                'public'
            );
        }

        PropertyExpense::create([
            'property_id'  => $property->id,
            'landlord_id'  => Auth::id(),
            'title'        => $validated['title'],
            'category'     => $validated['category'],
            'amount'       => $validated['amount'],
            'expense_date' => $validated['expense_date'],
            'notes'        => $validated['notes'] ?? null,
            'receipt_path' => $receiptPath,
        ]);

        return redirect()->route('landlord.expenses.index')
            ->with('success', "Expense \"{$validated['title']}\" logged successfully.");
    }

    /*
    |==========================================================================
    | DESTROY — Delete an Expense
    |==========================================================================
    */

    /**
     * Delete an expense record.
     * Route: DELETE /landlord/expenses/{expense}
     */
    public function destroy(PropertyExpense $expense)
    {
        /*
        | Security: landlord can only delete their own expense records.
        */
        if ($expense->landlord_id !== Auth::id()) {
            abort(403);
        }

        /*
        | Delete the receipt file from storage if one exists.
        */
        if ($expense->receipt_path) {
            Storage::disk('public')->delete($expense->receipt_path);
        }

        $expense->delete();

        return back()->with('success', 'Expense deleted.');
    }
}