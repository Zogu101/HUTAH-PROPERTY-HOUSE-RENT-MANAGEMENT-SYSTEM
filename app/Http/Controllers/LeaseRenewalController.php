<?php

namespace App\Http\Controllers;

use App\Models\Lease;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

/**
 * LeaseRenewalController
 * -----------------------
 * Handles lease renewal initiated by the landlord.
 *
 * FLOW:
 *   1. Landlord views expiring lease and clicks "Renew Lease"
 *   2. Landlord sets new start date and updated rent amount
 *   3. System expires old lease and creates a new active lease
 *   4. Tenant is notified of the renewal
 *
 * ROUTES:
 *   GET  /landlord/leases/{lease}/renew  → create()
 *   POST /landlord/leases/{lease}/renew  → store()
 */
class LeaseRenewalController extends Controller
{
    public function __construct(private NotificationService $notifications) {}

    /**
     * Show the lease renewal form.
     * Route: GET /landlord/leases/{lease}/renew
     */
    public function create(Lease $lease)
    {
        if ($lease->landlord_id !== Auth::id()) abort(403);

        if (!in_array($lease->status, ['active', 'expired'])) {
            return back()->with('error', 'Only active or expired leases can be renewed.');
        }

        $lease->load(['property', 'tenant']);

        return view('landlord.leases.renew', compact('lease'));
    }

    /**
     * Process the lease renewal.
     * Route: POST /landlord/leases/{lease}/renew
     */
    public function store(Request $request, Lease $lease)
    {
        if ($lease->landlord_id !== Auth::id()) abort(403);

        $request->validate([
            'start_date'  => ['required', 'date', 'after_or_equal:today'],
            'rent_amount' => ['required', 'numeric', 'min:1000'],
        ]);

        $startDate = Carbon::parse($request->start_date);
        $endDate   = Lease::calculateEndDate($startDate);

        /*
        | Mark old lease as expired if still active.
        | This preserves the history of the original lease.
        */
        if ($lease->isActive()) {
            $lease->update(['status' => 'expired']);
        }

        /*
        | Create the renewed lease with new terms.
        | caution_paid = true because deposit was already paid on original lease.
        */
        $newLease = Lease::create([
            'property_id'     => $lease->property_id,
            'tenant_id'       => $lease->tenant_id,
            'landlord_id'     => $lease->landlord_id,
            'application_id'  => null,
            'rent_amount'     => $request->rent_amount,
            'rent_frequency'  => $lease->rent_frequency,
            'caution_deposit' => $lease->caution_deposit,
            'caution_paid'    => true,
            'start_date'      => $startDate,
            'end_date'        => $endDate,
            'status'          => 'active',
        ]);

        /*
        | Create the first rent payment record for the new lease.
        */
        \App\Models\RentPayment::create([
            'lease_id'       => $newLease->id,
            'tenant_id'      => $newLease->tenant_id,
            'landlord_id'    => $newLease->landlord_id,
            'amount_due'     => $newLease->rent_amount,
            'penalty_amount' => 0,
            'service_fee'    => 0,
            'amount_paid'    => 0,
            'due_date'       => $startDate,
            'period_label'   => $newLease->generatePeriodLabel($startDate),
            'status'         => 'unpaid',
        ]);

        /*
        | Keep the property status as occupied.
        */
        $lease->property->update(['status' => 'occupied']);

        /*
        | Notify the tenant about the renewal.
        */
        $this->notifications->send(
            user: $newLease->tenant,
            type: 'lease',
            data: [
                'title'         => 'Lease Renewed',
                'message'       => "Your landlord has renewed your lease for {$lease->property->title}. " .
                                   "New lease runs from {$startDate->format('d M Y')} to {$endDate->format('d M Y')}.",
                'url'           => route('tenant.lease.show'),
                'email_subject' => 'Your Lease Has Been Renewed',
                'cta_text'      => 'View Lease',
            ],
        );

        return redirect()->route('landlord.leases.show', $newLease)
            ->with('success', 'Lease renewed successfully. Tenant has been notified.');
    }
}