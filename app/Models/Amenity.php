<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Amenity Model
 * --------------
 * Represents a property feature managed by the Super Admin.
 * e.g. "Running Water", "Swimming Pool", "CCTV", "Solar Power"
 *
 * RELATIONSHIP:
 *   belongsToMany Property → via property_amenities pivot (Many-to-Many)
 *   One amenity can be selected by MANY properties.
 */
class Amenity extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'icon',
        'is_active',
        'category',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Scope to get only active amenities.
     * Active amenities are shown in the property creation form.
     *
     * Usage: Amenity::active()->get()
     * This is a LOCAL SCOPE — a reusable query constraint.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * This amenity BELONGS TO MANY properties via the pivot table.
     * RELATIONSHIP TYPE: Many-to-Many
     * Usage: $amenity->properties → all properties that have this amenity
     */
    public function properties()
    {
        return $this->belongsToMany(
            Property::class,
            'property_amenities',
            'amenity_id',
            'property_id'
        );
    }
}