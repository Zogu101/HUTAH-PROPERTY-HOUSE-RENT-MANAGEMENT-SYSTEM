<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRequest;
use App\Models\MaintenancePhoto;
use App\Models\Lease;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * MaintenanceController
 * ----------------------
 * Handles the full maintenance request lifecycle.
 *
 * TENANT ROUTES:
 *   GET  /tenant/maintenance              → tenantIndex()  — list all requests
 *   GET  /tenant/maintenance/create       → create()       — submit form
 *   POST /tenant/maintenance              → store()        — save request
 *   GET  /tenant/maintenance/{request}    → tenantShow()   — view one request
 *   POST /tenant/maintenance/{request}/close    → close()  — tenant confirms resolved
 *   POST /tenant/maintenance/{request}/dispute  → dispute() — tenant disputes resolution
 *
 * LANDLORD ROUTES:
 *   GET  /landlord/maintenance            → landlordIndex() — all requests
 *   GET  /landlord/maintenance/{request}  → landlordShow()  — view + update status
 *   POST /landlord/maintenance/{request}/status → updateStatus() — change status
 *
 * STATUS LIFECYCLE:
 *   submitted → acknowledged → in_progress → resolved → closed
 *                                                  ↓
 *                                             disputed → in_progress
 */
class MaintenanceController extends Controller
{
    /*
    |==========================================================================
    | TENANT — Submit a Request
    |==========================================================================
    */

    /**
     * Show the maintenance request submission form.
     * Route: GET /tenant/maintenance/create
     *
     * Only tenants with an active lease can submit requests.
     */
    public function create()
    {
        /*
        | Find this tenant's active lease.
        | We need it to link the maintenance request to the right property.
        */
        $lease = Lease::where('tenant_id', Auth::id())
            ->where('status', 'active')
            ->with('property')
            ->first();

        if (!$lease) {
            return redirect()->route('tenant.dashboard')
                ->with('error',
                    'You need an active lease to submit maintenance requests.'
                );
        }

        return view('tenant.maintenance.create', compact('lease'));
    }

    /**
     * Save a new maintenance request with photos.
     * Route: POST /tenant/maintenance
     */
    public function store(Request $request)
    {
        /*
        | Get the tenant's active lease — required to submit.
        */
        $lease = Lease::where('tenant_id', Auth::id())
            ->where('status', 'active')
            ->firstOrFail();

        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:150'],
            'category'    => ['required', Rule::in([
                'plumbing', 'electrical', 'structural',
                'appliance', 'pest_control', 'cleaning', 'security', 'other'
            ])],
            'priority'    => ['required', Rule::in(['low', 'medium', 'high', 'emergency'])],
            'description' => ['required', 'string', 'min:20'],

            /*
            | Photos are optional — max 5 images, 5MB each.
            | JPEG, PNG, WEBP supported.
            */
            'photos'      => ['nullable', 'array', 'max:5'],
            'photos.*'    => ['image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ], [
            'description.min' => 'Please describe the issue in at least 20 characters.',
        ]);

        /*
        | Create the maintenance request.
        | property_id is taken from the lease — tenant cannot fake it.
        | Status defaults to 'submitted'.
        */
        $maintenanceRequest = MaintenanceRequest::create([
            'lease_id'    => $lease->id,
            'tenant_id'   => Auth::id(),
            'property_id' => $lease->property_id,
            'title'       => $validated['title'],
            'category'    => $validated['category'],
            'priority'    => $validated['priority'],
            'description' => $validated['description'],
            'status'      => 'submitted',
        ]);

        /*
        | Upload photos if provided.
        | Each photo is stored with a descriptive path.
        */
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store(
                    'maintenance/' . $maintenanceRequest->id,
                    'public'
                );

