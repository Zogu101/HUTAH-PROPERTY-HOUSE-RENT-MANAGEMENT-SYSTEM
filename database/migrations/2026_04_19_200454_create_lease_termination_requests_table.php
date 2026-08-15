<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Lease Termination Requests Table
 * ----------------------------------
 * Tracks early termination requests for active leases.
 * Either the landlord OR the tenant can initiate an early termination.
 * The other party must acknowledge before the lease is formally ended.
 *
 * FULL FLOW:
 *   1. One party submits a termination request (reason + proposed end date)
 *   2. The other party is notified
 *   3. Other party acknowledges → lease status changed to 'terminated'
 *      OR other party disputes → they can raise a formal dispute instead
 *
 * RELATIONSHIP:
 *   - Belongs to leases            → termination is FOR a specific lease
 *   - Belongs to users (requested_by_id) → who initiated the termination
 *   - Belongs to users (acknowledged_by_id) → who confirmed it (nullable)
 *
 * NOTE:
 *   This is separate from normal lease expiry (which is automatic).
 *   This table ONLY handles early/mutual terminations before end_date.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lease_termination_requests', function (Blueprint $table) {

            $table->id();

            /*
            | lease_id → the active lease being terminated early.
            | cascadeOnDelete() = request removed if lease is deleted.
            */
            $table->foreignId('lease_id')
                  ->constrained('leases')
                  ->cascadeOnDelete();

            /*
            | requested_by_id → the user (landlord OR tenant) who is
            | requesting to end the lease early.
            */
            $table->foreignId('requested_by_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // The reason given for wanting to end the lease early
            $table->text('reason');

            /*
            | proposed_end_date → the date the requesting party wants
            | the tenancy to end. The other party may negotiate this.
            */
            $table->date('proposed_end_date');

            /*
            |------------------------------------------------------------------
            | Request Status
            |------------------------------------------------------------------
            | 'pending'      → submitted, waiting for other party to respond
            | 'acknowledged' → other party agreed → lease will be terminated
            | 'disputed'     → other party does not agree → formal dispute raised
            | 'cancelled'    → requesting party withdrew their request
            */
            $table->enum('status', [
                'pending',
                'acknowledged',
                'disputed',
                'cancelled',
            ])->default('pending');

            /*
            | acknowledged_by_id → the other party who agreed to the termination.
            | NULL until they respond.
            */
            $table->foreignId('acknowledged_by_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // When the other party formally acknowledged/agreed
            $table->timestamp('acknowledged_at')->nullable();

            // Any notes from the acknowledging party
            $table->text('acknowledgement_note')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lease_termination_requests');
    }
};