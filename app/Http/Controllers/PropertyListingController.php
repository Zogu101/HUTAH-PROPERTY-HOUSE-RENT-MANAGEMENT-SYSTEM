<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\RentalApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * PropertyListingController
 * --------------------------
 * Handles the PUBLIC-FACING property pages.
 * These routes are accessible by EVERYONE — logged in or not.
 *
 * This is separate from PropertyController (which handles
 * landlord CRUD) to keep responsibilities clean:
 *
 *   PropertyListingController → public browsing (no auth)
 *   PropertyController        → landlord management (auth + role)
 *
 * ROUTES:
 *   GET /properties         → index() — Browse all available properties
 *   GET /properties/{id}    → show()  — View a single property detail
 */
class PropertyListingController extends Controller
{
    /*
    |==========================================================================
    | INDEX — Public Property Listings
    |==========================================================================
    */

    /**
     * Show the public property listings page with search and filters.
     * Route: GET /properties
     *
     * Only shows properties with status = 'available'.
     * Draft, occupied, and unavailable properties are hidden.
     */
    public function index(Request $request)
    {
        /*
        |----------------------------------------------------------------------
        | BUILD THE QUERY
        |----------------------------------------------------------------------
        | Start with only 'available' properties (status = 'available').
        | Eager load photos and amenities to avoid N+1 queries in the view.
        */
        $query = Property::where('status', 'available')
            ->with(['photos', 'amenities']);

        /*
        |----------------------------------------------------------------------
        | SEARCH — keyword search across title, description, city, address
        |----------------------------------------------------------------------
        */
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        /*
        |----------------------------------------------------------------------
        | FILTERS
        |----------------------------------------------------------------------
        */

        // Filter by Nigerian state
        if ($request->filled('state')) {
            $query->where('state', $request->state);
        }

        // Filter by property type (e.g. '3-Bedroom Flat')
        if ($request->filled('property_type')) {
            $query->where('property_type', $request->property_type);
        }

        // Filter by minimum bedrooms
        if ($request->filled('bedrooms')) {
            $query->where('bedrooms', '>=', (int) $request->bedrooms);
        }

        // Filter by maximum rent amount
        if ($request->filled('max_rent')) {
            $query->where('rent_amount', '<=', (float) $request->max_rent);
        }

        // Filter by rent frequency (array — multiple can be selected)
        if ($request->filled('frequency')) {
            $query->whereIn('rent_frequency', $request->frequency);
        }

        // Filter by furnishing (array)
        if ($request->filled('furnishing')) {
            $query->whereIn('furnishing', $request->furnishing);
        }

        // Filter by pet policy (array)
        if ($request->filled('pet_policy')) {
            $query->whereIn('pet_policy', $request->pet_policy);
        }

        /*
        |----------------------------------------------------------------------
        | SORTING
        |----------------------------------------------------------------------
        */
        $sort = $request->get('sort', 'latest');

        match($sort) {
            'price_asc'  => $query->orderBy('rent_amount', 'asc'),
            'price_desc' => $query->orderBy('rent_amount', 'desc'),
            default      => $query->latest(),
        };

        /*
        |----------------------------------------------------------------------
        | PAGINATE — 12 per page (3 columns × 4 rows)
        |----------------------------------------------------------------------
        */
        $properties = $query->paginate(12);

        /*
        |----------------------------------------------------------------------
        | TOTAL COUNT for the hero banner
        |----------------------------------------------------------------------
        */
        $totalProperties = Property::where('status', 'available')->count();

        /*
        |----------------------------------------------------------------------
        | DROPDOWN DATA for the search form
        |----------------------------------------------------------------------
        */
        $states = $this->nigerianStates();

        $propertyTypes = Property::where('status', 'available')
            ->distinct()
            ->orderBy('property_type')
            ->pluck('property_type')
            ->toArray();

        return view('properties.index', compact(
            'properties',
            'totalProperties',
            'states',
            'propertyTypes'
        ));
    }

    /*
    |==========================================================================
    | SHOW — Single Property Detail
    |==========================================================================
    */

    /**
     * Show the full detail page for one property.
     * Route: GET /properties/{property}
     *
     * Accessible to everyone. Shows full details, photos, amenities.
     * Shows Apply button to verified tenants.
     * Shows Edit button to the owning landlord.
     */
    public function show(Property $property)
    {
        /*
        | If the property is not available (draft, occupied, unavailable),
        | only the owning landlord can view it as a preview.
        | Everyone else gets a 404.
        */
        if ($property->status !== 'available') {
            if (!Auth::check() || Auth::id() !== $property->landlord_id) {
                abort(404, 'This property is not currently available.');
            }
        }

        /*
        | Eager load all relationships needed on the detail page.
        */
        $property->load(['photos' => function ($q) {
            $q->orderBy('sort_order');
        }, 'amenities', 'landlord']);

        /*
        |----------------------------------------------------------------------
        | CHECK IF TENANT HAS ALREADY APPLIED
        |----------------------------------------------------------------------
        */
        $hasApplied = false;

        if (Auth::check() && Auth::user()->isTenant()) {
            $hasApplied = RentalApplication::where('property_id', $property->id)
                ->where('tenant_id', Auth::id())
                ->whereNotIn('status', ['rejected'])
                ->exists();
        }

        /*
        |----------------------------------------------------------------------
        | STORE INTENDED URL FOR GUESTS — moved from Blade view to here
        |----------------------------------------------------------------------
        | CHANGE FROM ORIGINAL:
        |   Before — the Blade view had @php session(['url.intended' => ...]) @endphp
        |            inside the guest block. Side-effect logic in a view is wrong:
        |            it runs on every render, cannot be unit-tested, and is easy
        |            to miss when reading the controller logic.
        |
        |   After  — we store url.intended here in the controller, only for guests.
        |            Logged-in users are never affected.
        |
        | WHY WE DO THIS:
        |   When a guest clicks "Register to Apply" or "Sign in" from this page,
        |   Laravel's redirect()->intended() and our OtpVerificationController
        |   will read this session value after login/verification and send the
        |   user back to this property page automatically.
        */
        if (!Auth::check()) {
            session()->put('url.intended', url()->current());
        }

        /*
        |----------------------------------------------------------------------
        | SIMILAR PROPERTIES
        |----------------------------------------------------------------------
        */
        $similarProperties = Property::where('status', 'available')
            ->where('state', $property->state)
            ->where('id', '!=', $property->id)
            ->whereBetween('rent_amount', [
                $property->rent_amount * 0.5,
                $property->rent_amount * 1.5,
            ])
            ->with('photos')
            ->take(3)
            ->get();

        return view('properties.show', compact(
            'property',
            'hasApplied',
            'similarProperties'
        ));
    }

    /*
    |==========================================================================
    | LANDLORD SHOW — Preview from the landlord panel
    |==========================================================================
    */

    /**
     * Show a property preview from the landlord's dashboard.
     * Route: GET /landlord/properties/{property}/preview
     */
    public function landlordPreview(Property $property)
    {
        if ($property->landlord_id !== Auth::id()) {
            abort(403);
        }

        return redirect()->route('properties.show', $property);
    }

    /*
    |==========================================================================
    | PRIVATE HELPERS
    |==========================================================================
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