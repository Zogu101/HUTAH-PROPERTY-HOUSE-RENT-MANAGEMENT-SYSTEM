<?php

namespace App\Http\Controllers;

use App\Models\Dispute;
use App\Models\Lease;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * DisputeController
 * ------------------
 * Handles dispute creation and listing for both tenants and landlords.
 *
 * The Admin side (view + resolve) is in AdminDisputeController.
 *
 * ROUTES:
 *   GET  /tenant/disputes/create   → tenantCreate()
 *   POST /tenant/disputes          → tenantStore()
 *   GET  /landlord/disputes        → landlordIndex()
 *   POST /landlord/disputes        → landlordStore()
 */
class DisputeController extends Controller
{
    public function __construct(private NotificationService $notifications) {}

    /*
    |==========================================================================
    | TENANT
    |==========================================================================
    */

    /**
     * Show tenant dispute form.
     * Route: GET /tenant/disputes/create
     */
    public function tenantCreate()
    {
        $tenant = Auth::user();

        $activeLease = Lease::where('tenant_id', $tenant->id)
            ->where('status', 'active')
            ->with(['property', 'landlord'])
            ->first();

        // Show past disputes for reference
        $myDisputes = Dispute::where('raised_by_id', $tenant->id)
            ->latest()
            ->take(5)
            ->get();

        return view('tenant.disputes.create', compact('activeLease', 'myDisputes'));
    }

    /**
     * Store tenant dispute.
     * Route: POST /tenant/disputes
     */
    public function tenantStore(Request $request)
    {
        $tenant = Auth::user();

        $lease = Lease::where('tenant_id', $tenant->id)
            ->where('status', 'active')
            ->firstOrFail();

        $request->validate([
            'subject'     => ['required', 'string', 'max:120'],
            'category'    => ['required', 'string'],
            'priority'    => ['required', 'in:low,medium,high,urgent'],
            'description' => ['required', 'string', 'min:30'],
        ], [
            'description.min' => 'Please provide at least 30 characters of detail.',
        ]);

        $dispute = Dispute::create([
            'lease_id'      => $lease->id,
            'raised_by_id'  => $tenant->id,
            'against_id'    => $lease->landlord_id,
            'subject'       => $request->subject,
            'category'      => $request->category,
            'priority'      => $request->priority,
            'description'   => $request->description,
            'status'        => 'open',
        ]);

        // Notify admin
        $admin = \App\Models\User::where('role', 'super_admin')->first();
        if ($admin) {
            $this->notifications->send(
                user: $admin,
                type: 'system',
                data: [
                    'title'         => 'New Dispute Filed',
                    'message'       => "{$tenant->name} has filed a dispute: \"{$dispute->subject}\"",
                    'url'           => route('admin.disputes.show', $dispute),
                    'email_subject' => 'New Dispute — Action Required',
                    'cta_text'      => 'Review Dispute',
                ],
            );
        }

        // Notify landlord
        $this->notifications->send(
            user: $lease->landlord,
            type: 'system',
            data: [
                'title'         => 'Dispute Filed Against You',
                'message'       => "Tenant {$tenant->name} has filed a dispute regarding \"{$dispute->subject}\". It is under admin review.",
                'url'           => route('landlord.disputes.index'),
                'email_subject' => 'A Dispute Has Been Filed',
                'cta_text'      => 'View Disputes',
            ],
        );

        return redirect()->route('tenant.disputes.create')
            ->with('success', 'Your dispute has been submitted. The admin team will review it shortly.');
    }

    /*
    |==========================================================================
    | LANDLORD
    |==========================================================================
    */

    /**
     * Show landlord disputes list + file form.
     * Route: GET /landlord/disputes
     */
    public function landlordIndex()
    {
        $landlord = Auth::user();

        // All disputes involving this landlord (raised by or against)
        $disputes = Dispute::where('raised_by_id', $landlord->id)
            ->orWhere('against_id', $landlord->id)
            ->with(['raisedBy', 'lease.property'])
            ->latest()
            ->paginate(10);

        // Active leases to select from when filing a dispute
        $activeLeases = Lease::where('landlord_id', $landlord->id)
            ->where('status', 'active')
            ->with(['property', 'tenant'])
            ->get();

        return view('landlord.disputes.index', compact('disputes', 'activeLeases'));
    }

    /**
     * Store landlord dispute against a tenant.
     * Route: POST /landlord/disputes
     */
    public function landlordStore(Request $request)
    {
        $landlord = Auth::user();

        $request->validate([
            'lease_id'    => ['required', 'exists:leases,id'],
            'subject'     => ['required', 'string', 'max:120'],
            'category'    => ['nullable', 'string'],
            'priority'    => ['required', 'in:low,medium,high,urgent'],
            'description' => ['required', 'string', 'min:30'],
        ]);

        // Security: make sure this lease belongs to this landlord
        $lease = Lease::where('id', $request->lease_id)
            ->where('landlord_id', $landlord->id)
            ->with(['tenant', 'property'])
            ->firstOrFail();

        $dispute = Dispute::create([
            'lease_id'     => $lease->id,
            'raised_by_id' => $landlord->id,
            'against_id'   => $lease->tenant_id,
            'subject'      => $request->subject,
            'category'     => $request->category ?? 'other',
            'priority'     => $request->priority,
            'description'  => $request->description,
            'status'       => 'open',
        ]);

        // Notify admin
        $admin = \App\Models\User::where('role', 'super_admin')->first();
        if ($admin) {
            $this->notifications->send(
                user: $admin,
                type: 'system',
                data: [
                    'title'         => 'New Dispute Filed',
                    'message'       => "Landlord {$landlord->name} has filed a dispute: \"{$dispute->subject}\"",
                    'url'           => route('admin.disputes.show', $dispute),
                    'email_subject' => 'New Dispute — Action Required',
                    'cta_text'      => 'Review Dispute',
                ],
            );
        }

        // Notify tenant
        $this->notifications->send(
            user: $lease->tenant,
            type: 'system',
            data: [
                'title'         => 'Dispute Filed Against You',
                'message'       => "Your landlord has filed a dispute: \"{$dispute->subject}\". It is under admin review.",
                'url'           => route('tenant.disputes.create'),
                'email_subject' => 'A Dispute Has Been Filed Against You',
                'cta_text'      => 'View Details',
            ],
        );

        return back()->with('success',
            'Your dispute has been submitted. The admin team will review it and notify both parties.'
        );
    }
}