<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Messages Table
 * ---------------
 * Powers the in-app direct messaging system between landlords and tenants.
 * Every conversation is documented on the platform — replacing the need
 * for external WhatsApp chats or phone calls.
 *
 * RELATIONSHIPS:
 *   - Belongs to users (sender_id)   → message SENT BY a user
 *   - Belongs to users (receiver_id) → message RECEIVED BY a user
 *   - Belongs to leases (lease_id)   → conversation SCOPED TO a lease
 *
 * NOTE ON SELF-REFERENCING FOREIGN KEYS:
 *   Both sender_id and receiver_id point to the SAME users table.
 *   This is called a SELF-REFERENCING relationship.
 *   In Eloquent, you define two separate belongsTo() methods:
 *     public function sender()   { return $this->belongsTo(User::class, 'sender_id'); }
 *     public function receiver() { return $this->belongsTo(User::class, 'receiver_id'); }
 *
 * WHY TIE MESSAGES TO A LEASE?
 *   Scoping messages to a lease keeps conversations organized.
 *   If a landlord has 10 tenants, they have 10 separate message threads —
 *   one per lease. This prevents mixing up conversations between tenants.
 *   It also preserves the conversation history even after the lease ends,
 *   which is useful if a dispute arises later.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {

            $table->id();

            /*
            | sender_id → the user who sent this message.
            | Can be either a landlord or a tenant.
            | SELF-REFERENCING: points to users.id
            */
            $table->foreignId('sender_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            /*
            | receiver_id → the user who should receive this message.
            | Also SELF-REFERENCING: points to users.id
            | Together with sender_id, these two columns define
            | the direction of each message in a conversation thread.
            */
            $table->foreignId('receiver_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            /*
            | lease_id → the lease/tenancy this conversation belongs to.
            | All messages between a landlord and tenant for a specific
            | tenancy period are grouped under this lease_id.
            | nullOnDelete() → if a lease is deleted, messages stay
            | (preserves communication history for records/disputes)
            */
            $table->foreignId('lease_id')
                  ->nullable()
                  ->constrained('leases')
                  ->nullOnDelete();

            // The actual message content
            $table->text('body');

            /*
            | is_read → tracks whether the recipient has seen this message.
            | FALSE = unread (shows red badge in navigation bar)
            | TRUE  = read (marked when recipient opens the conversation)
            | Used to calculate the unread message count for the nav badge.
            */
            $table->boolean('is_read')->default(false);

            // When the message was sent — no updated_at needed for messages
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};