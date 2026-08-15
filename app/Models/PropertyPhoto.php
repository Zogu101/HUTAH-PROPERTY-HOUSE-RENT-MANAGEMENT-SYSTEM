<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * PropertyPhoto Model
 * --------------------
 * Represents a single photo uploaded for a property listing.
 *
 * RELATIONSHIP:
 *   belongsTo Property → One-to-Many (from Property's side)
 *   One photo BELONGS TO one property.
 */
class PropertyPhoto extends Model
{
    // No updated_at column in this table — only created_at
    const UPDATED_AT = null;

    protected $fillable = [
        'property_id',
        'path',
        'is_cover',
        'sort_order',
    ];

    protected $casts = [
        'is_cover'   => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Get the full public URL for this photo.
     * Usage in Blade: <img src="{{ $photo->url }}">
     *
     * This is an ACCESSOR — it adds a computed 'url' property
     * to the model that doesn't exist in the database.
     */
    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->path);
    }

    /**
     * This photo BELONGS TO one property.
     * RELATIONSHIP TYPE: Many-to-One
     * Usage: $photo->property → returns the Property model
     */
    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}