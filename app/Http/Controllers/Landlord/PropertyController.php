<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Amenity;
use App\Models\PropertyPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * PropertyController
 * -------------------
 * Handles all property listing CRUD for the landlord.
 *
 * ROUTES (all under /landlord/* with auth + verified + role:landlord):
 *   GET    /landlord/properties            → index()   — My Properties list
 *   GET    /landlord/properties/create     → create()  — Add Property form
 *   POST   /landlord/properties            → store()   — Save new property
 *   GET    /landlord/properties/{id}/edit  → edit()    — Edit form
 *   PUT    /landlord/properties/{id}       → update()  — Save edits
 *   DELETE /landlord/properties/{id}       → destroy() — Delete property
 *   PATCH  /landlord/properties/{id}/status → updateStatus() — Change status
 *
 * SECURITY:
 *   Every action checks that the property belongs to the logged-in landlord.
 *   This prevents landlord A from editing landlord B's properties.
 */
class PropertyController extends Controller
{
    /*
    |==========================================================================
    | INDEX — My Properties List
    |==========================================================================
    */

    /**
     * Show the landlord's property listing table.
     * Route: GET /landlord/properties
     *
     * Loads all properties owned by the current landlord,
     * sorted by most recently updated, with their photos eager-loaded
     * to avoid N+1 query problems in the view.
     */
    public function index()
    {
        /*
        | with('photos') → eager loads all photos for each property in one query.
        | Without this, accessing $property->photos in the loop would fire
        | a separate SQL query per property (N+1 problem).
        |
        | withCount('applications') → adds applications_count to each property
        | so we can show how many applications each property has received.
        */
        $properties = Property::where('landlord_id', Auth::id())
            ->with(['photos'])
            ->withCount(['applications', 'leases'])
            ->latest()
            ->paginate(10);

        return view('landlord.properties.index', compact('properties'));
    }

    /*
    |==========================================================================
    | CREATE — Show Add Property Form (Step 1)
    |==========================================================================
    */

    /**
     * Show the Add Property form.
     * Route: GET /landlord/properties/create
     *
     * Loads all active amenities from the database so the landlord
     * can check which ones apply to their property.
     * Amenities are grouped by category for a better UI layout.
     */
    public function create()
    {
        /*
        | Fetch all active amenities ordered by category then name.
        | groupBy() is called on the Eloquent COLLECTION (after ->get())
        | not on the SQL query — so 'category' does not need to be in
        | ORDER BY at the database level, only in PHP memory.
        | We cast category to string with a fallback so null values
        | never become boolean 'true' keys when grouped.
        */
        $amenities = Amenity::where('is_active', true)
            ->orderBy('name')
            ->get()
            ->each(function ($amenity) {
                // Ensure category is always a non-null string before groupBy
                // null category becomes 'General' so groupBy never returns true
                $amenity->category = $amenity->category ?: 'General';
            })
            ->groupBy('category');
        /*
        | Nigerian states list for the state dropdown.
        | Hardcoded here rather than a DB table since states rarely change.
        */
        $states = $this->nigerianStates();

        return view('landlord.properties.create', compact('amenities', 'states'));
    }

    /*
    |==========================================================================
    | STORE — Save New Property
    |==========================================================================
    */

    /**
     * Validate and save a new property to the database.
     * Route: POST /landlord/properties
     *
     * FLOW:
     *   1. Validate all fields
     *   2. Create the Property record (status = 'draft' initially)
     *   3. Attach selected amenities via the pivot table
     *   4. Handle photo uploads
     *   5. Redirect to Step 2 (photo management) or My Properties
     */
    public function store(Request $request)
    {
        /*
        |----------------------------------------------------------------------
        | VALIDATION
        |----------------------------------------------------------------------
        | We validate every field according to its database column type.
        | 'nullable' means the field is optional but must be valid if provided.
        */
        $validated = $request->validate([
            // Basic Info
            'title'               => ['required', 'string', 'max:100'],
            'property_type'       => ['required', 'string', 'max:100'],
            'description'         => ['required', 'string', 'min:50'],

            // Location
            'state'               => ['required', 'string'],
            'city'                => ['required', 'string', 'max:100'],
            'address'             => ['required', 'string', 'max:255'],

            // Financial
            'rent_amount'         => ['required', 'numeric', 'min:1000'],
            'rent_frequency'      => ['required', Rule::in(['monthly', 'quarterly', 'bi_annually', 'annually'])],
            'caution_deposit'     => ['nullable', 'numeric', 'min:0'],
            'service_charge'      => ['nullable', 'numeric', 'min:0'],

            // Late Penalty
            'late_penalty_type'   => ['nullable', Rule::in(['percentage', 'fixed'])],
            'late_penalty_value'  => ['nullable', 'required_with:late_penalty_type', 'numeric', 'min:0'],

            // Physical Details
            'bedrooms'            => ['required', 'integer', 'min:0', 'max:20'],
            'bathrooms'           => ['required', 'integer', 'min:1', 'max:20'],
            'max_occupants'       => ['required', 'integer', 'min:1', 'max:50'],
            'furnishing'          => ['required', Rule::in(['furnished', 'semi_furnished', 'unfurnished'])],
            'pet_policy'          => ['required', Rule::in(['allowed', 'not_allowed', 'negotiable'])],

            // Availability
            'available_from'      => ['required', 'date', 'after_or_equal:today'],
            'rules'               => ['nullable', 'string', 'max:2000'],

            // Amenities (optional array of amenity IDs)
            'amenities'           => ['nullable', 'array'],
            'amenities.*'         => ['exists:amenities,id'],

            // Photos (optional at creation — can be added after)
            'photos'              => ['nullable', 'array', 'max:10'],
            'photos.*'            => ['image', 'mimes:jpeg,png,jpg,webp', 'max:3072'], // 3MB max per photo
        ], [
            // Custom error messages for better UX
            'title.required'         => 'Please give your property a title.',
            'description.min'        => 'Description must be at least 50 characters.',
            'rent_amount.min'        => 'Rent amount must be at least ₦1,000.',
            'available_from.after_or_equal' => 'The available date cannot be in the past.',
            'photos.*.max'           => 'Each photo must be under 3MB.',
        ]);

        /*
        |----------------------------------------------------------------------
        | CREATE THE PROPERTY
        |----------------------------------------------------------------------
        | We manually set landlord_id to Auth::id() — never trust user input
        | for ownership. The landlord can't fake a different landlord_id.
        */
        $property = Property::create([
            'landlord_id'        => Auth::id(),
            'title'              => $validated['title'],
            'property_type'      => $validated['property_type'],
            'description'        => $validated['description'],
            'state'              => $validated['state'],
            'city'               => $validated['city'],
            'address'            => $validated['address'],
            'rent_amount'        => $validated['rent_amount'],
            'rent_frequency'     => $validated['rent_frequency'],
            'caution_deposit'    => $validated['caution_deposit'] ?? null,
            'service_charge'     => $validated['service_charge'] ?? null,
            'late_penalty_type'  => $validated['late_penalty_type'] ?? null,
            'late_penalty_value' => $validated['late_penalty_value'] ?? null,
            'bedrooms'           => $validated['bedrooms'],
            'bathrooms'          => $validated['bathrooms'],
            'max_occupants'      => $validated['max_occupants'],
            'furnishing'         => $validated['furnishing'],
            'pet_policy'         => $validated['pet_policy'],
            'available_from'     => $validated['available_from'],
            'rules'              => $validated['rules'] ?? null,
            'status'             => 'draft', // Always starts as draft
        ]);

        /*
        |----------------------------------------------------------------------
        | ATTACH AMENITIES
        |----------------------------------------------------------------------
        | sync() replaces all existing pivot records with the new list.
        | If no amenities were selected, sync([]) clears them all.
        | This is the cleanest way to manage many-to-many on create/edit.
        */
        $property->amenities()->sync($validated['amenities'] ?? []);

        /*
        |----------------------------------------------------------------------
        | HANDLE PHOTO UPLOADS
        |----------------------------------------------------------------------
        | Each uploaded photo is stored in storage/app/public/properties/{id}/
        | We create a PropertyPhoto record for each one.
        | The first photo is automatically set as the cover photo.
        */
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $index => $photoFile) {
                /*
                | store() saves the file and returns the relative path.
                | e.g. 'properties/5/abc123.jpg'
                | 'public' disk → stored in storage/app/public/ → accessible via /storage/
                */
                $path = $photoFile->store(
                    'properties/' . $property->id,
                    'public'
                );

                PropertyPhoto::create([
                    'property_id' => $property->id,
                    'path'        => $path,
                    'is_cover'    => $index === 0, // First uploaded photo = cover
                    'sort_order'  => $index,
                ]);
            }
        }

        /*
        | Redirect to the property list with a success message.
        | We send them to My Properties where they can see their new draft
        | and choose to publish it (change status to 'available').
        */
        return redirect()->route('landlord.properties.index')
            ->with('success',
                "Property \"{$property->title}\" created as a draft. " .
                "Add photos and publish it when ready."
            );
    }

    /*
    |==========================================================================
    | EDIT — Show Edit Form
    |==========================================================================
    */

    /**
     * Show the edit form for an existing property.
     * Route: GET /landlord/properties/{property}/edit
     *
     * SECURITY: We verify the property belongs to the logged-in landlord
     * before showing the form. If not, we abort with 403 Forbidden.
     */
    public function edit(Property $property)
    {
        // Authorization check — this property must belong to this landlord
        $this->authorizeProperty($property);

        // Load relationships needed in the form
        $property->load(['amenities', 'photos']);

        // All amenities (grouped) for the checkboxes
        $amenities = Amenity::where('is_active', true)
            ->orderBy('category')
            ->orderBy('name')
            ->get()
            ->groupBy('category');

        // IDs of amenities already attached to this property
        // Used in Blade to pre-check the right checkboxes
        $selectedAmenities = $property->amenities->pluck('id')->toArray();

        $states = $this->nigerianStates();

        return view('landlord.properties.edit', compact(
            'property', 'amenities', 'selectedAmenities', 'states'
        ));
    }

    /*
    |==========================================================================
    | UPDATE — Save Edits
    |==========================================================================
    */

    /**
     * Save changes to an existing property.
     * Route: PUT /landlord/properties/{property}
     */
    public function update(Request $request, Property $property)
    {
        // Authorization check
        $this->authorizeProperty($property);

        /*
        | Same validation rules as store(), but available_from
        | can be the same as the existing date (not necessarily in future).
        */
        $validated = $request->validate([
            'title'               => ['required', 'string', 'max:100'],
            'property_type'       => ['required', 'string', 'max:100'],
            'description'         => ['required', 'string', 'min:50'],
            'state'               => ['required', 'string'],
            'city'                => ['required', 'string', 'max:100'],
            'address'             => ['required', 'string', 'max:255'],
            'rent_amount'         => ['required', 'numeric', 'min:1000'],
            'rent_frequency'      => ['required', Rule::in(['monthly', 'quarterly', 'bi_annually', 'annually'])],
            'caution_deposit'     => ['nullable', 'numeric', 'min:0'],
            'service_charge'      => ['nullable', 'numeric', 'min:0'],
            'late_penalty_type'   => ['nullable', Rule::in(['percentage', 'fixed'])],
            'late_penalty_value'  => ['nullable', 'required_with:late_penalty_type', 'numeric', 'min:0'],
            'bedrooms'            => ['required', 'integer', 'min:0', 'max:20'],
            'bathrooms'           => ['required', 'integer', 'min:1', 'max:20'],
            'max_occupants'       => ['required', 'integer', 'min:1', 'max:50'],
            'furnishing'          => ['required', Rule::in(['furnished', 'semi_furnished', 'unfurnished'])],
            'pet_policy'          => ['required', Rule::in(['allowed', 'not_allowed', 'negotiable'])],
            'available_from'      => ['required', 'date'],
            'rules'               => ['nullable', 'string', 'max:2000'],
            'amenities'           => ['nullable', 'array'],
            'amenities.*'         => ['exists:amenities,id'],
            'new_photos'          => ['nullable', 'array', 'max:10'],
            'new_photos.*'        => ['image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
        ]);

        // Update the property record
        $property->update([
            'title'              => $validated['title'],
            'property_type'      => $validated['property_type'],
            'description'        => $validated['description'],
            'state'              => $validated['state'],
            'city'               => $validated['city'],
            'address'            => $validated['address'],
            'rent_amount'        => $validated['rent_amount'],
            'rent_frequency'     => $validated['rent_frequency'],
            'caution_deposit'    => $validated['caution_deposit'] ?? null,
            'service_charge'     => $validated['service_charge'] ?? null,
            'late_penalty_type'  => $validated['late_penalty_type'] ?? null,
            'late_penalty_value' => $validated['late_penalty_value'] ?? null,
            'bedrooms'           => $validated['bedrooms'],
            'bathrooms'          => $validated['bathrooms'],
            'max_occupants'      => $validated['max_occupants'],
            'furnishing'         => $validated['furnishing'],
            'pet_policy'         => $validated['pet_policy'],
            'available_from'     => $validated['available_from'],
            'rules'              => $validated['rules'] ?? null,
        ]);

        // Sync amenities (replaces old pivot records with new selection)
        $property->amenities()->sync($validated['amenities'] ?? []);

        // Handle new photo uploads
        if ($request->hasFile('new_photos')) {
            $currentPhotoCount = $property->photos()->count();
            foreach ($request->file('new_photos') as $index => $photoFile) {
                $path = $photoFile->store('properties/' . $property->id, 'public');
                PropertyPhoto::create([
                    'property_id' => $property->id,
                    'path'        => $path,
                    'is_cover'    => $currentPhotoCount === 0 && $index === 0,
                    'sort_order'  => $currentPhotoCount + $index,
                ]);
            }
        }

        return redirect()->route('landlord.properties.index')
            ->with('success', "Property \"{$property->title}\" updated successfully.");
    }

    /*
    |==========================================================================
    | DESTROY — Delete Property
    |==========================================================================
    */

    /**
     * Delete a property and all its related files.
     * Route: DELETE /landlord/properties/{property}
     *
     * We only allow deletion of 'draft' properties.
     * If the property has active leases or applications, it cannot be deleted.
     */
    
// ONLY THE destroy() METHOD NEEDS UPDATING IN YOUR PropertyController.php
// Replace your existing destroy() method with this one:

    /**
     * Delete a property and all its related files.
     * Route: DELETE /landlord/properties/{property}
     *
     * DELETION RULES:
     *   ✅ draft       — can be deleted (not live, no tenants)
     *   ✅ unavailable — can be deleted (hidden, no tenants)
     *   ❌ available   — CANNOT be deleted (it's live and accepting applications)
     *   ❌ occupied    — CANNOT be deleted (active tenant)
     *
     * The property must be moved to 'draft' or 'unavailable' status
     * BEFORE it can be deleted.
     */
    public function destroy(Property $property)
    {
        $this->authorizeProperty($property);

        /*
        |----------------------------------------------------------------------
        | GUARD 1 — Only draft or unavailable properties can be deleted
        |----------------------------------------------------------------------
        | This is the CRITICAL guard that was missing before.
        | Without this, available properties with no applications
        | were being deleted when the edit form submitted incorrectly.
        */
        if (!in_array($property->status, ['draft', 'unavailable'])) {
            return back()->with('error',
                'Only draft or unavailable properties can be Edited. ' .
                'To Edit this property, first change its status to ' .
                '"Draft" or "Unavailable" from My Properties.'
            );
        }

        /*
        |----------------------------------------------------------------------
        | GUARD 2 — Cannot delete if there is an active lease
        |----------------------------------------------------------------------
        */
        if ($property->leases()->where('status', 'active')->exists()) {
            return back()->with('error',
                'Cannot delete/edit a property with an active lease. ' .
                'Please terminate the lease first.'
            );
        }

        /*
        |----------------------------------------------------------------------
        | GUARD 3 — Cannot delete if there are pending applications
        |----------------------------------------------------------------------
        */
        if ($property->applications()->whereIn('status', ['pending', 'shortlisted'])->exists()) {
            return back()->with('error',
                'Cannot delete/edit a property with pending applications. ' .
                'Please review all applications first.'
            );
        }

        /*
        | Delete all photos from storage then delete the property record.
        | The cascade on the DB removes PropertyPhoto records automatically.
        */
        foreach ($property->photos as $photo) {
            Storage::disk('public')->delete($photo->path);
        }

        Storage::disk('public')->deleteDirectory('properties/' . $property->id);

        $title = $property->title;
        $property->delete();

        return redirect()->route('landlord.properties.index')
            ->with('success', "Property \"{$title}\" has been deleted.");
    }

    /*
    |==========================================================================
    | UPDATE STATUS — Change property status
    |==========================================================================
    */

    /**
     * Update the status of a property (draft → available → unavailable, etc.)
     * Route: PATCH /landlord/properties/{property}/status
     *
     * STATUS RULES:
     *   - Can go to 'available' only if property has at least 1 photo
     *   - Cannot manually set to 'occupied' (that happens via lease creation)
     *   - Can always go back to 'unavailable' or 'draft'
     */
    public function updateStatus(Request $request, Property $property)
    {
        $this->authorizeProperty($property);

        $request->validate([
            'status' => ['required', Rule::in(['draft', 'available', 'unavailable'])],
        ]);

        $newStatus = $request->status;

        // Guard: must have at least one photo to publish
        if ($newStatus === 'available' && $property->photos()->count() === 0) {
            return back()->with('error',
                'Please add at least one photo before publishing your property.'
            );
        }

        $property->update(['status' => $newStatus]);

        $messages = [
            'available'   => "Property is now live and visible to tenants.",
            'draft'       => "Property moved back to draft. It is no longer visible to tenants.",
            'unavailable' => "Property hidden from listings.",
        ];

        return back()->with('success', $messages[$newStatus]);
    }

    /*
    |==========================================================================
    | DELETE PHOTO
    |==========================================================================
    */

    /**
     * Delete a single photo from a property.
     * Route: DELETE /landlord/properties/{property}/photos/{photo}
     */
    public function destroyPhoto(Property $property, PropertyPhoto $photo)
    {
        $this->authorizeProperty($property);

        // Make sure the photo actually belongs to this property
        if ($photo->property_id !== $property->id) {
            abort(403);
        }

        // Delete from disk
        Storage::disk('public')->delete($photo->path);

        // If this was the cover photo, reassign cover to next photo
        if ($photo->is_cover) {
            $nextPhoto = $property->photos()
                ->where('id', '!=', $photo->id)
                ->orderBy('sort_order')
                ->first();

            if ($nextPhoto) {
                $nextPhoto->update(['is_cover' => true]);
            }
        }

        $photo->delete();

        return back()->with('success', 'Photo removed successfully.');
    }

    /*
    |==========================================================================
    | SET COVER PHOTO
    |==========================================================================
    */

    /**
     * Set a photo as the cover photo for a property.
     * Route: PATCH /landlord/properties/{property}/photos/{photo}/cover
     */
    public function setCover(Property $property, PropertyPhoto $photo)
    {
        $this->authorizeProperty($property);

        if ($photo->property_id !== $property->id) {
            abort(403);
        }

        // Remove cover from all photos of this property
        $property->photos()->update(['is_cover' => false]);

        // Set the selected photo as cover
        $photo->update(['is_cover' => true]);

        return back()->with('success', 'Cover photo updated.');
    }

    /*
    |==========================================================================
    | PRIVATE HELPERS
    |==========================================================================
    */

    /**
     * Verify the property belongs to the current landlord.
     * If not, abort with 403 Forbidden.
     *
     * Called at the start of every action that modifies a property.
     * This is our authorization layer — prevents cross-landlord access.
     */
    private function authorizeProperty(Property $property): void
    {
        if ($property->landlord_id !== Auth::id()) {
            abort(403, 'You do not have permission to manage this property.');
        }
    }

    /**
     * Returns the list of Nigerian states for the state dropdown.
     * Sorted alphabetically. FCT (Abuja) is included.
     */
    private function nigerianStates(): array
    {
        return [
            'Abia', 'Adamawa', 'Akwa Ibom', 'Anambra', 'Bauchi', 'Bayelsa',
            'Benue', 'Borno', 'Cross River', 'Delta', 'Ebonyi', 'Edo',
            'Ekiti', 'Enugu', 'FCT (Abuja)', 'Gombe', 'Imo', 'Jigawa',
            'Kaduna', 'Kano', 'Katsina', 'Kebbi', 'Kogi', 'Kwara',
            'Lagos', 'Nasarawa', 'Niger', 'Ogun', 'Ondo', 'Osun',
            'Oyo', 'Plateau', 'Rivers', 'Sokoto', 'Taraba', 'Yobe', 'Zamfara',
        ];
    }
}