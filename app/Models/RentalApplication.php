<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * RentalApplication Model
 * ------------------------
 * Represents a tenant's application to rent a property.
 *
 * RELATIONSHIPS:
 *   - belongsTo Property          → application is FOR a property
 *   - belongsTo User (tenant)     → application is BY a tenant
 *   - hasMany ApplicationDocument → application has supporting documents
 *   - hasOne Lease                → approved application becomes one lease
 */
class RentalApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'tenant_id',
        'current_address',
        'occupation',
        'employer_name',
        'income_range',
        'num_occupants',
        'has_pets',
        'preferred_move_in',
        'message',
        'status',
        'landlord_note',
    ];

    protected $casts = [
        'has_pets'          => 'boolean',
        'preferred_move_in' => 'date',
        'num_occupants'     => 'integer',
    ];

    /*
    |==========================================================================
    | STATUS HELPER METHODS
    |==========================================================================
    */

    public function isPending(): bool    { return $this->status === 'pending'; }
    public function isApproved(): bool   { return $this->status === 'approved'; }
    public function isRejected(): bool   { return $this->status === 'rejected'; }
    public function isShortlisted(): bool { return $this->status === 'shortlisted'; }

    /**
     * Get Bootstrap badge color for this application's status.
     * Usage in Blade: <span class="badge bg-{{ $application->statusColor() }}">
     */
    public function statusColor(): string
    {
        return match($this->status) {
            'pending'     => 'secondary',
            'shortlisted' => 'info',
            'approved'    => 'success',
            'rejected'    => 'danger',
            default       => 'secondary',
        };
    }

    /*
    |==========================================================================
    | RELATIONSHIPS
    |==========================================================================
    */

    /**
     * This application is FOR one property.
     * RELATIONSHIP TYPE: Many-to-One
     * Usage: $application->property → returns the Property
     */
    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    /**
     * This application is BY one tenant.
     * RELATIONSHIP TYPE: Many-to-One
     * Usage: $application->tenant → returns the User (tenant)
     */
    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    /**
     * This application HAS MANY supporting documents.
     * RELATIONSHIP TYPE: One-to-Many
     * Usage: $application->documents → collection of ApplicationDocument
     */
    public function documents()
    {
        return $this->hasMany(ApplicationDocument::class, 'application_id');
    }

    /**
     * An approved application becomes exactly ONE lease.
     * RELATIONSHIP TYPE: One-to-One
     * Usage: $application->lease → returns the Lease or null
     */
    public function lease()
    {
        return $this->hasOne(Lease::class, 'application_id');
    }
}