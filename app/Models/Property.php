<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Property Model
 * ---------------
 * Represents a property listing created by a landlord.
 *
 * RELATIONSHIPS:
 *   - belongsTo User (landlord)       → property is owned by one landlord
 *   - hasMany PropertyPhoto           → property has many photos
 *   - belongsToMany Amenity           → via property_amenities pivot table
 *   - hasMany RentalApplication       → property receives many applications
 *   - hasMany Lease                   → property can have leases over time
 *   - hasMany MaintenanceRequest      → issues reported at this property
 *   - hasMany PropertyExpense         → costs logged against this property
 */
class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'landlord_id',
        'title',
        'property_type',
        'description',
        'state',
        'city',
        'address',
        'rent_amount',
        'rent_frequency',
        'caution_deposit',
        'service_charge',
        'late_penalty_type',
        'late_penalty_value',
        'bedrooms',
        'bathrooms',
        'max_occupants',
        'furnishing',
        'pet_policy',
        'available_from',
        'rules',
        'status',
    ];

    protected $casts = [
        'rent_amount'       => 'decimal:2',
        'caution_deposit'   => 'decimal:2',
        'service_charge'    => 'decimal:2',
        'late_penalty_value'=> 'decimal:2',
        'available_from'    => 'date',
        'bedrooms'          => 'integer',
        'bathrooms'         => 'integer',
        'max_occupants'     => 'integer',
    ];

    /*
    |==========================================================================
    | STATUS HELPER METHODS
    |==========================================================================
    */

    /** Check if this property is publicly visible to tenants */
    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    /** Check if a tenant is currently occupying this property */
    public function isOccupied(): bool
    {
        return $this->status === 'occupied';
    }

    /** Check if this property is still being set up by the landlord */
    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    /**
     * Get formatted rent amount with frequency label.
     * Usage in Blade: {{ $property->formattedRent() }}
     * Output example: "₦150,000 / month"
     */
    public function formattedRent(): string
    {
        $frequency = match($this->rent_frequency) {
            'monthly'     => 'month',
            'quarterly'   => 'quarter',
            'bi_annually' => '6 months',
            'annually'    => 'year',
            default       => $this->rent_frequency,
        };

        return '₦' . number_format($this->rent_amount, 2) . ' / ' . $frequency;
    }

    /**
     * Get the cover photo for this property.
     * Returns the photo marked as cover, or the first photo, or null.
     *
     * Usage in Blade: <img src="{{ $property->coverPhoto?->url }}">
     */
    public function coverPhoto()
    {
        return $this->photos()->where('is_cover', true)->first()
            ?? $this->photos()->orderBy('sort_order')->first();
    }

    /**
     * Get the URL of the cover photo, or a placeholder.
     * Usage in Blade: <img src="{{ $property->getCoverPhotoUrl() }}">
     */
    public function getCoverPhotoUrl(): string
    {
        $cover = $this->coverPhoto();

        return $cover
            ? asset('storage/' . $cover->path)
            : asset('images/property-placeholder.jpg');
    }

    /**
     * Get the active lease for this property (if any).
     * Usage: $property->activeLease()
     */
    public function activeLease()
    {
        return $this->leases()->where('status', 'active')->first();
    }

    /**
     * Calculate the late penalty amount for a given number of days overdue.
     * Returns 0 if no penalty is configured for this property.
     *
     * @param int $daysOverdue — how many days past the due date
     * @return float — the penalty amount in Naira
     */
    public function calculatePenalty(int $daysOverdue): float
    {
        if (!$this->late_penalty_type || !$this->late_penalty_value) {
            return 0;
        }

        // Convert days to weeks (penalty is per week in the scope)
        $weeksLate = ceil($daysOverdue / 7);

        if ($this->late_penalty_type === 'percentage') {
            // e.g. 5% of ₦100,000 rent × 2 weeks = ₦10,000
            return ($this->rent_amount * ($this->late_penalty_value / 100)) * $weeksLate;
        }

        // Fixed amount per week
        // e.g. ₦5,000 × 3 weeks = ₦15,000
        return $this->late_penalty_value * $weeksLate;
    }

    /*
    |==========================================================================
    | RELATIONSHIPS
    |==========================================================================
    */

    /**
     * This property BELONGS TO one landlord (the user who owns it).
     * RELATIONSHIP TYPE: Many-to-One
     * Usage: $property->landlord → returns the User (landlord)
     */
    public function landlord()
    {
        return $this->belongsTo(User::class, 'landlord_id');
    }

    /**
     * This property HAS MANY photos.
     * RELATIONSHIP TYPE: One-to-Many
     * Usage: $property->photos → collection of PropertyPhoto models
     *        $property->photos()->orderBy('sort_order')->get()
     */
    public function photos()
    {
        return $this->hasMany(PropertyPhoto::class);
    }

    /**
     * This property HAS MANY amenities through the pivot table.
     * RELATIONSHIP TYPE: Many-to-Many (via property_amenities)
     *
     * Usage: $property->amenities → collection of Amenity models
     *        $property->amenities()->pluck('name') → ['Running Water', 'CCTV']
     *
     * In your controller to attach amenities:
     *   $property->amenities()->sync($request->amenity_ids)
     */
    public function amenities()
    {
        return $this->belongsToMany(
            Amenity::class,         // The related model
            'property_amenities',   // The pivot table name
            'property_id',          // FK on pivot pointing to THIS model
            'amenity_id'            // FK on pivot pointing to RELATED model
        );
    }

    /**
     * This property HAS MANY rental applications from tenants.
     * RELATIONSHIP TYPE: One-to-Many
     * Usage: $property->applications → all applications
     *        $property->applications()->where('status', 'pending')->get()
     */
    public function applications()
    {
        return $this->hasMany(RentalApplication::class);
    }

    /**
     * This property HAS MANY leases over its lifetime.
     * RELATIONSHIP TYPE: One-to-Many
     *
     * A property can have multiple leases over time —
     * one after the other as different tenants come and go.
     * Only ONE should be 'active' at any time.
     *
     * Usage: $property->leases → all leases (past and present)
     */
    public function leases()
    {
        return $this->hasMany(Lease::class);
    }

    /**
     * This property HAS MANY maintenance requests.
     * RELATIONSHIP TYPE: One-to-Many
     * Usage: $property->maintenanceRequests → all issues reported here
     */
    public function maintenanceRequests()
    {
        return $this->hasMany(MaintenanceRequest::class);
    }

    /**
     * This property HAS MANY expense records logged by the landlord.
     * RELATIONSHIP TYPE: One-to-Many
     * Usage: $property->expenses → all expense logs
     *        $property->expenses()->sum('amount') → total spent on this property
     */
    public function expenses()
    {
        return $this->hasMany(PropertyExpense::class);
    }
}