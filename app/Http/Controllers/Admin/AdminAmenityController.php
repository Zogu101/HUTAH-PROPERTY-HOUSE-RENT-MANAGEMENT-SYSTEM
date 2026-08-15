<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Amenity;
use Illuminate\Http\Request;

/**
 * AdminAmenityController
 * -----------------------
 * Manages amenities and their categories from the admin panel.
 *
 * ROUTES (inside admin group prefix='admin', name='admin.'):
 *   GET    /admin/amenities              → index()
 *   POST   /admin/amenities              → store()
 *   PUT    /admin/amenities/{amenity}    → update()
 *   PATCH  /admin/amenities/{amenity}    → toggle()   (active/inactive)
 *   DELETE /admin/amenities/{amenity}    → destroy()
 */
class AdminAmenityController extends Controller
{
    /**
     * Show all amenities grouped by category.
     * Route: GET /admin/amenities
     */
    public function index()
    {
        $amenities = Amenity::orderBy('category')
            ->orderBy('name')
            ->get();

        return view('admin.amenities.index', compact('amenities'));
    }

    /**
     * Create a new amenity.
     * Route: POST /admin/amenities
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:100', 'unique:amenities,name'],
            'category' => ['required', 'string', 'max:50'],
            'icon'     => ['nullable', 'string', 'max:100'],
        ], [
            'name.unique' => 'An amenity with this name already exists.',
        ]);

        Amenity::create([
            'name'      => $validated['name'],
            'category'  => $validated['category'],
            'icon'      => $validated['icon'] ?? 'bi bi-star',
            'is_active' => true,
        ]);

        return back()->with('success',
            "\"{$validated['name']}\" added to {$validated['category']}."
        );
    }

    /**
     * Update an existing amenity.
     * Route: PUT /admin/amenities/{amenity}
     */
    public function update(Request $request, Amenity $amenity)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:100',
                           "unique:amenities,name,{$amenity->id}"],
            'category' => ['required', 'string', 'max:50'],
            'icon'     => ['nullable', 'string', 'max:100'],
        ]);

        $amenity->update([
            'name'     => $validated['name'],
            'category' => $validated['category'],
            'icon'     => $validated['icon'] ?? $amenity->icon,
        ]);

        return back()->with('success', "\"{$amenity->name}\" updated successfully.");
    }

    /**
     * Toggle an amenity between active and inactive.
     * Inactive amenities are hidden from the landlord property form.
     * Route: PATCH /admin/amenities/{amenity}
     */
    public function toggle(Amenity $amenity)
    {
        $amenity->update(['is_active' => !$amenity->is_active]);

        $status = $amenity->is_active ? 'activated' : 'deactivated';

        return back()->with('success',
            "\"{$amenity->name}\" has been {$status}."
        );
    }

    /**
     * Delete an amenity permanently.
     * Also detaches it from all properties via the pivot table.
     * Route: DELETE /admin/amenities/{amenity}
     */
    public function destroy(Amenity $amenity)
    {
        $name = $amenity->name;

        /*
        | Detach from all properties first to avoid FK constraint errors.
        | The property_amenities pivot records are removed safely.
        */
        $amenity->properties()->detach();
        $amenity->delete();

        return back()->with('success', "\"{$name}\" has been deleted.");
    }
}