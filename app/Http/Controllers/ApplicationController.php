<?php

namespace App\Http\Controllers;

use App\Models\RentalApplication;
use App\Models\ApplicationDocument;
use App\Models\Property;
use App\Models\Lease;
use App\Models\RentPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

/**
 * ApplicationController
 * ----------------------
 * Handles the full rental application lifecycle:
 *
 * TENANT SIDE:
 *   store()      → Submit a new application for a property
 *   myApplications() → Tenant's list of all their applications
 *
 * LANDLORD SIDE:
 *   index()      → All applications for a landlord's properties
 *   show()       → Full detail of one application
 *   approve()    → Approve → auto-creates lease + first rent payment record
 *   shortlist()  → Flag for further review
 *   reject()     → Reject with optional note → notifies tenant
 *
 * SECURITY:
 *   - Tenants can only submit/view their own applications
 *   - Landlords can only view/action applications for their own properties
 *   - Approval is protected by DB transaction to prevent partial state
 */
class ApplicationController extends Controller
{
    /*
    |==========================================================================
    | TENANT — Submit Application
    |==========================================================================
    */

    /**
     * Show the application form for a specific property.
     * Route: GET /properties/{property}/apply
     *
     * Guards:
     *   - Must be logged in and verified
     *   - Must be a tenant (role check)
     *   - Property must be 'available'
     *   - Tenant must not have already applied
     */
    public function create(Property $property)
    {
        /*
        | Only available properties can receive applications.
        | If it's occupied, draft or unavailable → 404.
        */
        if ($property->status !== 'available') {
            abort(404, 'This property is not accepting applications.');
        }

        /*
        | Check if this tenant already has an active application.
        | We redirect them to see their existing application
        | rather than letting them submit a duplicate.
        */
        $existingApplication = RentalApplication::where('property_id', $property->id)
            ->where('tenant_id', Auth::id())
            ->first();

        if ($existingApplication) {
            return redirect()->route('tenant.applications.show', $existingApplication)
                ->with('info', 'You have already applied for this property.');
        }

        // Load amenities for the property summary shown on the form
        $property->load(['photos', 'amenities']);

        return view('tenant.applications.create', compact('property'));
    }

