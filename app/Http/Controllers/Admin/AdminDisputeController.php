<?php
// FILE: app/Http/Controllers/Admin/AdminDisputeController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dispute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * AdminDisputeController
 * -----------------------
 * Super Admin reviews and resolves disputes between landlords and tenants.
 */
class AdminDisputeController extends Controller
{
    public function index(Request $request)
    {
        $query = Dispute::with(['raisedBy', 'against', 'lease.property']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $disputes = $query->latest()->paginate(15);

        return view('admin.disputes.index', compact('disputes'));
    }

    public function show(Dispute $dispute)
    {
        $dispute->load(['raisedBy', 'against', 'lease.property', 'resolvedBy']);
        return view('admin.disputes.show', compact('dispute'));
    }

    /**
     * Admin marks a dispute as in_review.
     * Route: POST /admin/disputes/{dispute}/review
     */
    public function markReview(Dispute $dispute)
    {
        $dispute->update(['status' => 'in_review']);
        return back()->with('success', 'Dispute marked as under review.');
    }

    /**
     * Admin resolves a dispute with a decision.
     * Route: POST /admin/disputes/{dispute}/resolve
     */
    public function resolve(Request $request, Dispute $dispute)
    {
        $request->validate([
            'resolution' => ['required', 'string', 'min:20'],
        ], [
            'resolution.required' => 'Please provide your resolution decision.',
            'resolution.min'      => 'Resolution must be at least 20 characters.',
        ]);

        $dispute->update([
            'status'        => 'resolved',
            'resolution'    => $request->resolution,
            'resolved_by_id' => Auth::id(),
            'resolved_at'   => now(),
        ]);

        return back()->with('success', 'Dispute resolved successfully.');
    }

    /**
     * Close a resolved dispute.
     * Route: POST /admin/disputes/{dispute}/close
     */
    public function close(Dispute $dispute)
    {
        $dispute->update(['status' => 'closed']);
        return back()->with('success', 'Dispute closed.');
    }
}