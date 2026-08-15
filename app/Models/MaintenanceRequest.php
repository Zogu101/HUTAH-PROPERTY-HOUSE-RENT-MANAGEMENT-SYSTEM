<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * MaintenanceRequest Model
 * -------------------------
 * Represents a maintenance issue submitted by a tenant.
 *
 * RELATIONSHIPS:
 *   - belongsTo Lease           → request tied to one active lease
 *   - belongsTo User (tenant)   → submitted by one tenant
 *   - belongsTo Property        → issue at one property
 *   - hasMany MaintenancePhoto  → photos uploaded with the request
 */
class MaintenanceRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'lease_id',
        'tenant_id',
        'property_id',
        'title',
        'category',
        'priority',
        'description',
        'status',
        'landlord_note',
        'tenant_dispute_note',
        'resolved_at',
        'closed_at',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
        'closed_at'   => 'datetime',
    ];

    /*
    |==========================================================================
    | STATUS HELPERS
    |==========================================================================
    */

    public function isOpen(): bool
    {
        return !in_array($this->status, ['closed']);
    }

    public function isEmergency(): bool
    {
        return $this->priority === 'emergency';
    }

    /**
     * Get Bootstrap badge color for priority level.
     * Usage: <span class="badge bg-{{ $request->priorityColor() }}">
     */
    public function priorityColor(): string
    {
        return match($this->priority) {
            'low'       => 'secondary',
            'medium'    => 'info',
            'high'      => 'warning',
            'emergency' => 'danger',
            default     => 'secondary',
        };
    }

    /**
     * Get Bootstrap badge color for status.
     */
    public function statusColor(): string
    {
        return match($this->status) {
            'submitted'    => 'secondary',
            'acknowledged' => 'info',
            'in_progress'  => 'primary',
            'resolved'     => 'warning',
            'closed'       => 'success',
            'disputed'     => 'danger',
            default        => 'secondary',
        };
    }

    /*
    |==========================================================================
    | RELATIONSHIPS
    |==========================================================================
    */

    public function lease()
    {
        return $this->belongsTo(Lease::class);
    }

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    /**
     * This request HAS MANY photos.
     * RELATIONSHIP TYPE: One-to-Many
     * Usage: $request->photos → collection of MaintenancePhoto
     */
    public function photos()
    {
        return $this->hasMany(MaintenancePhoto::class, 'maintenance_request_id');
    }
}