    /**
     * Store a new rental application.
     * Route: POST /properties/{property}/apply
     */
    public function store(Request $request, Property $property)
    {
        // Guard: property must still be available
        if ($property->status !== 'available') {
            return back()->with('error', 'This property is no longer available.');
        }

        // Guard: prevent duplicate applications
        $exists = RentalApplication::where('property_id', $property->id)
            ->where('tenant_id', Auth::id())
            ->exists();

        if ($exists) {
            return redirect()->route('tenant.applications.index')
                ->with('info', 'You have already applied for this property.');
        }

        /*
        |----------------------------------------------------------------------
        | VALIDATION
        |----------------------------------------------------------------------
        */
        $validated = $request->validate([
            'current_address'   => ['required', 'string', 'max:255'],
            'occupation'        => ['required', Rule::in(['employed', 'self_employed', 'student', 'unemployed'])],
            'employer_name'     => ['nullable', 'string', 'max:150'],
            'income_range'      => ['required', 'string'],
            'num_occupants'     => ['required', 'integer', 'min:1', 'max:' . $property->max_occupants],
            'has_pets'          => ['required', 'boolean'],
            'preferred_move_in' => ['required', 'date', 'after_or_equal:' . $property->available_from->format('Y-m-d')],
            'message'           => ['nullable', 'string', 'max:1000'],

            /*
            | Documents — optional but each must be a valid file type.
            | Max 5 documents, each up to 5MB.
            | Accepted: PDF, JPG, PNG (common document formats in Nigeria)
            */
            'documents'         => ['nullable', 'array', 'max:5'],
            'documents.*'       => ['file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'document_types'    => ['nullable', 'array'],
            'document_types.*'  => ['nullable', 'string'],
        ], [
            'num_occupants.max'        => "This property allows a maximum of {$property->max_occupants} occupants.",
            'preferred_move_in.after_or_equal' => 'Move-in date cannot be before the property\'s available date.',
        ]);

        /*
        |----------------------------------------------------------------------
        | CREATE APPLICATION + UPLOAD DOCUMENTS (in a transaction)
        |----------------------------------------------------------------------
        | We use a DB transaction so if the document upload fails,
        | the application record is also rolled back — no orphaned records.
        */
        DB::transaction(function () use ($validated, $request, $property) {

            // Create the application record
            $application = RentalApplication::create([
                'property_id'       => $property->id,
                'tenant_id'         => Auth::id(),
                'current_address'   => $validated['current_address'],
                'occupation'        => $validated['occupation'],
                'employer_name'     => $validated['employer_name'] ?? null,
                'income_range'      => $validated['income_range'],
                'num_occupants'     => $validated['num_occupants'],
                'has_pets'          => $validated['has_pets'],
                'preferred_move_in' => $validated['preferred_move_in'],
                'message'           => $validated['message'] ?? null,
                'status'            => 'pending',
            ]);

            // Upload each document if provided
            if ($request->hasFile('documents')) {
                foreach ($request->file('documents') as $index => $file) {
                    /*
                    | Store with a unique name to avoid conflicts.
                    | Path: application-documents/app_{id}_{timestamp}.pdf
                    */
                    $path = $file->store(
                        'application-documents/' . $application->id,
                        'public'
                    );

                    ApplicationDocument::create([
                        'application_id' => $application->id,
                        'path'           => $path,
                        'original_name'  => $file->getClientOriginalName(),
                        'document_type'  => $validated['document_types'][$index] ?? null,
                    ]);
                }
            }
        });

        return redirect()->route('tenant.applications.index')
            ->with('success', 'Your application has been submitted successfully! The landlord will review it shortly.');
    }

    /*
    |==========================================================================
    | TENANT — My Applications List
    |==========================================================================
    */

      
// In app/Http/Controllers/ApplicationController.php
// REPLACE the existing myApplications() method with this one:

    /**
     * Show all applications for the logged-in tenant.
     * Route: GET /tenant/applications
     */
    public function myApplications(Request $request)
    {
        $tenant = Auth::user();

        $query = \App\Models\RentalApplication::where('tenant_id', $tenant->id)
            ->with(['property.photos', 'lease']);

        // Filter by status if provided
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $applications = $query->latest()->paginate(10);

        // Stats for the stat cards
        $allApplications = \App\Models\RentalApplication::where('tenant_id', $tenant->id);

        $stats = [
            'total'       => (clone $allApplications)->count(),
            'pending'     => (clone $allApplications)->where('status', 'pending')->count(),
            'shortlisted' => (clone $allApplications)->where('status', 'shortlisted')->count(),
            'approved'    => (clone $allApplications)->where('status', 'approved')->count(),
            'rejected'    => (clone $allApplications)->where('status', 'rejected')->count(),
        ];

        return view('tenant.applications.index', compact('applications', 'stats'));
    }

    /**
     * Show a single application's status for the tenant.
     * Route: GET /tenant/applications/{application}
     */
    public function tenantShow(RentalApplication $application)
    {
        // Security: tenant can only view their own applications
        if ($application->tenant_id !== Auth::id()) {
            abort(403);
        }

        $application->load(['property.photos', 'documents', 'lease']);

        return view('tenant.applications.show', compact('application'));
    }

    /*
    |==========================================================================
    | LANDLORD — Applications List
    |==========================================================================
    */

    /**
     * Show all applications across all of the landlord's properties.
     * Route: GET /landlord/applications
     *
     * Can be filtered by property or status.
     */
    public function landlordIndex(Request $request)
    {
        $landlordId = Auth::id();

        /*
        | Start with all applications for this landlord's properties.
        | We join through property to filter by landlord_id.
        */
        $query = RentalApplication::whereHas('property', fn($q) =>
            $q->where('landlord_id', $landlordId)
        )->with(['property', 'tenant', 'documents']);

        // Filter by specific property
        if ($request->filled('property_id')) {
            $query->where('property_id', $request->property_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Default sort: newest first, but pending on top
        $query->orderByRaw("FIELD(status, 'pending', 'shortlisted', 'approved', 'rejected')")
              ->orderBy('created_at', 'desc');

        $applications = $query->paginate(15);

        // Get landlord's properties for the filter dropdown
        $properties = Property::where('landlord_id', $landlordId)
            ->orderBy('title')
            ->get(['id', 'title']);

        return view('landlord.applications.index', compact('applications', 'properties'));
    }

    /**
     * Show the full detail of one application for the landlord to review.
     * Route: GET /landlord/applications/{application}
     */
    public function landlordShow(RentalApplication $application)
    {
        // Security: landlord can only view applications for their own properties
        if ($application->property->landlord_id !== Auth::id()) {
            abort(403);
        }

        $application->load(['property.photos', 'tenant', 'documents']);

        return view('landlord.applications.show', compact('application'));
    }

    /*
    |==========================================================================
    | LANDLORD — Approve Application
    |==========================================================================
    */

    /**
     * Approve an application and automatically create a lease.
     * Route: POST /landlord/applications/{application}/approve
     *
     * WHAT HAPPENS ON APPROVAL:
     *   1. Application status → 'approved'
     *   2. All other PENDING/SHORTLISTED applications for same property → 'rejected'
     *   3. Lease record created with terms from the property
     *   4. First rent payment record created (status = 'unpaid')
     *   5. Property status → 'occupied'
     *
     * Everything is wrapped in a DB transaction — if anything fails,
     * nothing is committed and the state stays clean.
     */
    public function approve(Request $request, RentalApplication $application)
    {
        // Security check
        if ($application->property->landlord_id !== Auth::id()) {
            abort(403);
        }

        // Can only approve pending or shortlisted applications
        if (!in_array($application->status, ['pending', 'shortlisted'])) {
            return back()->with('error', 'This application cannot be approved in its current state.');
        }

        // Validate the lease start date provided by the landlord
        $request->validate([
            'lease_start_date' => ['required', 'date', 'after_or_equal:today'],
        ]);

        DB::transaction(function () use ($request, $application) {

            $property  = $application->property;
            $startDate = Carbon::parse($request->lease_start_date);
            $endDate   = Lease::calculateEndDate($startDate);

            /*
            |------------------------------------------------------------------
            | STEP 1: Mark this application as approved
            |------------------------------------------------------------------
            */
            $application->update(['status' => 'approved']);

            /*
            |------------------------------------------------------------------
            | STEP 2: Reject all other pending/shortlisted applications
            |          for the same property
            |------------------------------------------------------------------
            | We auto-reject so no other tenant is left waiting.
            | We add a generic landlord_note so tenants know why.
            */
            RentalApplication::where('property_id', $property->id)
                ->where('id', '!=', $application->id)
                ->whereIn('status', ['pending', 'shortlisted'])
                ->update([
                    'status'       => 'rejected',
                    'landlord_note' => 'Another applicant was selected for this property.',
                ]);

            /*
            |------------------------------------------------------------------
            | STEP 3: Create the Lease record
            |------------------------------------------------------------------
            | Lease terms are taken from the property's current settings.
            | They are LOCKED onto the lease so future property edits
            | don't affect active tenancies.
            */
            $lease = Lease::create([
                'property_id'     => $property->id,
                'tenant_id'       => $application->tenant_id,
                'landlord_id'     => $property->landlord_id,
                'application_id'  => $application->id,
                'rent_amount'     => $property->rent_amount,
                'rent_frequency'  => $property->rent_frequency,
                'caution_deposit' => $property->caution_deposit,
                'caution_paid'    => false,
                'start_date'      => $startDate,
                'end_date'        => $endDate,
                'status'          => 'active',
            ]);

            /*
            |------------------------------------------------------------------
            | STEP 4: Create the first rent payment record
            |------------------------------------------------------------------
            | The first payment is due on the lease start date.
            | status = 'unpaid' → tenant needs to pay via Paystack/Monnify.
            | The period_label is generated by the Lease model helper.
            */
            RentPayment::create([
                'lease_id'      => $lease->id,
                'tenant_id'     => $application->tenant_id,
                'landlord_id'   => $property->landlord_id,
                'amount_due'    => $property->rent_amount,
                'penalty_amount' => 0,
                'service_fee'   => 0, // Will be calculated by settings in Phase 4
                'amount_paid'   => 0,
                'due_date'      => $startDate,
                'period_label'  => $lease->generatePeriodLabel($startDate),
                'status'        => 'unpaid',
            ]);

            /*
            |------------------------------------------------------------------
            | STEP 5: Mark the property as 'occupied'
            |------------------------------------------------------------------
            | This removes it from public listings automatically.
            */
            $property->update(['status' => 'occupied']);
        });

        return redirect()->route('landlord.applications.index')
            ->with('success',
                "Application approved! A lease has been created for {$application->tenant->name}. " .
                "The property is now marked as occupied."
            );
    }

    /*
    |==========================================================================
    | LANDLORD — Shortlist Application
    |==========================================================================
    */

    /**
     * Mark an application as shortlisted for further review.
     * Route: POST /landlord/applications/{application}/shortlist
     * The tenant is NOT notified of shortlisting.
     */
    public function shortlist(RentalApplication $application)
    {
        if ($application->property->landlord_id !== Auth::id()) {
            abort(403);
        }

        if ($application->status !== 'pending') {
            return back()->with('error', 'Only pending applications can be shortlisted.');
        }

        $application->update(['status' => 'shortlisted']);

        return back()->with('success', "{$application->tenant->name}'s application has been shortlisted.");
    }

    /*
    |==========================================================================
    | LANDLORD — Reject Application
    |==========================================================================
    */

    /**
     * Reject an application with an optional note.
     * Route: POST /landlord/applications/{application}/reject
     * The tenant IS notified (notification will be wired in Phase 7).
     */
    public function reject(Request $request, RentalApplication $application)
    {
        if ($application->property->landlord_id !== Auth::id()) {
            abort(403);
        }

        if (!in_array($application->status, ['pending', 'shortlisted'])) {
            return back()->with('error', 'This application cannot be rejected in its current state.');
        }

        $request->validate([
            'landlord_note' => ['nullable', 'string', 'max:500'],
        ]);

        $application->update([
            'status'        => 'rejected',
            'landlord_note' => $request->landlord_note,
        ]);

        return back()->with('success', "{$application->tenant->name}'s application has been rejected.");
    }
}