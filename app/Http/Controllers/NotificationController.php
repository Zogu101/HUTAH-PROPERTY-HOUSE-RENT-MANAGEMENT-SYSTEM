<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * NotificationController
 * -----------------------
 * Handles in-app notification bell for all roles.
 *
 * ROUTES (shared, inside auth+verified middleware):
 *   GET  /notifications              → index()        — full page
 *   POST /notifications/{id}/read    → markRead()     — mark one + redirect
 *   POST /notifications/mark-all-read → markAllRead() — mark all
 *   GET  /notifications/count        → count()        — JSON for AJAX
 */
class NotificationController extends Controller
{
    /**
     * Full notifications page — shows all notifications paginated.
     * Also marks all as read when the page is opened.
     */
    public function index()
    {
        $notifications = Auth::user()
            ->notifications()
            ->paginate(20);

        // Mark all as read when viewing the full page
        Auth::user()->unreadNotifications()->update(['read_at' => now()]);

        return view('shared.notifications', compact('notifications'));
    }

    /**
     * Mark a single notification as read and redirect to its URL.
     * Route: POST /notifications/{id}/read
     */
    public function markRead(string $id)
    {
        $notification = Auth::user()
            ->notifications()
            ->findOrFail($id);

        $notification->markAsRead();

        $url = $notification->data['url'] ?? null;

        return $url ? redirect($url) : back();
    }

    /**
     * Mark all unread notifications as read.
     * Route: POST /notifications/mark-all-read
     */
    public function markAllRead()
    {
        Auth::user()->unreadNotifications()->update(['read_at' => now()]);

        return back()->with('success', 'All notifications marked as read.');
    }

    /**
     * Return unread count as JSON — for optional AJAX badge refresh.
     * Route: GET /notifications/count
     */
    public function count()
    {
        return response()->json([
            'count' => Auth::user()->unreadNotifications()->count(),
        ]);
    }
}