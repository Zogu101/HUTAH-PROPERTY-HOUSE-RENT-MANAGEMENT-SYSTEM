<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Properties Table
 * -----------------
 * The core table of the entire system. Every property listing lives here.
 *
 * RELATIONSHIPS:
 *   - Belongs to users (landlord_id) → One landlord owns many properties
 *     Type: Many-to-One (from properties side) / One-to-Many (from users side)
 *
 *   - Has many property_photos       → One property has many photos
 *   - Has many property_amenities    → Pivot to amenities table
 *   - Has many rental_applications   → Tenants apply to this property
 *   - Has many leases                → Property can have leases over time
 *   - Has many maintenance_requests  → Issues reported at this property
 *   - Has many property_expenses     → Costs logged against this property
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {

            $table->id();

            /*
            |------------------------------------------------------------------
            | Ownership
            |------------------------------------------------------------------
            | landlord_id links this property to the user who owns it.
            | foreignId() creates a bigint unsigned column.
            | constrained('users') adds the foreign key constraint to users.id
            | cascadeOnDelete() means if a landlord's account is deleted,
            | all their properties are also deleted automatically.
            |
            | RELATIONSHIP: Many properties → One landlord (Many-to-One)
            */
            $table->foreignId('landlord_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            /*
            |------------------------------------------------------------------
            | Basic Property Info
            |------------------------------------------------------------------
            */

            // Short descriptive name. Max 100 characters.
            // e.g. "Spacious 3-Bedroom Flat in Lekki Phase 1"
            $table->string('title', 100);

            /*
            | property_type → the category of the property.
            | Stored as a string (not enum) to allow Super Admin to manage
            | the list from the admin panel in the future without
            | needing a new migration every time a type is added.
            | e.g. '3-Bedroom Flat', 'Duplex', 'Studio Apartment'
            */
            $table->string('property_type');

            /*
            | description → Full rich-text description written by the landlord.
            | longText allows up to 4GB of text — more than enough for any
            | property description, including HTML formatting from the editor.
            */
            $table->longText('description');

            /*
            |------------------------------------------------------------------
            | Location
            |------------------------------------------------------------------
            */
            $table->string('state');    // Nigerian state e.g. 'Lagos', 'Abuja'
            $table->string('city');     // Area e.g. 'Lekki Phase 1', 'Wuse Zone 5'
            $table->string('address');  // Full street address

            /*
            |------------------------------------------------------------------
            | Financial Terms
            |------------------------------------------------------------------
            | decimal(10, 2) means up to 10 digits total, 2 decimal places.
            | e.g. 99999999.99 — handles any realistic Nigerian property price.
            */

            // The rent amount due per payment cycle
            $table->decimal('rent_amount', 10, 2);

            /*
            | rent_frequency → how often rent is due.
            | This drives everything: due date calculation, lease end date,
            | payment record generation, reminder scheduling.
            */
            $table->enum('rent_frequency', [
                'monthly',      // Every 1 month
                'quarterly',    // Every 3 months
                'bi_annually',  // Every 6 months
                'annually',     // Every 12 months
            ]);

            /*
            | caution_deposit → upfront security deposit.
            | NULL if the landlord does not require one.
            | Collected alongside the first rent payment.
            */
            $table->decimal('caution_deposit', 10, 2)->nullable();

            /*
            | service_charge → optional estate/maintenance fee per cycle.
            | e.g. estate association dues, security levy, generator fund.
            | Added on top of rent when due.
            */
            $table->decimal('service_charge', 10, 2)->nullable();

            /*
            |------------------------------------------------------------------
            | Late Payment Penalty
            |------------------------------------------------------------------
            | Two columns work together to define penalty rules:
            |
            | late_penalty_type  → HOW penalty is calculated
            |   'percentage' = X% of rent per week late
            |   'fixed'      = flat ₦X per week late
            |
            | late_penalty_value → the actual number
            |   If type is 'percentage' and value is 5 → 5% per week
            |   If type is 'fixed' and value is 5000   → ₦5,000 per week
            |
            | Both are nullable — if null, no penalty is applied.
            */
            $table->enum('late_penalty_type', ['percentage', 'fixed'])->nullable();
            $table->decimal('late_penalty_value', 8, 2)->nullable();

            /*
            |------------------------------------------------------------------
            | Physical Details
            |------------------------------------------------------------------
            */
            // 0 means self-contained (no separate bedroom)
            $table->unsignedTinyInteger('bedrooms')->default(1);
            $table->unsignedTinyInteger('bathrooms')->default(1);

            // Maximum number of people allowed to live in the property
            $table->unsignedTinyInteger('max_occupants')->default(2);

            $table->enum('furnishing', [
                'furnished',
                'semi_furnished',
                'unfurnished',
            ])->default('unfurnished');

            $table->enum('pet_policy', [
                'allowed',
                'not_allowed',
                'negotiable',
            ])->default('not_allowed');

            /*
            |------------------------------------------------------------------
            | Availability
            |------------------------------------------------------------------
            */
            // The date from which the property is available for occupancy
            $table->date('available_from');

            /*
            | rules → custom house rules set by the landlord.
            | e.g. "No parties after 10pm. No smoking indoors."
            | Text (65,535 chars) is enough for any reasonable rules list.
            */
            $table->text('rules')->nullable();

            /*
            |------------------------------------------------------------------
            | Listing Status
            |------------------------------------------------------------------
            | Controls visibility and availability of the property:
            |
            | 'draft'       → landlord is still filling in details. Not visible.
            | 'available'   → published and open for tenant applications.
            | 'occupied'    → a tenant is currently renting. Hidden from search.
            | 'unavailable' → landlord manually hid it (renovation, off-market).
            */
            $table->enum('status', [
                'draft',
                'available',
                'occupied',
                'unavailable',
            ])->default('draft');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};