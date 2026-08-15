<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Maintenance Requests Table
 * ---------------------------
 * Stores every maintenance issue reported by a tenant.
 * Creates a documented trail that protects both parties —
 * the tenant proves they reported it, the landlord proves
 * they responded.
 *
 * RELATIONSHIPS:
 *   - Belongs to leases          → One lease HAS MANY maintenance requests
 *   - Belongs to users/tenant    → request SUBMITTED BY a tenant
 *   - Belongs to properties      → issue is LOCATED AT a property
 *   - Has many maintenance_photos → photos uploaded with the request
 *
 * STATUS LIFECYCLE (in order):
 *   submitted → acknowledged → in_progress → resolved → closed
 *                                                  ↓
 *                                             (disputed if tenant disagrees)
 *
 * Each status change triggers a notification to the other party.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_requests', function (Blueprint $table) {

            $table->id();

            /*
            |------------------------------------------------------------------
            | Relationships
            |------------------------------------------------------------------
            */

            /*
            | lease_id → ties the request to an active tenancy.
            | This is important because:
            |   1. Only tenants with an active lease can submit requests
            |   2. Maintenance history is preserved even after tenancy ends
            |      (we use nullOnDelete so history is not wiped if lease deleted)
            */
            $table->foreignId('lease_id')
                  ->constrained('leases')
                  ->cascadeOnDelete();

            // The tenant who reported this issue
            $table->foreignId('tenant_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // The property where the issue exists
            // Stored directly for faster querying without joining through leases
            $table->foreignId('property_id')
                  ->constrained('properties')
                  ->cascadeOnDelete();

            /*
            |------------------------------------------------------------------
            | Request Details
            |------------------------------------------------------------------
            */

            // Short one-line summary of the problem
            // e.g. 'Leaking pipe in kitchen', 'No power in master bedroom'
            $table->string('title');

            /*
            | category → type of issue. Helps landlord route to right contractor.
            | 'plumbing'     → pipes, drains, water heater, taps
            | 'electrical'   → wiring, power, sockets, lighting
            | 'structural'   → walls, roof, ceiling, doors, windows
            | 'appliance'    → AC, fridge, cooker, water heater
            | 'pest_control' → insects, rodents, termites
            | 'cleaning'     → general cleaning, waste disposal
            | 'security'     → locks, gate, CCTV, fence
            | 'other'        → anything not in the above categories
            */
            $table->enum('category', [
                'plumbing',
                'electrical',
                'structural',
                'appliance',
                'pest_control',
                'cleaning',
                'security',
                'other',
            ]);

            /*
            | priority → how urgently the issue needs attention.
            | 'low'       → can wait a week or more (cosmetic issues)
            | 'medium'    → needs attention this week
            | 'high'      → urgent — affects daily living
            | 'emergency' → immediately dangerous (gas leak, flooding, no power)
            |
            | Emergency requests should trigger instant notifications
            | to the landlord via both in-app and email.
            */
            $table->enum('priority', [
                'low',
                'medium',
                'high',
                'emergency',
            ])->default('medium');

            // Full detailed description of the problem from the tenant
            $table->text('description');

            /*
            |------------------------------------------------------------------
            | Status Tracking
            |------------------------------------------------------------------
            | 'submitted'    → tenant just submitted it. Landlord notified.
            | 'acknowledged' → landlord confirmed they are aware
            | 'in_progress'  → landlord has started working on it
            | 'resolved'     → landlord marked it as fixed. Awaiting tenant confirmation.
            | 'closed'       → tenant confirmed it is fixed. Thread is closed.
            | 'disputed'     → tenant says it is NOT fixed. Back to in_progress.
            */
            $table->enum('status', [
                'submitted',
                'acknowledged',
                'in_progress',
                'resolved',
                'closed',
                'disputed',
            ])->default('submitted');

            /*
            | landlord_note → updates from the landlord at any status change.
            | e.g. 'Plumber scheduled for Thursday April 10th at 10am.'
            | Overwritten each time the landlord updates the status.
            | Full history is tracked in maintenance_status_logs (future feature).
            */
            $table->text('landlord_note')->nullable();

            /*
            | tenant_dispute_note → the tenant's explanation when they dispute
            | a resolution. e.g. "The pipe is still leaking on the left side."
            */
            $table->text('tenant_dispute_note')->nullable();

            // Timestamp when the landlord marked the issue as resolved
            $table->timestamp('resolved_at')->nullable();

            // Timestamp when the tenant confirmed and closed the request
            $table->timestamp('closed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_requests');
    }
};