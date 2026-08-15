<?php

namespace App\Http\Controllers;

use App\Models\Lease;
use App\Models\LeaseTerminationRequest;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

/**
 * LeaseTerminationController
 * ---------------------------
 * Handles early lease termination requests.
 * Either the landlord OR tenant can initiate.
 * The other party must acknowledge before the lease is ended.
 *
 * FLOW:
 *   1. Either party submits a termination request (reason + proposed end date)
 *   2. Other party is notified
 *   3. Other party acknowledges → lease status changed to 'terminated'
 *
 * ROUTES:
 *   POST /landlord/leases/{lease}/terminate               → request()
 *   POST /tenant/lease/{lease}/terminate                  → request()
 *   POST /termination-requests/{terminationRequest}/acknowledge → acknowledge()
 */
class LeaseTerminationController extends Controller
{
    public function __construct(private NotificationService $notifications) {}

    /**
     * Submit an early termination request.
     * Can be called by either landlord or tenant.
     * Route: POST /landlord/leases/{lease}/terminate
     *        POST /tenant/lease/{lease}/terminate
     */
    public function request(Request $request, Lease $lease)
    {
        $userId = Auth::id();

        /*
        | Security: only the landlord or tenant on this lease can request termination.
        */
        if ($lease->landlord_id !== $userId && $lease->tenant_id !== $userId) {
            abort(403);
        }

        if (!$lease->isActive()) {
            return back()->with('error', 'Only active leases can be terminated early.');
        }

        $request->validate([
            'reason'            => ['required', 'string', 'min:20'],
            'proposed_end_date' => [
                'required',
                'date',
                'after:today',
                'before:' . $lease->end_date->format('Y-m-d'),
            ],
        ], [
            'reason.min'                    => 'Please provide a detailed reason (at least 20 characters).',
            'proposed_end_date.before'      => 'Proposed end date must be before the current lease end date.',
        ]);

        /*
        | Prevent duplicate pending requests.
        | One pending request per lease at a time.
        */
        $existing = LeaseTerminationRequest::where('lease_id', $lease->id)
            ->where('status', 'pending')
            ->exists();

        if ($existing) {
            return back()->with('error',
                'There is already a pending termination request for this lease.'
            );
        }

        LeaseTerminationRequest::create([
            'lease_id'          => $lease->id,
            'requested_by_id'   => $userId,
            'reason'            => $request->reason,
            'proposed_end_date' => $request->proposed_end_date,
            'status'            => 'pending',
        ]);

        /*
        | Notify the other party.
        */
        $otherParty = ($userId === $lease->landlord_id)
            ? $lease->tenant
            : $lease->landlord;

        $requester = Auth::user();
        $date      = Carbon::parse($request->proposed_end_date)->format('d M Y');

        $this->notifications->send(
            user: $otherParty,
            type: 'lease',
            data: [
                'title'         => 'Early Termination Request',
                'message'       => "{$requester->name} has requested to end the lease for " .
                                   "{$lease->property->title} early. Proposed end date: {$date}.",
                'url'           => ($userId === $lease->landlord_id)
                                   ? route('tenant.lease.show')
                                   : route('landlord.leases.show', $lease),
                'email_subject' => 'Early Lease Termination Request',
                'cta_text'      => 'View Details',
            ],
        );

        return back()->with('success',
            'Termination request submitted. The other party has been notified.'
        );
    }

    /**
     * Acknowledge (agree to) a termination request.
     * Called by the OTHER party — not the one who submitted it.
     * Route: POST /termination-requests/{terminationRequest}/acknowledge
     */
    public function acknowledge(Request $request, LeaseTerminationRequest $terminationRequest)
    {
        $lease  = $terminationRequest->lease;
        $userId = Auth::id();

        /*
        | Security: only the landlord or tenant on this lease can acknowledge.
        */
        if ($lease->landlord_id !== $userId && $lease->tenant_id !== $userId) {
            abort(403);
        }

        /*
        | The acknowledger must be the OTHER party — not the one who requested it.
        */
        if ($terminationRequest->requested_by_id === $userId) {
            return back()->with('error',
                'You cannot acknowledge your own termination request.'
            );
        }

        if (!$terminationRequest->isPending()) {
            return back()->with('error', 'This request has already been processed.');
        }

        $request->validate([
            'acknowledgement_note' => ['nullable', 'string', 'max:300'],
        ]);

        /*
        | Mark the request as acknowledged.
        */
        $terminationRequest->update([
            'status'               => 'acknowledged',
            'acknowledged_by_id'   => $userId,
            'acknowledged_at'      => now(),
            'acknowledgement_note' => $request->acknowledgement_note,
        ]);

        /*
        | Terminate the lease.
        */
        $lease->update([
            'status'             => 'terminated',
            'terminated_at'      => now(),
            'termination_reason' => $terminationRequest->reason,
        ]);

        /*
        | Free up the property so it can accept new applications.
        */
        $lease->property->update(['status' => 'available']);

        /*
        | Notify the original requester that their request was accepted.
        */
        $this->notifications->send(
            user: $terminationRequest->requestedBy,
            type: 'lease',
            data: [
                'title'         => 'Termination Request Acknowledged',
                'message'       => "Your early termination request for {$lease->property->title} " .
                                   "has been accepted. The lease has been terminated.",
                'url'           => route('tenant.lease.show'),
                'email_subject' => 'Lease Termination Confirmed',
                'cta_text'      => 'View Details',
            ],
        );

        return back()->with('success',
            'Termination acknowledged. The lease has been terminated and the property is now available.'
        );
    }
}