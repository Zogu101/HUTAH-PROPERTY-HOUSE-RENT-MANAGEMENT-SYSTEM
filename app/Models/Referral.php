<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Referral Model
 * ---------------
 * Tracks a referral between two users.
 *
 * RELATIONSHIPS:
 *   - belongsTo User (referrer_id) → the user who referred someone
 *   - belongsTo User (referred_id) → the user who was referred
 *   Both are SELF-REFERENCING foreign keys on the users table.
 */
class Referral extends Model
{
    use HasFactory;

    protected $fillable = [
        'referrer_id',
        'referred_id',
        'status',
        'reward_amount',
        'reward_applied',
        'completed_at',
    ];

    protected $casts = [
        'reward_amount'  => 'decimal:2',
        'reward_applied' => 'boolean',
        'completed_at'   => 'datetime',
    ];

    public function isCompleted(): bool { return $this->status === 'completed'; }
    public function isPending(): bool   { return $this->status === 'pending'; }

    /** The user who made the referral and earns the reward */
    public function referrer()
    {
        return $this->belongsTo(User::class, 'referrer_id');
    }

    /** The user who was referred and registered via the referral link */
    public function referred()
    {
        return $this->belongsTo(User::class, 'referred_id');
    }
}