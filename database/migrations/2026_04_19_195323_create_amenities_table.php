<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Amenities Table
 * ----------------
 * Stores the list of property features/amenities that landlords can
 * select when creating a property listing.
 *
 * This table is MANAGED BY THE SUPER ADMIN only.
 * Examples: "Running Water", "Swimming Pool", "CCTV", "Solar Power"
 *
 * RELATIONSHIP:
 *   amenities → property_amenities ← properties
 *   This is a Many-to-Many relationship between properties and amenities.
 *   The property_amenities table is the PIVOT table connecting the two.
 *   One property can have many amenities.
 *   One amenity can belong to many properties.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('amenities', function (Blueprint $table) {

            $table->id(); // Auto-incrementing primary key (bigint)

            /*
            | name → The display name of the amenity.
            | Must be unique — we cannot have two amenities called "Swimming Pool".
            | Examples: 'Running Water', 'CCTV', 'Parking Space', 'Solar Power'
            */
            $table->string('name')->unique();

            /*
            | icon → Optional icon class or image path for display in the UI.
            | e.g. a Bootstrap icon class like 'bi-droplet' for water.
            | Makes the amenity checklist more visual for landlords and tenants.
            */
            $table->string('icon')->nullable();

            /*
            | is_active → Controls whether this amenity appears in the
            | property creation form for landlords.
            |
            | TRUE  = visible and selectable by landlords
            | FALSE = hidden — admin deactivated it (e.g. irrelevant amenity)
            |
            | Deactivating is safer than deleting — existing property
            | listings that already use this amenity are not broken.
            */
            $table->boolean('is_active')->default(true);

            $table->timestamps(); // created_at and updated_at
        });
    }

    public function down(): void
    {
        // Drop the table completely if we roll back this migration
        Schema::dropIfExists('amenities');
    }
};