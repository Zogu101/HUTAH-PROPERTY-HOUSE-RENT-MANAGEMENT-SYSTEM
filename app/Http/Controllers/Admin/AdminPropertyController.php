<?php
// FILE: app/Http/Controllers/Admin/AdminPropertyController.php
 
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;
 
/**
 * AdminPropertyController
 * ------------------------
 * Admin view of all properties across the platform.
 * Read-only overview — admins don't create or edit properties,
 * but they can see all listings and flag issues.
 */
class AdminPropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::with(['landlord'])
            ->withCount(['applications', 'leases']);
 
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
 
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(fn($q) =>
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%")
                  ->orWhere('state', 'like', "%{$search}%")
            );
        }
 
        $properties = $query->latest()->paginate(15);
 
        return view('admin.properties.index', compact('properties'));
    }
}
 
