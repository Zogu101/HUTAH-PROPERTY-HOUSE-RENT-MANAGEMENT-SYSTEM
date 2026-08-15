<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Dispute Model
 * --------------
 * Represents a formal dispute between a landlord and tenant.
 * Reviewed and resolved by the Super Admin.
 *
 * RELATIONSHIPS:
 *   - belongsTo Lease                   → dispute about one tenancy
 *   - belongsTo User (raised_by_id)     → opened by one user
 *   - belongsTo User (against_id)       → against one user
 *   - belongsTo User (resolved_by_id)   → resolved by one admin
 */
class Dispute extends Model
{
    use HasFactory;

    protected $fillable = [
        'lease_id',
        'raised_by_id',
        'against_id',
        'title',
        'description',
        'respondent_reply',
        'status',
        'resolution',
        'resolved_by_id',
        'resolved_at',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    public function isOpen(): bool     { return $this->status === 'open'; }
    public function isResolved(): bool { return $this->status === 'resolved'; }

    public function statusColor(): string
    {
        return match($this->status) {
            'open'      => 'danger',
            'in_review' => 'warning',
            'resolved'  => 'success',
            'closed'    => 'secondary',
            default     => 'secondary',
        };
    }

    public function lease()
    {
        return $this->belongsTo(Lease::class);
    }

    /** The user who opened this dispute */
    public function raisedBy()
    {
        return $this->belongsTo(User::class, 'raised_by_id');
    }

    /** The user this dispute is against */
    public function against()
    {
        return $this->belongsTo(User::class, 'against_id');
    }

    /** The Super Admin who resolved this dispute */
    public function resolvedBy()
    {
        return $this->belongsTo(User::class, 'resolved_by_id');
    }
}