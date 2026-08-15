<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Property Amenities Table (Pivot Table)
 * ----------------------------------------
 * This is the JOIN table for the Many-to-Many relationship
 * between properties and amenities.
 *
 * RELATIONSHIP TYPE: Many-to-Many
 *
 *   One PROPERTY can have MANY amenities (pool, CCTV, parking, water...)
 *   One AMENITY can belong to MANY properties
 *
 * Without this pivot table, you would need to store amenities as a
 * comma-separated string in properties — which is bad database design
 * and makes filtering by amenity impossible.
 *
 * With this table, finding all properties with a swimming pool is simply:
 *   PropertyAmenity::where('amenity_id', $poolId)->pluck('property_id')
 *
 * In Eloquent, this is a belongsToMany() relationship on both models.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_amenities', function (Blueprint $table) {

            $table->id();

            /*
            | property_id → the property that has this amenity
            | amenity_id  → the amenity the property has
            |
            | Together they form a unique pair — you cannot add the same
            | amenity to the same property twice (enforced by the unique constraint below).
            |
            | cascadeOnDelete() on both means:
            |   - Delete a property → its amenity links are removed
            |   - Delete an amenity → its property links are removed
            |   (The actual property/amenity records are untouched)
            */
            $table->foreignId('property_id')
                  ->constrained('properties')
                  ->cascadeOnDelete();

            $table->foreignId('amenity_id')
                  ->constrained('amenities')
                  ->cascadeOnDelete();

            /*
            | Composite unique constraint → prevents duplicate rows.
            | e.g. property 5 cannot have amenity 3 listed twice.
            */
            $table->unique(['property_id', 'amenity_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_amenities');
    }
};