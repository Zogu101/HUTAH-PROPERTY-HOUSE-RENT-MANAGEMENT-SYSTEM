<?php

namespace App\Http\Controllers;

use App\Models\AdditionalInvoice;
use App\Models\Lease;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * InvoiceController
 * ------------------
 * Handles additional invoices raised by landlords for charges
 * beyond regular rent (electricity, repairs, etc.)
 *
 * LANDLORD SIDE:
 *   create()  → Form to create a new invoice for a tenant
 *   store()   → Save the invoice
 *   index()   → All invoices the landlord has created
 *
 * TENANT SIDE:
 *   tenantIndex() → All invoices the tenant owes
 */
class InvoiceController extends Controller
{
    /*
    |==========================================================================
    | LANDLORD — Create Invoice
    |==========================================================================
    */

    /**
     * Show the form to create a new invoice for a tenant.
     * Route: GET /landlord/invoices/create
     */
    public function create()
    {
        /*
        | Load all active leases for this landlord.
        | The landlord selects which lease (tenant) to bill.
        */
        $leases = Lease::where('landlord_id', Auth::id())
            ->where('status', 'active')
            ->with(['tenant', 'property'])
            ->get();

        return view('landlord.invoices.create', compact('leases'));
    }

    /**
     * Save a new invoice.
     * Route: POST /landlord/invoices
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'lease_id' => ['required', 'exists:leases,id'],
            'title'    => ['required', 'string', 'max:150'],
            'amount'   => ['required', 'numeric', 'min:100'],
            'due_date' => ['required', 'date', 'after_or_equal:today'],
            'notes'    => ['nullable', 'string', 'max:500'],
        ]);

        /*
        | Security: landlord can only create invoices for their own leases.
        */
        $lease = Lease::where('id', $validated['lease_id'])
            ->where('landlord_id', Auth::id())
            ->firstOrFail();

        AdditionalInvoice::create([
            'lease_id'   => $lease->id,
            'tenant_id'  => $lease->tenant_id,
            'landlord_id' => Auth::id(),
            'title'      => $validated['title'],
            'amount'     => $validated['amount'],
            'due_date'   => $validated['due_date'],
            'notes'      => $validated['notes'] ?? null,
            'status'     => 'unpaid',
        ]);

        return redirect()->route('landlord.invoices.index')
            ->with('success', "Invoice \"{$validated['title']}\" created and sent to tenant.");
    }

    /*
    |==========================================================================
    | LANDLORD — All Invoices
    |==========================================================================
    */

    /**
     * Show all invoices created by this landlord.
     * Route: GET /landlord/invoices
     */
    public function landlordIndex()
    {
        $invoices = AdditionalInvoice::where('landlord_id', Auth::id())
            ->with(['tenant', 'lease.property'])
            ->latest()
            ->paginate(15);

        return view('landlord.invoices.index', compact('invoices'));
    }

    /*
    |==========================================================================
    | TENANT — View Invoices
    |==========================================================================
    */

    /**
     * Show all invoices owed by this tenant.
     * Route: GET /tenant/invoices
     */
    public function tenantIndex()
    {
        $invoices = AdditionalInvoice::where('tenant_id', Auth::id())
            ->with(['landlord', 'lease.property'])
            ->orderByRaw("FIELD(status, 'unpaid', 'paid')")
            ->orderBy('due_date', 'asc')
            ->paginate(15);

        return view('tenant.invoices.index', compact('invoices'));
    }
}