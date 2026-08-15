<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Disputes Table
 * ---------------
 * Stores formal disputes raised between landlords and tenants.
 * Both parties submit their version of events through the platform.
 * The Super Admin reviews both submissions and records a resolution.
 *
 * COMMON DISPUTE SCENARIOS:
 *   - Landlord refusing to return security deposit after lease ends
 *   - Tenant refusing to vacate after lease expiry
 *   - Landlord not resolving a maintenance issue
 *   - Tenant damaging property beyond normal wear and tear
 *
 * RELATIONSHIPS:
 *   - Belongs to leases          → dispute is tied to a specific tenancy
 *   - Belongs to users/raised_by → the user who opened the dispute
 *   - Belongs to users/against   → the user being disputed against
 *   - Belongs to users/resolved_by → the admin who resolved it (nullable)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('disputes', function (Blueprint $table) {

            $table->id();

            /*
            | lease_id → the tenancy this dispute is about.
            | nullOnDelete() → dispute record stays even if lease is deleted
            | (important for record keeping and future reference)
            */
            $table->foreignId('lease_id')
                  ->nullable()
                  ->constrained('leases')
                  ->nullOnDelete();

            /*
            | raised_by_id → the user (landlord OR tenant) who opened the dispute.
            | against_id   → the other party being disputed against.
            | Both are self-referencing FKs pointing to users.id
            */
            $table->foreignId('raised_by_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->foreignId('against_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            /*
            |------------------------------------------------------------------
            | Dispute Details
            |------------------------------------------------------------------
            */

            // Short title summarizing the dispute
            // e.g. 'Security deposit not returned', 'Tenant refused to vacate'
            $table->string('title');

            // Full explanation from the party who raised the dispute
            $table->text('description');

            /*
            | respondent_reply → the other party's response/version of events.
            | NULL until the other party submits their side.
            */
            $table->text('respondent_reply')->nullable();

            /*
            |------------------------------------------------------------------
            | Dispute Status
            |------------------------------------------------------------------
            | 'open'       → just submitted, awaiting other party's response
            | 'in_review'  → Super Admin is reviewing both submissions
            | 'resolved'   → Super Admin has made a decision
            | 'closed'     → formally closed (resolved or withdrawn)
            */
            $table->enum('status', [
                'open',
                'in_review',
                'resolved',
                'closed',
            ])->default('open');

            /*
            | resolution → the Super Admin's final decision and explanation.
            | e.g. "Landlord must return full deposit within 7 days based
            | on lease agreement clause 4.2 and payment records reviewed."
            */
            $table->text('resolution')->nullable();

            /*
            | resolved_by_id → the Super Admin who handled this dispute.
            | nullable() because it is empty until admin acts.
            | nullOnDelete() → if admin account deleted, resolution stays.
            */
            $table->foreignId('resolved_by_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // When the Super Admin formally resolved this dispute
            $table->timestamp('resolved_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disputes');
    }
};