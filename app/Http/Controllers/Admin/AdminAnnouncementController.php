<?php
// FILE: app/Http/Controllers/Admin/AdminAnnouncementController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * AdminAnnouncementController
 * ----------------------------
 * Super Admin creates and sends platform-wide announcements.
 */
class AdminAnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::with('createdBy')
            ->latest()
            ->paginate(15);

        return view('admin.announcements.index', compact('announcements'));
    }

    public function create()
    {
        return view('admin.announcements.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'           => ['required', 'string', 'max:150'],
            'body'            => ['required', 'string', 'min:20'],
            'target_audience' => ['required', 'in:all,landlords,tenants'],
        ]);

        /*
        | Create the announcement.
        | Mark as sent immediately for now.
        | In Phase 7 we'll dispatch a queued job to email all recipients.
        */
        Announcement::create([
            'created_by_id'   => Auth::id(),
            'title'           => $validated['title'],
            'body'            => $validated['body'],
            'target_audience' => $validated['target_audience'],
            'is_sent'         => true,
            'sent_at'         => now(),
        ]);

        return redirect()->route('admin.announcements.index')
            ->with('success',
                "Announcement \"{$validated['title']}\" created and sent to {$validated['target_audience']}."
            );
    }
}