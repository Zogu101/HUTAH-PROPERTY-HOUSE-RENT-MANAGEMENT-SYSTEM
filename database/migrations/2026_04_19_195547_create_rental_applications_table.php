<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Rental Applications Table
 * --------------------------
 * Stores every application a tenant submits for a property.
 *
 * RELATIONSHIPS:
 *   - Belongs to properties (property_id) → Many applications per property
 *   - Belongs to users/tenant (tenant_id) → One tenant submits many applications
 *   - Has one lease → An approved application becomes exactly one lease
 *   - Has many application_documents → Supporting files uploaded with application
 *
 * BUSINESS RULE:
 *   A tenant can only have ONE active application per property.
 *   Enforced by the unique constraint on [property_id, tenant_id].
 *
 *   When an application is APPROVED:
 *     1. A lease record is created automatically
 *     2. All OTHER pending applications for the same property are rejected
 *     3. The property status changes to 'occupied'
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rental_applications', function (Blueprint $table) {

            $table->id();

            /*
            | property_id → the property being applied for.
            | cascadeOnDelete() = if a property is deleted, its applications go too.
            */
            $table->foreignId('property_id')
                  ->constrained('properties')
                  ->cascadeOnDelete();

            /*
            | tenant_id → the tenant who submitted this application.
            | cascadeOnDelete() = if a tenant account is deleted, their applications go.
            */
            $table->foreignId('tenant_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            /*
            | Unique constraint → one tenant can only apply once per property.
            | If they try to apply again, the controller catches this and shows
            | their existing application status instead.
            */
            $table->unique(['property_id', 'tenant_id']);

            /*
            |------------------------------------------------------------------
            | Application Form Fields
            |------------------------------------------------------------------
            | These are filled in by the tenant during the application process.
            | Some are pre-filled from their profile.
            */

            // Where the tenant currently lives
            $table->string('current_address');

            $table->enum('occupation', [
                'employed',
                'self_employed',
                'student',
                'unemployed',
            ]);

            // Employer or business name — only relevant if employed/self-employed
            $table->string('employer_name')->nullable();

            // Income bracket selected from a dropdown
            // e.g. "Below ₦100,000", "₦100,000 – ₦300,000", "Above ₦500,000"
            $table->string('income_range');

            // Total number of people who will live in the property
            $table->unsignedTinyInteger('num_occupants')->default(1);

            // Whether the applicant has pets — important for pet_policy check
            $table->boolean('has_pets')->default(false);

            // The date the tenant wants to move in
            $table->date('preferred_move_in');

            // Optional personal introduction or questions to the landlord
            $table->text('message')->nullable();

            /*
            |------------------------------------------------------------------
            | Application Status
            |------------------------------------------------------------------
            | Tracks where the application is in the review process:
            |
            | 'pending'     → just submitted, landlord has not acted yet
            | 'shortlisted' → landlord flagged for further review (tenant not told)
            | 'approved'    → landlord approved → triggers lease creation
            | 'rejected'    → landlord rejected → tenant is notified
            */
            $table->enum('status', [
                'pending',
                'shortlisted',
                'approved',
                'rejected',
            ])->default('pending');

            // Optional note from landlord explaining rejection reason
            $table->text('landlord_note')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_applications');
    }
};