                MaintenancePhoto::create([
                    'maintenance_request_id' => $maintenanceRequest->id,
                    'path'                   => $path,
                    'original_name'          => $photo->getClientOriginalName(),
                ]);
            }
        }

        return redirect()->route('tenant.maintenance.index')
            ->with('success',
                'Maintenance request submitted successfully. ' .
                'Your landlord has been notified.'
            );
    }

    /*
    |==========================================================================
    | TENANT — My Requests List
    |==========================================================================
    */

    /**
     * Show all maintenance requests for the logged-in tenant.
     * Route: GET /tenant/maintenance
     */
    public function tenantIndex()
    {
        $requests = MaintenanceRequest::where('tenant_id', Auth::id())
            ->with(['property', 'photos'])
            ->latest()
            ->paginate(10);

        return view('tenant.maintenance.index', compact('requests'));
    }

    /**
     * Show a single request detail for the tenant.
     * Route: GET /tenant/maintenance/{request}
     */
    public function tenantShow(MaintenanceRequest $maintenanceRequest)
    {
        /*
        | Security: tenant can only view their own requests.
        */
        if ($maintenanceRequest->tenant_id !== Auth::id()) {
            abort(403);
        }

        $maintenanceRequest->load(['property', 'photos']);

        return view('tenant.maintenance.show', compact('maintenanceRequest'));
    }

    /**
     * Tenant confirms the issue is resolved and closes the request.
     * Route: POST /tenant/maintenance/{request}/close
     */
    public function close(MaintenanceRequest $maintenanceRequest)
    {
        if ($maintenanceRequest->tenant_id !== Auth::id()) {
            abort(403);
        }

        /*
        | Can only close a request that the landlord has marked as resolved.
        */
        if ($maintenanceRequest->status !== 'resolved') {
            return back()->with('error',
                'You can only close a request after the landlord marks it as resolved.'
            );
        }

        $maintenanceRequest->update([
            'status'    => 'closed',
            'closed_at' => now(),
        ]);

        return back()->with('success', 'Request closed. Thank you for confirming.');
    }

    /**
     * Tenant disputes a resolution — says the issue is NOT fixed.
     * Route: POST /tenant/maintenance/{request}/dispute
     */
    public function dispute(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        if ($maintenanceRequest->tenant_id !== Auth::id()) {
            abort(403);
        }

        if ($maintenanceRequest->status !== 'resolved') {
            return back()->with('error',
                'You can only dispute a request that has been marked as resolved.'
            );
        }

        $request->validate([
            'tenant_dispute_note' => ['required', 'string', 'max:500'],
        ], [
            'tenant_dispute_note.required' =>
                'Please explain why you are disputing the resolution.',
        ]);

        /*
        | Disputed → status goes back to 'in_progress' so landlord
        | must address it again.
        */
        $maintenanceRequest->update([
            'status'              => 'disputed',
            'tenant_dispute_note' => $request->tenant_dispute_note,
            'resolved_at'         => null, // clear the resolved timestamp
        ]);

        return back()->with('success',
            'Dispute submitted. Your landlord has been notified.'
        );
    }

    /*
    |==========================================================================
    | LANDLORD — All Requests
    |==========================================================================
    */

    /**
     * Show all maintenance requests for the landlord's properties.
     * Route: GET /landlord/maintenance
     */
    public function landlordIndex(Request $request)
    {
        $query = MaintenanceRequest::whereHas('property', fn($q) =>
            $q->where('landlord_id', Auth::id())
        )->with(['property', 'tenant', 'photos']);

        /*
        | Filter by status if provided.
        */
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        /*
        | Filter by priority.
        */
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        /*
        | Emergency requests always show first, then by newest.
        */
        $query->orderByRaw("FIELD(priority, 'emergency', 'high', 'medium', 'low')")
              ->orderBy('created_at', 'desc');

        $requests = $query->paginate(15);

        return view('landlord.maintenance.index', compact('requests'));
    }

    /**
     * Show a single maintenance request for the landlord.
     * Route: GET /landlord/maintenance/{request}
     */
    public function landlordShow(MaintenanceRequest $maintenanceRequest)
    {
        /*
        | Security: landlord can only see requests for their own properties.
        */
        if ($maintenanceRequest->property->landlord_id !== Auth::id()) {
            abort(403);
        }

        $maintenanceRequest->load(['property', 'tenant', 'photos']);

        return view('landlord.maintenance.show', compact('maintenanceRequest'));
    }

    /**
     * Update the status of a maintenance request.
     * Route: POST /landlord/maintenance/{request}/status
     *
     * STATUS TRANSITIONS ALLOWED:
     *   submitted  → acknowledged, in_progress, resolved
     *   acknowledged → in_progress, resolved
     *   in_progress  → resolved
     *   disputed     → in_progress, resolved
     */
    public function updateStatus(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        if ($maintenanceRequest->property->landlord_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'status'        => ['required', Rule::in([
                'acknowledged', 'in_progress', 'resolved'
            ])],
            'landlord_note' => ['nullable', 'string', 'max:500'],
        ]);

        $updates = [
            'status'        => $request->status,
            'landlord_note' => $request->landlord_note,
        ];

        /*
        | Set resolved_at timestamp when marking as resolved.
        */
        if ($request->status === 'resolved') {
            $updates['resolved_at'] = now();
        }

        $maintenanceRequest->update($updates);

        $messages = [
            'acknowledged' => 'Request acknowledged. Tenant has been notified.',
            'in_progress'  => 'Request marked as in progress.',
            'resolved'     => 'Request marked as resolved. Tenant must confirm to close it.',
        ];

        return back()->with('success', $messages[$request->status]);
    }
}