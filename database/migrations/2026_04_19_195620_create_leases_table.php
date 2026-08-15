<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Leases Table
 * -------------
 * The central table of the financial and tenancy side of the system.
 * A lease is created automatically when a landlord approves an application.
 *
 * RELATIONSHIPS:
 *   - Belongs to properties    (property_id)    → One-to-Many
 *   - Belongs to users/tenant  (tenant_id)       → One-to-Many
 *   - Belongs to users/landlord(landlord_id)     → One-to-Many
 *   - Belongs to rental_applications             → One-to-One
 *     (one approved application = exactly one lease)
 *
 *   - Has many rent_payments        → lease generates payment records
 *   - Has many additional_invoices  → extra charges tied to this lease
 *   - Has many maintenance_requests → issues reported during this lease
 *   - Has many messages             → conversations scoped to this lease
 *   - Has one lease_termination_request (if ended early)
 *
 * KEY DESIGN DECISION:
 *   We store rent_amount and rent_frequency DIRECTLY on the lease,
 *   even though they also exist on the property.
 *   WHY? Because if a landlord later changes the rent on the property,
 *   we do NOT want historical leases to change. The lease terms are
 *   LOCKED IN at the time of creation and never change.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leases', function (Blueprint $table) {

            $table->id();

            /*
            |------------------------------------------------------------------
            | Relationships — Who, What, From Which Application
            |------------------------------------------------------------------
            */

            // The property being rented
            $table->foreignId('property_id')
                  ->constrained('properties')
                  ->cascadeOnDelete();

            // The tenant occupying the property
            $table->foreignId('tenant_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // The landlord who owns the property
            // Stored here for fast querying — avoids joining through properties
            $table->foreignId('landlord_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            /*
            | application_id → the approved application that created this lease.
            | This is a ONE-TO-ONE relationship:
            |   One application → becomes exactly one lease.
            | nullOnDelete() → if the application record is ever deleted,
            | the lease stays intact (we do not lose tenancy history).
            */
            $table->foreignId('application_id')
                  ->nullable()
                  ->constrained('rental_applications')
                  ->nullOnDelete();

            /*
            |------------------------------------------------------------------
            | Locked Financial Terms
            |------------------------------------------------------------------
            | These are COPIED from the property at lease creation time.
            | They do NOT change even if the landlord edits the property later.
            | This protects the tenant — they agreed to these specific terms.
            */
            $table->decimal('rent_amount', 10, 2);
            $table->enum('rent_frequency', [
                'monthly',
                'quarterly',
                'bi_annually',
                'annually',
            ]);
            $table->decimal('caution_deposit', 10, 2)->nullable();

            /*
            | caution_paid → tracks whether the security deposit has been paid.
            | FALSE by default — marked TRUE when tenant pays it.
            | Managed separately from regular rent payments.
            */
            $table->boolean('caution_paid')->default(false);

            /*
            |------------------------------------------------------------------
            | Lease Duration
            |------------------------------------------------------------------
            */

            // The agreed start date of the tenancy
            $table->date('start_date');

            /*
            | end_date → calculated automatically at lease creation.
            | Formula: start_date + 1 year (standard Nigerian tenancy)
            | For monthly rent starting April 1 2025 → end_date = March 31 2026
            */
            $table->date('end_date');

            /*
            |------------------------------------------------------------------
            | Lease Status
            |------------------------------------------------------------------
            | 'active'     → tenancy is currently running
            | 'expired'    → end_date passed (set by daily scheduled job)
            | 'terminated' → ended early by either party
            */
            $table->enum('status', [
                'active',
                'expired',
                'terminated',
            ])->default('active');

            // Set when the lease is ended before the end_date
            $table->timestamp('terminated_at')->nullable();

            // Reason recorded if terminated early
            $table->text('termination_reason')->nullable();

            /*
            | pdf_path → path to the auto-generated lease agreement PDF.
            | e.g. 'leases/pdfs/lease_12_2025.pdf'
            | Generated automatically when lease is created.
            | Both landlord and tenant can download this any time.
            */
            $table->string('pdf_path')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leases');
    }
};