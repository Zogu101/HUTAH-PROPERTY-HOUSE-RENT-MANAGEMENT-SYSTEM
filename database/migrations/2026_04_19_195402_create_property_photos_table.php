<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Property Photos Table
 * ----------------------
 * Stores photos uploaded for a property listing.
 * Separated into its own table because one property can have
 * multiple photos (up to 10 per your scope).
 *
 * RELATIONSHIP:
 *   Belongs to properties → One-to-Many
 *   One property HAS MANY photos.
 *   One photo BELONGS TO one property.
 *
 * WHY SEPARATE TABLE?
 *   If we stored photos in the properties table (e.g. photo1, photo2...photo10)
 *   we would waste columns and make querying hard. A separate table lets us
 *   add, remove, reorder, or set cover photos cleanly.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_photos', function (Blueprint $table) {

            $table->id();

            /*
            | property_id → links this photo to its property.
            | cascadeOnDelete() means when a property is deleted,
            | all its photos are automatically deleted from the DB too.
            | (You must also delete the actual files from storage separately
            | in your controller/model using Storage::delete())
            |
            | RELATIONSHIP: Many photos → One property (Many-to-One)
            */
            $table->foreignId('property_id')
                  ->constrained('properties')
                  ->cascadeOnDelete();

            /*
            | path → the file path in Laravel storage.
            | e.g. 'properties/photos/abc123.jpg'
            | Never store the full URL — store only the relative path.
            | In your Blade views, generate the URL with: Storage::url($photo->path)
            */
            $table->string('path');

            /*
            | is_cover → marks which photo is the main/thumbnail image.
            | Only ONE photo per property should have this set to TRUE.
            | This is the photo shown on property cards in search results.
            | Business rule enforced in the controller, not the database.
            */
            $table->boolean('is_cover')->default(false);

            /*
            | sort_order → controls the display order in the photo gallery.
            | Lower number = shown first.
            | e.g. 1, 2, 3, 4... — landlord can drag to reorder.
            */
            $table->unsignedInteger('sort_order')->default(0);

            // When this photo was uploaded
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_photos');
    }
};