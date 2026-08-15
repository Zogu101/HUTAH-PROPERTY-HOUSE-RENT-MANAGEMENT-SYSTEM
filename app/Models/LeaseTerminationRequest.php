<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * LeaseTerminationRequest Model
 * ------------------------------
 * Tracks an early termination request for an active lease.
 * Either landlord or tenant can initiate. Other party must acknowledge.
 *
 * RELATIONSHIPS:
 *   - belongsTo Lease                    → termination for one lease
 *   - belongsTo User (requested_by_id)   → initiated by one user
 *   - belongsTo User (acknowledged_by_id)→ confirmed by the other party
 */
class LeaseTerminationRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'lease_id',
        'requested_by_id',
        'reason',
        'proposed_end_date',
        'status',
        'acknowledged_by_id',
        'acknowledged_at',
        'acknowledgement_note',
    ];

    protected $casts = [
        'proposed_end_date' => 'date',
        'acknowledged_at'   => 'datetime',
    ];

    public function isPending(): bool        { return $this->status === 'pending'; }
    public function isAcknowledged(): bool   { return $this->status === 'acknowledged'; }
    public function isDisputed(): bool       { return $this->status === 'disputed'; }

    public function lease()
    {
        return $this->belongsTo(Lease::class);
    }

    /** The user who initiated the termination request */
    public function requestedBy()
    {
        return $this->belongsTo(User::class, 'requested_by_id');
    }

    /** The user who acknowledged/agreed to the termination */
    public function acknowledgedBy()
    {
        return $this->belongsTo(User::class, 'acknowledged_by_id');
    }
}