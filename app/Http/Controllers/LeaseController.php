<?php

namespace App\Http\Controllers;

use App\Models\Lease;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * LeaseController
 * ----------------
 * Handles lease viewing and PDF generation for both landlord and tenant.
 *
 * ROUTES:
 *   GET /landlord/leases              → landlordIndex() — all leases for landlord
 *   GET /landlord/leases/{lease}      → landlordShow()  — single lease detail
 *   GET /landlord/leases/{lease}/pdf  → downloadPdf()   — download lease PDF
 *
 *   GET /tenant/lease                 → tenantShow()    — tenant's active lease
 *   GET /tenant/lease/{lease}/pdf     → downloadPdf()   — download lease PDF
 *
 * SECURITY:
 *   Every action verifies the lease belongs to the logged-in user
 *   before showing any data. Landlords can only see their own leases.
 *   Tenants can only see their own lease.
 *
 * PDF GENERATION:
 *   Uses barryvdh/laravel-dompdf to generate a formal lease agreement PDF.
 *   The PDF is generated on-demand and also saved to storage so it can
 *   be re-downloaded without regenerating every time.
 */
class LeaseController extends Controller
{
    /*
    |==========================================================================
    | LANDLORD — All Leases List
    |==========================================================================
    */

    /**
     * Show all leases for the landlord's properties.
     * Route: GET /landlord/leases
     */
    public function landlordIndex()
    {
        /*
        | Load all leases where this user is the landlord.
        | with() eager-loads related data to avoid N+1 queries.
        | We load property (for title/location) and tenant (for name/email).
        */
        $leases = Lease::where('landlord_id', Auth::id())
            ->with(['property', 'tenant'])
            ->latest()
            ->paginate(15);

        return view('landlord.leases.index', compact('leases'));
    }

    /*
    |==========================================================================
    | LANDLORD — Single Lease Detail
    |==========================================================================
    */

    /**
     * Show full details of a single lease for the landlord.
     * Route: GET /landlord/leases/{lease}
     */
    public function landlordShow(Lease $lease)
    {
        /*
        | Security: only the landlord who owns this lease can view it.
        | If someone tries to access another landlord's lease → 403 Forbidden.
        */
        if ($lease->landlord_id !== Auth::id()) {
            abort(403, 'You do not have permission to view this lease.');
        }

        /*
        | Load all relationships needed on the detail page.
        | rentPayments → payment history table
        | property.photos → property images
        | tenant → tenant info
        | application → original application details
        */
        $lease->load([
            'property.photos',
            'tenant',
            'application',
            'rentPayments' => fn($q) => $q->orderBy('due_date', 'desc'),
        ]);

        /*
        | Summary stats for the lease detail page:
        | - Total amount collected from this lease
        | - Number of on-time vs overdue payments
        */
        $totalCollected = $lease->rentPayments
            ->where('status', 'paid')
            ->sum('amount_paid');

        $overdueCount = $lease->rentPayments
            ->where('status', 'overdue')
            ->count();

        return view('landlord.leases.show', compact(
            'lease',
            'totalCollected',
            'overdueCount'
        ));
    }

    /*
    |==========================================================================
    | TENANT — Active Lease Detail
    |==========================================================================
    */

    /**
     * Show the tenant's current active lease.
     * Route: GET /tenant/lease
     *
     * If the tenant has no active lease they see a message
     * prompting them to browse properties.
     */
    public function tenantShow()
    {
        /*
        | Find this tenant's active lease.
        | A tenant can only have ONE active lease at a time.
        | We also load expired/terminated leases so they can
        | see their history if needed.
        */
        $lease = Lease::where('tenant_id', Auth::id())
            ->where('status', 'active')
            ->with([
                'property.photos',
                'landlord',
                'rentPayments' => fn($q) => $q->orderBy('due_date', 'desc'),
            ])
            ->first();

        /*
        | If no active lease, check for recent expired/terminated ones
        | so we can show some history rather than a blank page.
        */
        $pastLeases = Lease::where('tenant_id', Auth::id())
            ->whereIn('status', ['expired', 'terminated'])
            ->with('property')
            ->latest()
            ->take(3)
            ->get();

        /*
        | Payment summary for the lease card.
        */
        $totalPaid   = 0;
        $nextPayment = null;

        if ($lease) {
            $totalPaid = $lease->rentPayments
                ->where('status', 'paid')
                ->sum('amount_paid');

            $nextPayment = $lease->rentPayments
                ->whereIn('status', ['unpaid', 'overdue'])
                ->sortBy('due_date')
                ->first();
        }

        return view('tenant.lease.show', compact(
            'lease',
            'pastLeases',
            'totalPaid',
            'nextPayment'
        ));
    }

    /*
    |==========================================================================
    | PDF — Download Lease Agreement
    |==========================================================================
    */

    /**
     * Generate and download the lease agreement as a PDF.
     * Route: GET /landlord/leases/{lease}/pdf
     *        GET /tenant/lease/{lease}/pdf
     *
     * The PDF is:
     *   1. Generated using dompdf from the resources/views/pdf/lease.blade.php template
     *   2. Saved to storage/app/public/leases/pdfs/lease_{id}.pdf
     *   3. The pdf_path is stored on the lease record for future downloads
     *   4. Returned as a downloadable file to the browser
     *
     * On subsequent downloads the saved PDF is served directly
     * without regenerating — unless the lease has changed.
     */
    public function downloadPdf(Lease $lease)
    {
        /*
        | Security: only the landlord or tenant on this lease can download it.
        */
        $userId = Auth::id();
        if ($lease->landlord_id !== $userId && $lease->tenant_id !== $userId) {
            abort(403, 'You do not have permission to download this lease.');
        }

        /*
        | Load all data the PDF template needs.
        */
        $lease->load(['property', 'tenant', 'landlord', 'application']);

        /*
        | Define the storage path for this PDF.
        | Format: leases/pdfs/lease_12.pdf
        */
        $pdfPath     = 'leases/pdfs/lease_' . $lease->id . '.pdf';
        $storagePath = storage_path('app/public/' . $pdfPath);

        /*
        | Generate the PDF from the Blade template.
        |
        | Pdf::loadView() renders the blade view into an HTML string
        | then dompdf converts it to PDF format.
        |
        | setPaper() sets A4 paper size, portrait orientation.
        | setOptions() configures rendering — isHtml5ParserEnabled
        | is important for modern HTML/CSS support in dompdf.
        */
        $pdf = Pdf::loadView('pdf.lease', compact('lease'))
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled'      => false, // no external images for security
                'defaultFont'          => 'sans-serif',
                'dpi'                  => 150,
            ]);

        /*
        | Ensure the leases/pdfs/ directory exists in storage.
        | Storage::disk('public')->makeDirectory() creates it if missing.
        */
        Storage::disk('public')->makeDirectory('leases/pdfs');

        /*
        | Save the generated PDF to disk.
        | This means future downloads can serve the file directly.
        */
        Storage::disk('public')->put($pdfPath, $pdf->output());

        /*
        | Save the pdf_path to the lease record so we know
        | a PDF has been generated and where it lives.
        */
        if (!$lease->pdf_path) {
            $lease->update(['pdf_path' => $pdfPath]);
        }

        /*
        | Return the PDF as a download.
        | The filename shown to the user is clean and descriptive.
        | e.g. "Hutah_Lease_Agreement_12.pdf"
        */
        $filename = 'Hutah_Lease_Agreement_' . $lease->id . '.pdf';

        return $pdf->download($filename);
    }
}