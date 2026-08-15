<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Message Model
 * --------------
 * Represents one message in the landlord-tenant messaging system.
 *
 * RELATIONSHIPS:
 *   - belongsTo User (sender)   → sent BY one user
 *   - belongsTo User (receiver) → received BY one user
 *   - belongsTo Lease           → scoped to one lease/tenancy
 *
 * NOTE: Both sender_id and receiver_id are SELF-REFERENCING foreign keys
 * — they both point to the users table.
 */
class Message extends Model
{
    // Messages are never updated — only created and read
    const UPDATED_AT = null;

    protected $fillable = [
        'sender_id',
        'receiver_id',
        'lease_id',
        'body',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    /**
     * Mark this message as read.
     * Called when the recipient opens the conversation.
     */
    public function markAsRead(): void
    {
        if (!$this->is_read) {
            $this->update(['is_read' => true]);
        }
    }

    /*
    |==========================================================================
    | RELATIONSHIPS
    |==========================================================================
    */

    /**
     * The user who SENT this message.
     * SELF-REFERENCING: points to users.id via sender_id
     */
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * The user who RECEIVED this message.
     * SELF-REFERENCING: points to users.id via receiver_id
     */
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    /**
     * The lease this message belongs to.
     * Scopes the message to a specific tenancy thread.
     */
    public function lease()
    {
        return $this->belongsTo(Lease::class);
    }
}