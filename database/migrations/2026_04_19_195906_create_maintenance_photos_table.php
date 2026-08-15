<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Maintenance Photos Table
 * -------------------------
 * Stores photos uploaded with a maintenance request.
 * Separated into its own table because one request can have
 * up to 5 photos (per your project scope).
 *
 * RELATIONSHIP:
 *   Belongs to maintenance_requests → One-to-Many
 *   One maintenance request HAS MANY photos.
 *   One photo BELONGS TO one maintenance request.
 *
 * WHY THIS MATTERS:
 *   Photos help the landlord understand the problem without
 *   needing to visit first. A photo of a leaking pipe tells
 *   the landlord immediately what kind of contractor to send.
 *   Photos also serve as evidence if a dispute arises later.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_photos', function (Blueprint $table) {

            $table->id();

            /*
            | maintenance_request_id → links this photo to its request.
            | cascadeOnDelete() → when a request is deleted, its photos
            | are removed from the database automatically.
            | Also delete the actual files from storage in your model/controller.
            */
            $table->foreignId('maintenance_request_id')
                  ->constrained('maintenance_requests')
                  ->cascadeOnDelete();

            /*
            | path → storage path to the uploaded image.
            | e.g. 'maintenance/photos/req_7_photo_1.jpg'
            | Generate the public URL in Blade with: Storage::url($photo->path)
            */
            $table->string('path');

            /*
            | original_name → the filename as uploaded by the tenant.
            | e.g. 'leaking_pipe_photo.jpg'
            | We rename files on upload to prevent conflicts,
            | but store the original name for display.
            */
            $table->string('original_name')->nullable();

            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_photos');
    }
};