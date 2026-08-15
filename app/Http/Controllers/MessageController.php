<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Lease;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * MessageController
 * ------------------
 * Handles in-app messaging between landlords and tenants.
 *
 * DESIGN:
 *   Messages are scoped to a lease (lease_id).
 *   Each landlord-tenant pair has ONE conversation thread per lease.
 *   This keeps messages organized — a landlord with 10 tenants
 *   has 10 separate threads, not one big mixed inbox.
 *
 * ROUTES:
 *   GET  /landlord/messages           → landlordInbox()   — all conversations
 *   GET  /landlord/messages/{lease}   → conversation()    — one thread
 *   POST /landlord/messages/{lease}   → send()            — send a message
 *
 *   GET  /tenant/messages             → tenantInbox()     — tenant's thread
 *   POST /tenant/messages/{lease}     → send()            — tenant sends
 */
class MessageController extends Controller
{
    /*
    |==========================================================================
    | LANDLORD — Inbox
    |==========================================================================
    */

    /**
     * Show the landlord's messaging inbox.
     * Lists all active leases with their latest message and unread count.
     * Route: GET /landlord/messages
     */
    public function landlordInbox()
    {
        /*
        | Get all active leases for this landlord.
        | For each lease we show the tenant name, property, last message,
        | and unread message count.
        */
        $leases = Lease::where('landlord_id', Auth::id())
            ->where('status', 'active')
            ->with(['tenant', 'property'])
            ->withCount([
                /*
                | Count unread messages WHERE this landlord is the receiver.
                | We only count messages sent TO the landlord that are unread.
                */
                'messages as unread_count' => fn($q) =>
                    $q->where('receiver_id', Auth::id())
                      ->where('is_read', false),
            ])
            ->get()
            ->map(function ($lease) {
                /*
                | Get the latest message for this lease to show as preview.
                */
                $lease->last_message = Message::where('lease_id', $lease->id)
                    ->latest()
                    ->first();
                return $lease;
            })
            /*
            | Sort: leases with unread messages first.
            */
            ->sortByDesc('unread_count');

        return view('landlord.messages.inbox', compact('leases'));
    }

    /*
    |==========================================================================
    | TENANT — Inbox (single thread)
    |==========================================================================
    */

    /**
     * Show the tenant's message thread with their landlord.
     * Route: GET /tenant/messages
     *
     * Tenants only have one active lease so we show their single thread directly.
     */
    public function tenantInbox()
    {
        /*
        | Find the tenant's active lease.
        | If no active lease, show empty state.
        */
        $lease = Lease::where('tenant_id', Auth::id())
            ->where('status', 'active')
            ->with(['landlord', 'property'])
            ->first();

        if (!$lease) {
            return view('tenant.messages.inbox', ['lease' => null, 'messages' => collect()]);
        }

        /*
        | Load all messages for this lease, oldest first (chronological).
        */
        $messages = Message::where('lease_id', $lease->id)
            ->with(['sender', 'receiver'])
            ->orderBy('created_at', 'asc')
            ->get();

        /*
        | Mark all messages from the landlord as read.
        | This clears the unread badge for the tenant.
        */
        Message::where('lease_id', $lease->id)
            ->where('receiver_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('tenant.messages.inbox', compact('lease', 'messages'));
    }

    /*
    |==========================================================================
    | SHARED — View Conversation Thread
    |==========================================================================
    */

    /**
     * Show a single conversation thread for the landlord.
     * Route: GET /landlord/messages/{lease}
     */
    public function conversation(Lease $lease)
    {
        /*
        | Security: landlord can only view their own lease threads.
        */
        if ($lease->landlord_id !== Auth::id()) {
            abort(403);
        }

        $lease->load(['tenant', 'property']);

        /*
        | Load all messages chronologically.
        */
        $messages = Message::where('lease_id', $lease->id)
            ->with('sender')
            ->orderBy('created_at', 'asc')
            ->get();

        /*
        | Mark all messages from the tenant as read (landlord opened thread).
        */
        Message::where('lease_id', $lease->id)
            ->where('receiver_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('landlord.messages.conversation', compact('lease', 'messages'));
    }

    /*
    |==========================================================================
    | SHARED — Send a Message
    |==========================================================================
    */

    /**
     * Send a message in a lease conversation thread.
     * Used by BOTH landlords and tenants.
     * Route: POST /landlord/messages/{lease}
     *        POST /tenant/messages/{lease}
     */
    public function send(Request $request, Lease $lease)
    {
        $userId = Auth::id();

        /*
        | Security: only the landlord or tenant on this lease can message.
        */
        if ($lease->landlord_id !== $userId && $lease->tenant_id !== $userId) {
            abort(403);
        }

        $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ], [
            'body.required' => 'Message cannot be empty.',
        ]);

        /*
        | Determine who is sending and who is receiving.
        | If the landlord sends → receiver is the tenant, and vice versa.
        */
        $receiverId = ($userId === $lease->landlord_id)
            ? $lease->tenant_id
            : $lease->landlord_id;

        Message::create([
            'sender_id'   => $userId,
            'receiver_id' => $receiverId,
            'lease_id'    => $lease->id,
            'body'        => $request->body,
            'is_read'     => false,
        ]);

        /*
        | Redirect back to the conversation.
        | Use the correct route based on who sent the message.
        */
        if ($userId === $lease->landlord_id) {
            return redirect()->route('landlord.messages.conversation', $lease)
                ->with('success', 'Message sent.');
        }

        return redirect()->route('tenant.messages.inbox')
            ->with('success', 'Message sent.');
    }

    /*
    |==========================================================================
    | UNREAD COUNT — For navbar badge
    |==========================================================================
    */

    /**
     * Get the unread message count for the logged-in user.
     * Used in the layout to show the badge count.
     * Called as a shared data method via AppServiceProvider (Phase 7).
     *
     * @return int
     */
    public static function unreadCount(): int
    {
        if (!auth()->check()) return 0;

        return Message::where('receiver_id', auth()->id())
            ->where('is_read', false)
            ->count();
    }
}